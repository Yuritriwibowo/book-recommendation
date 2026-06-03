import os
import json
import sys
import numpy as np
import pandas as pd
import mysql.connector

from datetime import datetime

from openpyxl import Workbook
from openpyxl.utils.dataframe import dataframe_to_rows

from sklearn.neighbors import NearestNeighbors
from sklearn.metrics import mean_squared_error
from sklearn.metrics import mean_absolute_error

# ==========================================
# CONFIG SAMA DENGAN MAIN.PY
# ==========================================

K = 5
TOP_N = 10
MIN_SIMILARITY = 0.05

# ==========================================
# DATABASE
# ==========================================

conn = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    port="3307",
    database="book_recommendation"
)

# ==========================================
# LOAD DATA
# ==========================================

ratings = pd.read_sql("""
SELECT
    user_id,
    book_id,
    rating
FROM ratings
""", conn)

books = pd.read_sql("""
SELECT
    id,
    title
FROM books
""", conn)

# ==========================================
# INFO DATASET
# ==========================================

total_users = ratings['user_id'].nunique()

total_books = books['id'].nunique()

total_ratings = len(ratings)

# ==========================================
# TRAIN TEST SPLIT
# ==========================================

test_rows = ratings.sample(
    frac=0.2,
    random_state=42
)

train_rows = ratings.drop(
    test_rows.index
)

# ==========================================
# USER ITEM MATRIX
# ==========================================

user_item_matrix = train_rows.pivot_table(
    index='user_id',
    columns='book_id',
    values='rating'
).fillna(0)

# ==========================================
# AUTO K
# ==========================================

total_users_matrix = len(user_item_matrix)

if total_users_matrix <= K:
    K = total_users_matrix - 1

if K <= 0:
    K = 1

# ==========================================
# USER MEAN
# ==========================================

user_mean_ratings = train_rows.groupby(
    'user_id'
)['rating'].mean().to_dict()

# ==========================================
# MODEL KNN
# ==========================================

model = NearestNeighbors(
    metric='cosine',
    algorithm='brute',
    n_neighbors=K + 1
)

model.fit(user_item_matrix)
# ==========================================
# BUILD ALL NEIGHBORS (SAMA DENGAN COLAB)
# ==========================================

neighbor_rows = []

for user_id in user_item_matrix.index:

    distances, indices = model.kneighbors(
        user_item_matrix.loc[[user_id]]
    )

    for i in range(1, len(indices[0])):

        neighbor_id = user_item_matrix.index[
            indices[0][i]
        ]

        similarity = (
            1 - distances[0][i]
        )

        neighbor_rows.append([
            int(user_id),
            int(neighbor_id),
            round(float(similarity), 6)
        ])
# ==========================================
# EVALUASI GLOBAL
# ==========================================

actual = []
predicted = []

prediction_rows = []

for _, row in test_rows.iterrows():

    user_id = row['user_id']

    book_id = row['book_id']

    real_rating = row['rating']

    if user_id not in user_item_matrix.index:
        continue

    distances, indices = model.kneighbors(
        user_item_matrix.loc[[user_id]]
    )

    recommendation_score = 0

    similarity_sum = 0

    # ======================================
    # K NEIGHBOR
    # ======================================

    for i in range(1, len(indices[0])):

        neighbor_id = user_item_matrix.index[
            indices[0][i]
        ]

        similarity = (
            1 - distances[0][i]
        )

        # ==================================
        # SIMPAN NEIGHBOR
        # ==================================

        if similarity < MIN_SIMILARITY:
            continue

        rating_row = train_rows[
            (train_rows.user_id == neighbor_id)
            &
            (train_rows.book_id == book_id)
        ]

        if rating_row.empty:
            continue

        neighbor_rating = (
            rating_row.iloc[0]['rating']
        )

        neighbor_mean = (
            user_mean_ratings.get(
                neighbor_id,
                0
            )
        )

        normalized_rating = (
            neighbor_rating
            -
            neighbor_mean
        )

        recommendation_score += (
            similarity
            *
            normalized_rating
        )

        similarity_sum += abs(
            similarity
        )

    # ======================================
    # PREDIKSI
    # ======================================

    target_user_mean = (
        user_mean_ratings.get(
            user_id,
            5
        )
    )

    if similarity_sum == 0:

        prediction = target_user_mean

    else:

        prediction = (
            target_user_mean
            +
            (
                recommendation_score
                /
                similarity_sum
            )
        )

    prediction = max(
        1,
        min(10, prediction)
    )

    actual.append(real_rating)

    predicted.append(prediction)

    # ======================================
    # SIMPAN PREDICTION
    # ======================================

    prediction_rows.append([

        int(user_id),

        int(book_id),

        float(real_rating),

        round(float(prediction), 4)

    ])

