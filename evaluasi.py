import sys
import json
import math

import pandas as pd
import mysql.connector

from sklearn.neighbors import NearestNeighbors
from sklearn.model_selection import train_test_split
from sklearn.metrics import mean_squared_error
from sklearn.metrics import mean_absolute_error

# =========================================
# USER LOGIN
# =========================================

login_user_id = 1

if len(sys.argv) >= 2:

    login_user_id = int(sys.argv[1])

# =========================================
# CONFIG
# =========================================

K = 5

TOP_N = 10

MIN_SIMILARITY = 0.05

POPULARITY_BOOST = 0.01

SCORE_DAMPING = 0.90

# =========================================
# DATABASE
# =========================================

conn = mysql.connector.connect(
    host="localhost",
    user="root",
    port="3307",
    password="",
    database="book_recommendation"
)

# =========================================
# LOAD DATA
# =========================================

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
    title,
    image,
    author,
    price
FROM books
""", conn)

# =========================================
# CHECK EMPTY DATA
# =========================================

if ratings.empty:

    print("[]")

    sys.exit()

# =========================================
# TRAIN TEST SPLIT
# =========================================

train_data, test_data = train_test_split(
    ratings,
    test_size=0.2,
    random_state=42
)

# =========================================
# USER ITEM MATRIX
# =========================================

user_item_matrix = train_data.pivot_table(
    index='user_id',
    columns='book_id',
    values='rating'
).fillna(0)

# =========================================
# CHECK USER EXIST
# =========================================

if login_user_id not in user_item_matrix.index:

    print("[]")

    sys.exit()

# =========================================
# AUTO ADJUST K
# =========================================

total_users = len(user_item_matrix)

if total_users <= K:

    K = total_users - 1

if K <= 0:

    print("[]")

    sys.exit()

# =========================================
# USER MEAN RATING
# =========================================

user_mean_ratings = train_data.groupby(
    'user_id'
)['rating'].mean().to_dict()

# =========================================
# TRAIN MODEL
# =========================================

model = NearestNeighbors(
    metric='cosine',
    algorithm='brute',
    n_neighbors=K + 1
)

model.fit(user_item_matrix)

# =========================================
# FIND SIMILAR USERS
# =========================================

distances, indices = model.kneighbors(
    user_item_matrix.loc[[login_user_id]]
)

similar_users = []

for i in range(1, len(indices[0])):

    neighbor_id = user_item_matrix.index[
        indices[0][i]
    ]

    similarity = 1 - distances[0][i]

    # =====================================
    # SKIP LOW SIMILARITY
    # =====================================

    if similarity < MIN_SIMILARITY:
        continue

    similar_users.append({

        "user_id":
            int(neighbor_id),

        "similarity":
            float(similarity)
    })

# =========================================
# USER RATED BOOKS
# =========================================

user_rated_books = train_data[
    train_data['user_id']
    == login_user_id
]['book_id'].tolist()

# =========================================
# BOOK POPULARITY
# =========================================

book_popularity = train_data.groupby(
    'book_id'
).size().to_dict()

# =========================================
# RECOMMENDATION STORAGE
# =========================================

recommendation_scores = {}

similarity_sums = {}

# =========================================
# COLLABORATIVE FILTERING
# =========================================

for neighbor in similar_users:

    neighbor_id = neighbor['user_id']

    similarity = neighbor['similarity']

    neighbor_mean = user_mean_ratings.get(
        neighbor_id,
        0
    )

    neighbor_ratings = train_data[
        train_data['user_id']
        == neighbor_id
    ]

    for _, row in neighbor_ratings.iterrows():

        book_id = row['book_id']

        rating = row['rating']

        # =====================================
        # SKIP BOOK ALREADY RATED
        # =====================================

        if book_id in user_rated_books:
            continue

        # =====================================
        # INIT SCORE
        # =====================================

        if book_id not in recommendation_scores:

            recommendation_scores[
                book_id
            ] = 0

            similarity_sums[
                book_id
            ] = 0

        # =====================================
        # MEAN CENTERING
        # =====================================

        normalized_rating = (
            rating - neighbor_mean
        )

        recommendation_scores[
            book_id
        ] += similarity * normalized_rating

        similarity_sums[
            book_id
        ] += abs(similarity)

# =========================================
# TARGET USER MEAN
# =========================================

target_user_mean = user_mean_ratings.get(
    login_user_id,
    5
)

# =========================================
# FINAL SCORE
# =========================================

final_scores = {}

for book_id in recommendation_scores:

    if similarity_sums[book_id] == 0:
        continue

    # =====================================
    # PREDICTED RATING
    # =====================================

    predicted_rating = (

        target_user_mean

        +

        (

            recommendation_scores[book_id]

            /

            similarity_sums[book_id]

        )

    )

    # =====================================
    # POPULARITY BOOST
    # =====================================

    popularity = book_popularity.get(
        book_id,
        1
    )

    popularity_boost = (
        math.log(popularity + 1)
        * POPULARITY_BOOST
    )

    predicted_rating += popularity_boost

    # =====================================
    # SCORE DAMPING
    # =====================================

    predicted_rating = (
        predicted_rating
        * SCORE_DAMPING
    )

    # =====================================
    # NORMALIZE SCORE
    # =====================================

    if predicted_rating > 10:
        predicted_rating = 10

    if predicted_rating < 1:
        predicted_rating = 1

    final_scores[book_id] = predicted_rating

# =========================================
# SORT RECOMMENDATION
# =========================================

recommended_books = sorted(
    final_scores.items(),
    key=lambda x: x[1],
    reverse=True
)

# =========================================
# GENERATE RESULT
# =========================================

result = []

recommended_ids = []

for book_id, score in recommended_books[:TOP_N]:

    recommended_ids.append(book_id)

    book = books[
        books['id'] == book_id
    ]

    if len(book) == 0:
        continue

    book = book.iloc[0]

    result.append({

        "id":
            int(book['id']),

        "title":
            str(book['title']),

        "author":
            str(book['author']),

        "image":
            str(book['image']),

        "price":
            int(book['price']),

        "score":
            round(float(score), 2)
    })

# =========================================
# EVALUATION
# =========================================

actual = []

predicted = []

for _, row in test_data.iterrows():

    book_id = row['book_id']

    actual_rating = row['rating']

    if book_id in final_scores:

        predicted_rating = final_scores[
            book_id
        ]

        actual.append(actual_rating)

        predicted.append(predicted_rating)

# =========================================
# RMSE & MAE
# =========================================

rmse = 0

mae = 0

if len(actual) > 0:

    rmse = math.sqrt(
        mean_squared_error(
            actual,
            predicted
        )
    )

    mae = mean_absolute_error(
        actual,
        predicted
    )

# =========================================
# PRECISION@10
# =========================================

relevant = 0

for _, row in test_data.iterrows():

    if row['book_id'] in recommended_ids:

        if row['rating'] >= 7:

            relevant += 1

precision = 0

if len(recommended_ids) > 0:

    precision = (
        relevant
        /
        len(recommended_ids)
    )

# =========================================
# PRINT EVALUATION
# =========================================

print("\n========== EVALUATION ==========")

print(
    "RMSE :",
    round(rmse, 4)
)

print(
    "MAE :",
    round(mae, 4)
)

print(
    "Precision@10 :",
    round(precision, 4)
)

print("================================\n")

# =========================================
# OUTPUT JSON
# =========================================

print(
    json.dumps(result)
)

# =========================================
# CLOSE CONNECTION
# =========================================

conn.close()