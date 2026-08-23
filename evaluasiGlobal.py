import os
import json
import sys
import numpy as np
import pandas as pd
import mysql.connector

from datetime import datetime

from sklearn.neighbors import NearestNeighbors
from sklearn.metrics import mean_squared_error
from sklearn.metrics import mean_absolute_error

from openpyxl import Workbook
from openpyxl.utils.dataframe import dataframe_to_rows

# ==========================================
# CONFIG
# ==========================================

K = 10

MIN_SIMILARITY = 0.10

MIN_COMMON_BOOKS = 1

TOP_N = 10

RELEVANCE_THRESHOLD = 7

# ==========================================
# DATABASE
# ==========================================

conn = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    port="3306",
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
# INFO
# ==========================================

total_users = ratings.user_id.nunique()
total_books = books.id.nunique()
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

total_matrix_users = len(user_item_matrix)

if total_matrix_users <= K:
    K = total_matrix_users - 1

if K <= 0:
    K = 1

# ==========================================
# USER MEAN
# ==========================================

user_mean_ratings = (
    train_rows
    .groupby('user_id')['rating']
    .mean()
    .to_dict()
)
def count_common_books(
    user_a,
    user_b,
    train_rows
):

    books_a = set(
        train_rows[
            train_rows.user_id == user_a
        ]["book_id"]
    )

    books_b = set(
        train_rows[
            train_rows.user_id == user_b
        ]["book_id"]
    )

    return len(
        books_a.intersection(
            books_b
        )
    )
# ==========================================
# MODEL
# ==========================================

model = NearestNeighbors(
    metric='cosine',
    algorithm='brute',
    n_neighbors=K + 1
)

model.fit(user_item_matrix)

# ==========================================
# BUILD NEIGHBOR TABLE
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
# EVALUASI
# ==========================================

actual = []
predicted = []

prediction_rows = []
contribution_rows = []
formula_rows = []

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

    for i in range(1, len(indices[0])):

        neighbor_id = user_item_matrix.index[
            indices[0][i]
        ]

        similarity = (
            1 - distances[0][i]
        )

        common_books = count_common_books(
            user_id,
            neighbor_id,
            train_rows
        )

        if similarity < MIN_SIMILARITY:
            continue

        if common_books < MIN_COMMON_BOOKS:
            continue

        rating_row = train_rows[
            (train_rows.user_id == neighbor_id)
            &
            (train_rows.book_id == book_id)
        ]

        if rating_row.empty:
            continue

        neighbor_rating = rating_row.iloc[0]['rating']

        neighbor_mean = user_mean_ratings.get(
            neighbor_id,
            0
        )

        normalized_rating = (
            neighbor_rating -
            neighbor_mean
        )

        contribution = (
            similarity *
            normalized_rating
        )

        recommendation_score += contribution

        similarity_sum += abs(
            similarity
        )

        contribution_rows.append([
            int(user_id),
            int(book_id),
            int(neighbor_id),
            round(float(similarity),6),
            round(float(neighbor_rating),6),
            round(float(neighbor_mean),6),
            round(float(normalized_rating),6),
            round(float(contribution),6)
        ])

    target_user_mean = (
        user_mean_ratings.get(
            user_id,
            5
        )
    )

    if similarity_sum == 0:

        prediction = target_user_mean
        weighted_average = 0

    else:

        weighted_average = (
            recommendation_score /
            similarity_sum
        )

        prediction = (
            target_user_mean +
            weighted_average
        )

    prediction = max(
        1,
        min(10, prediction)
    )

    actual.append(real_rating)
    predicted.append(prediction)

    prediction_rows.append([
        int(user_id),
        int(book_id),
        float(real_rating),
        round(float(prediction),4)
    ])

    formula_rows.append([
        int(user_id),
        int(book_id),
        round(float(recommendation_score),6),
        round(float(similarity_sum),6),
        round(float(weighted_average),6),
        round(float(target_user_mean),6),
        round(float(prediction),6)
    ])

# ==========================================
# METRIC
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

recommended = 0
relevant_recommended = 0
relevant_total = 0

for actual_rating, predicted_rating in zip(
    actual,
    predicted
):

    if actual_rating >= RELEVANCE_THRESHOLD:
        relevant_total += 1

    if predicted_rating >= RELEVANCE_THRESHOLD:

        recommended += 1

        if actual_rating >= RELEVANCE_THRESHOLD:

            relevant_recommended += 1

precision = (
    relevant_recommended / recommended
    if recommended > 0
    else 0
)

recall = (
    relevant_recommended / relevant_total
    if relevant_total > 0
    else 0
)

f1_score = (
    2 * precision * recall
    /
    (precision + recall)
    if (precision + recall) > 0
    else 0
)
top_n_precision_scores = []
top_n_recall_scores = []

# Buat DataFrame dari prediction_rows dengan predicted rating
pred_df = pd.DataFrame(
    prediction_rows,
    columns=[
        "user_id",
        "book_id",
        "actual_rating",
        "predicted_rating"
    ]
)

users = pred_df.user_id.unique()