# ==========================================
# MAE RMSE
# ==========================================

rmse = np.sqrt(
    mean_squared_error(
        actual,
        predicted
    )
)

mae = mean_absolute_error(
    actual,
    predicted
)

# ==========================================
# PRECISION
# ==========================================

threshold = 7

relevant = 0
recommended = 0

for a, p in zip(actual, predicted):

    if p >= threshold:

        recommended += 1

        if a >= threshold:

            relevant += 1

precision = (
    relevant / recommended
    if recommended > 0
    else 0
)

# ==========================================
# EXPORT EXCEL
# ==========================================

if len(sys.argv) > 1 and sys.argv[1] == "export":

    wb = Workbook()

    # ======================================
    # SHEET 1 - EVALUATION
    # ======================================

    ws_eval = wb.active

    ws_eval.title = "Evaluation"

    ws_eval.append([
        "Metric",
        "Value"
    ])

    ws_eval.append([
        "RMSE",
        round(rmse, 4)
    ])

    ws_eval.append([
        "MAE",
        round(mae, 4)
    ])

    ws_eval.append([
        "Precision (%)",
        round(precision * 100, 2)
    ])

    ws_eval.append([
        "Total Users",
        total_users
    ])

    ws_eval.append([
        "Total Books",
        total_books
    ])

    ws_eval.append([
        "Total Ratings",
        total_ratings
    ])
    
    ws_eval.append([
        "Train Rows",
        len(train_rows)
    ])

    ws_eval.append([
        "Test Rows",
        len(test_rows)
    ])
    # ======================================
    # SHEET 2 - PREDICTIONS
    # ======================================

    prediction_df = pd.DataFrame(

        prediction_rows,

        columns=[

            "User ID",

            "Book ID",

            "Actual Rating",

            "Predicted Rating"

        ]
    )

    ws_pred = wb.create_sheet(
        title="Predictions"
    )

    for row in dataframe_to_rows(
        prediction_df,
        index=False,
        header=True
    ):
        ws_pred.append(row)

    # ======================================
    # SHEET 3 - NEIGHBORS
    # ======================================

    neighbor_df = pd.DataFrame(

        neighbor_rows,

        columns=[

            "User",

            "Neighbor",

            "Similarity"

        ]
    )

    ws_neighbor = wb.create_sheet(
        title="Neighbors"
    )

    for row in dataframe_to_rows(
        neighbor_df,
        index=False,
        header=True
    ):
        ws_neighbor.append(row)

    # ======================================
    # AUTO WIDTH
    # ======================================

    for ws in wb.worksheets:

        for column_cells in ws.columns:

            length = max(

                len(str(cell.value))
                if cell.value else 0

                for cell in column_cells

            )

            ws.column_dimensions[
                column_cells[0].column_letter
            ].width = length + 5

    # ======================================
    # SAVE FILE
    # ======================================

    BASE_DIR = os.path.dirname(
        os.path.abspath(__file__)
    )

    PUBLIC_DIR = os.path.join(
        BASE_DIR,
        "public"
    )

    if not os.path.exists(PUBLIC_DIR):

        os.makedirs(PUBLIC_DIR)

    filename = (
        "VALIDASI_GLOBAL_" +
        datetime.now().strftime(
            "%Y%m%d_%H%M%S"
        ) +
        ".xlsx"
    )

    OUTPUT_FILE = os.path.join(
        PUBLIC_DIR,
        filename
    )

    wb.save(OUTPUT_FILE)

    print(json.dumps({

        "status": "success",

        "filename": filename

    }))

    conn.close()

    sys.exit()

# ==========================================
# JSON DASHBOARD
# ==========================================

result = {

    "rmse":
        round(float(rmse), 4),

    "mae":
        round(float(mae), 4),

    "precision":
        round(float(precision), 4),

    "users":
        int(total_users),

    "books":
        int(total_books),

    "ratings":
        int(total_ratings)

}

print(json.dumps(result))

conn.close()