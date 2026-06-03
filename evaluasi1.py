import sys
import json

import pandas as pd
import mysql.connector

from sklearn.neighbors import NearestNeighbors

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
# USER ITEM MATRIX
# =========================================

user_item_matrix = ratings.pivot_table(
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
# USER MEAN
# =========================================

user_mean_ratings = ratings.groupby(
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
# FIND NEIGHBORS
# =========================================

distances, indices = model.kneighbors(
    user_item_matrix.loc[[login_user_id]]
)

similar_users = []

print("\n===================================")
print("KNN NEIGHBORS")
print("===================================")

for i in range(1, len(indices[0])):

    neighbor_id = user_item_matrix.index[
        indices[0][i]
    ]

    similarity = 1 - distances[0][i]

    if similarity < MIN_SIMILARITY:
        continue

    similar_users.append({
        "user_id": int(neighbor_id),
        "similarity": float(similarity)
    })

    print(
        f"Neighbor={neighbor_id} "
        f"| Similarity={similarity:.6f}"
    )

# =========================================
# USER RATED BOOKS
# =========================================

user_rated_books = ratings[
    ratings['user_id'] == login_user_id
]['book_id'].tolist()

# =========================================
# TARGET USER MEAN
# =========================================

target_user_mean = user_mean_ratings.get(
    login_user_id,
    5
)

print("\n===================================")
print("TARGET USER")
print("===================================")

print(
    f"User={login_user_id}"
)

print(
    f"Mean Rating={target_user_mean:.4f}"
)

# =========================================
# RECOMMENDATION STORAGE
# =========================================

recommendation_scores = {}
similarity_sums = {}

# =========================================
# COLLABORATIVE FILTERING
# =========================================

print("\n===================================")
print("COLLABORATIVE FILTERING")
print("===================================")

for neighbor in similar_users:

    neighbor_id = neighbor['user_id']

    similarity = neighbor['similarity']

    neighbor_mean = user_mean_ratings.get(
        neighbor_id,
        0
    )

    print(
        f"\nNeighbor={neighbor_id}"
        f" | Similarity={similarity:.6f}"
        f" | Mean={neighbor_mean:.4f}"
    )

    neighbor_ratings = ratings[
        ratings['user_id'] == neighbor_id
    ]

    for _, row in neighbor_ratings.iterrows():

        book_id = row['book_id']

        rating = row['rating']

        if book_id in user_rated_books:
            continue

        if book_id not in recommendation_scores:

            recommendation_scores[
                book_id
            ] = 0

            similarity_sums[
                book_id
            ] = 0

        normalized_rating = (
            rating - neighbor_mean
        )

        contribution = (
            similarity *
            normalized_rating
        )

        recommendation_scores[
            book_id
        ] += contribution

        similarity_sums[
            book_id
        ] += abs(similarity)

        print(
            f"Book={book_id}"
            f" | Rating={rating}"
            f" | Mean={neighbor_mean:.4f}"
            f" | Normalized={normalized_rating:.4f}"
            f" | Contribution={contribution:.6f}"
        )

# =========================================
# FINAL SCORE
# =========================================

final_scores = {}

print("\n===================================")
print("FINAL PREDICTION")
print("===================================")

for book_id in recommendation_scores:

    if similarity_sums[book_id] == 0:
        continue

    weighted_average = (

        recommendation_scores[book_id]

        /

        similarity_sums[book_id]

    )

    predicted_rating = (

        target_user_mean

        +

        weighted_average

    )

    if predicted_rating > 10:
        predicted_rating = 10

    if predicted_rating < 1:
        predicted_rating = 1

    final_scores[
        book_id
    ] = predicted_rating

    print(
        f"Book={book_id}"
        f" | ScoreSum={recommendation_scores[book_id]:.6f}"
        f" | SimSum={similarity_sums[book_id]:.6f}"
        f" | WeightedAvg={weighted_average:.6f}"
        f" | Predicted={predicted_rating:.6f}"
    )

# =========================================
# SORT RESULT
# =========================================

recommended_books = sorted(
    final_scores.items(),
    key=lambda x: x[1],
    reverse=True
)

# =========================================
# JSON RESULT
# =========================================

result = []

for book_id, score in recommended_books[:TOP_N]:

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
# JSON OUTPUT
# =========================================

print("\n===================================")
print("FINAL JSON")
print("===================================")

print(
    json.dumps(
        result,
        indent=4
    )
)

# =========================================
# CLOSE
# =========================================

conn.close()