for target_user in users:
    
    user_predictions = pred_df[
        pred_df.user_id == target_user
    ]
    
    if len(user_predictions) == 0:
        continue
    
    # Urutkan berdasarkan PREDICTED rating (bukan actual rating!)
    user_predictions_sorted = user_predictions.sort_values(
        "predicted_rating",
        ascending=False
    )[:TOP_N]
    
    # Tentukan relevant books (based on actual rating >= threshold)
    relevant_books = set(
        pred_df[
            (pred_df.user_id == target_user) &
            (pred_df.actual_rating >= RELEVANCE_THRESHOLD)
        ]["book_id"]
    )
    
    if len(relevant_books) == 0:
        continue
    
    # Top N recommended books
    recommended_books = set(
        user_predictions_sorted["book_id"]
    )
    
    # Hitung hits
    hits = len(
        recommended_books.intersection(
            relevant_books
        )
    )
    
    # Precision@10 dan Recall@10
    precision_k = hits / len(recommended_books)
    recall_k = hits / len(relevant_books)
    
    top_n_precision_scores.append(precision_k)
    top_n_recall_scores.append(recall_k)

precision_at_k = (
    np.mean(top_n_precision_scores)
    if len(top_n_precision_scores) > 0
    else 0
)

recall_at_k = (
    np.mean(top_n_recall_scores)
    if len(top_n_recall_scores) > 0
    else 0
)
# ==========================================
# EXPORT EXCEL
# ==========================================

if len(sys.argv) > 1 and sys.argv[1] == "export":

    wb = Workbook()

    # ======================================
    # Evaluation
    # ======================================

    ws = wb.active
    ws.title = "Evaluation"

    ws.append(["Metric","Value"])
    ws.append(["RMSE", round(rmse,4)])
    ws.append(["MAE", round(mae,4)])
    ws.append([
        "Precision",
        round(precision * 100, 2)
    ])
    ws.append([
        "Recall",
        round(recall * 100, 2)
    ])
    ws.append([
        "F1 Score",
        round(f1_score * 100, 2)
    ])
    ws.append([
        "Precision@10",
        round(
            precision_at_k * 100,
            2
        )
    ])
    ws.append([
        "Recall@10",
        round(
            recall_at_k * 100,
            2
        )
    ])
    ws.append(["Users", total_users])
    ws.append(["Books", total_books])
    ws.append(["Ratings", total_ratings])

    # ======================================
    # Predictions
    # ======================================

    pred_df = pd.DataFrame(
        prediction_rows,
        columns=[
            "User ID",
            "Book ID",
            "Actual Rating",
            "Predicted Rating"
        ]
    )

    ws_pred = wb.create_sheet(
        "Predictions"
    )

    for row in dataframe_to_rows(
        pred_df,
        index=False,
        header=True
    ):
        ws_pred.append(row)

    # ======================================
    # Neighbor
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
        "Neighbors"
    )

    for row in dataframe_to_rows(
        neighbor_df,
        index=False,
        header=True
    ):
        ws_neighbor.append(row)

    # ======================================
    # Contribution
    # ======================================

    contribution_df = pd.DataFrame(
        contribution_rows,
        columns=[
            "Target User",
            "Book ID",
            "Neighbor",
            "Similarity",
            "Neighbor Rating",
            "Neighbor Mean",
            "Normalized Rating",
            "Contribution"
        ]
    )

    ws_contribution = wb.create_sheet(
        "Contribution"
    )

    for row in dataframe_to_rows(
        contribution_df,
        index=False,
        header=True
    ):
        ws_contribution.append(row)

    # ======================================
    # Formula
    # ======================================

    formula_df = pd.DataFrame(
        formula_rows,
        columns=[
            "User ID",
            "Book ID",
            "Recommendation Score",
            "Similarity Sum",
            "Weighted Average",
            "Target Mean",
            "Predicted Rating"
        ]
    )

    ws_formula = wb.create_sheet(
        "Manual Formula"
    )

    for row in dataframe_to_rows(
        formula_df,
        index=False,
        header=True
    ):
        ws_formula.append(row)

    # ======================================
    # SAVE
    # ======================================

    public_dir = os.path.join(
        os.path.dirname(
            os.path.abspath(__file__)
        ),
        "public"
    )

    if not os.path.exists(public_dir):
        os.makedirs(public_dir)

    filename = (
        "VALIDASI_GLOBAL_" +
        datetime.now().strftime(
            "%Y%m%d_%H%M%S"
        ) +
        ".xlsx"
    )

    output_file = os.path.join(
        public_dir,
        filename
    )

    wb.save(output_file)

    print(json.dumps({
        "status":"success",
        "filename":filename
    }))

    conn.close()
    sys.exit()

# ==========================================
# DASHBOARD JSON
# ==========================================

result = {
    "rmse": round(float(rmse),4),
    "mae": round(float(mae),4),
    "precision": round(float(precision),4),
    "recall": round(float(recall),4),
    "f1_score": round(float(f1_score),4),
    "precision_at_10": round(float(precision_at_k), 4),
    "recall_at_10": round(float(recall_at_k), 4),
    "users": int(total_users),
    "books": int(total_books),
    "ratings": int(total_ratings)
}
print(json.dumps(result))

conn.close()