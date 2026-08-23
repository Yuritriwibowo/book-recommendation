import sys
import json
import pandas as pd
import mysql.connector

from sklearn.neighbors import NearestNeighbors

# =========================================
# LOGIN USER
# =========================================

login_user_id = 1

if len(sys.argv) > 1:
    login_user_id = int(sys.argv[1])

# =========================================
# CONFIG
# =========================================

K = 10
TOP_N = 10
MIN_SIMILARITY = 0.10
MIN_COMMON_BOOKS = 1

# =========================================
# DATABASE
# =========================================

conn = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    port="3306",
    database="book_recommendation"
)

# =========================================
# LOAD DATA
# =========================================

ratings = pd.read_sql("""
SELECT user_id, book_id, rating
FROM ratings
""", conn)

books = pd.read_sql("""
SELECT
    id,
    title,
    author,
    image,
    price
FROM books
""", conn)

# =========================================
# VALIDASI DATA
# =========================================

if ratings.empty:

    print(json.dumps({
        "recommendations": [],
        "neighbors": [],
        "contributions": [],
        "predictions": []
    }))

    conn.close()
    sys.exit()

# =========================================
# USER ITEM MATRIX
# =========================================

user_item_matrix = ratings.pivot_table(
    index='user_id',
    columns='book_id',
    values='rating'
).fillna(0)

if login_user_id not in user_item_matrix.index:

    print(json.dumps({
        "recommendations": [],
        "neighbors": [],
        "contributions": [],
        "predictions": []
    }))

    conn.close()
    sys.exit()

# =========================================
# AUTO K
# =========================================

total_users = len(user_item_matrix)

if total_users <= K:
    K = total_users - 1

if K <= 0:
    K = 1

# =========================================
# USER MEAN
# =========================================

user_mean_ratings = ratings.groupby(
    "user_id"
)["rating"].mean().to_dict()

target_user_mean = user_mean_ratings.get(
    login_user_id,
    5
)

# =========================================
# COUNT COMMON BOOKS
# =========================================

def count_common_books(
    user_a,
    user_b
):

    books_a = set(
        ratings[
            ratings.user_id == user_a
        ]["book_id"]
    )

    books_b = set(
        ratings[
            ratings.user_id == user_b
        ]["book_id"]
    )

    return len(
        books_a.intersection(
            books_b
        )
    )

# =========================================
# MODEL
# =========================================

model = NearestNeighbors(
    metric="cosine",
    algorithm="brute",
    n_neighbors=K + 1
)

model.fit(user_item_matrix)

# =========================================
# KNN
# =========================================

distances, indices = model.kneighbors(
    user_item_matrix.loc[[login_user_id]]
)

similar_users = []
neighbor_data = []

for i in range(1, len(indices[0])):

    neighbor_id = user_item_matrix.index[
        indices[0][i]
    ]

    similarity = (
        1 - distances[0][i]
    )

    common_books = count_common_books(
        login_user_id,
        neighbor_id
    )

    passed_filter = (
        similarity >= MIN_SIMILARITY
        and
        common_books >= MIN_COMMON_BOOKS
    )

    neighbor_data.append({
        "user_id": int(neighbor_id),
        "similarity": round(float(similarity), 6),
        "common_books": int(common_books),
        "passed": bool(passed_filter)
    })

    if not passed_filter:
        continue

    similar_users.append({
        "user_id": int(neighbor_id),
        "similarity": float(similarity)
    })

# Logging untuk debug (ke stderr, tidak merusak JSON)
print(f"DEBUG: Login User {login_user_id}, Total Neighbors: {len(neighbor_data)}, Passed Filter: {len(similar_users)}", file=sys.stderr)

# =========================================
# USER RATED BOOKS
# =========================================

user_rated_books = ratings[
    ratings.user_id == login_user_id
]["book_id"].tolist()

# =========================================
# COLLABORATIVE FILTERING
# =========================================

recommendation_scores = {}
similarity_sums = {}

contribution_data = []
prediction_data = []

for neighbor in similar_users:

    neighbor_id = neighbor["user_id"]

    similarity = neighbor["similarity"]

    neighbor_mean = user_mean_ratings.get(
        neighbor_id,
        0
    )

    neighbor_ratings = ratings[
        ratings.user_id == neighbor_id
    ]

    for _, row in neighbor_ratings.iterrows():

        book_id = row["book_id"]

        rating = row["rating"]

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
            similarity * normalized_rating
        )

        recommendation_scores[
            book_id
        ] += contribution

        similarity_sums[
            book_id
        ] += abs(similarity)

        contribution_data.append({

            "neighbor":
                int(neighbor_id),

            "book_id":
                int(book_id),

            "similarity":
                round(float(similarity), 6),

            "rating":
                float(rating),

            "mean":
                round(float(neighbor_mean), 6),

            "normalized":
                round(float(normalized_rating), 6),

            "contribution":
                round(float(contribution), 6)

        })

# =========================================
# FINAL SCORE
# =========================================

final_scores = {}

for book_id in recommendation_scores:

    sim_sum = similarity_sums[book_id]

    if sim_sum == 0:
        continue

    weighted_average = (

        recommendation_scores[book_id]

        /

        sim_sum

    )

    predicted_rating = (

        target_user_mean

        +

        weighted_average

    )

    predicted_rating = max(
        1,
        min(10, predicted_rating)
    )

    final_scores[book_id] = predicted_rating

    prediction_data.append({

        "book_id":
            int(book_id),

        "score_sum":
            round(
                recommendation_scores[book_id],
                6
            ),

        "similarity_sum":
            round(
                sim_sum,
                6
            ),

        "weighted_average":
            round(
                weighted_average,
                6
            ),

        "predicted_rating":
            round(
                predicted_rating,
                6
            )

    })

# =========================================
# SORT PREDICTION
# =========================================

prediction_data = sorted(
    prediction_data,
    key=lambda x: x["predicted_rating"],
    reverse=True
)

# =========================================
# TOP N
# =========================================

recommended_books = sorted(
    final_scores.items(),
    key=lambda x: x[1],
    reverse=True
)[:TOP_N]

# =========================================
# RESULT
# =========================================

result = []

for book_id, score in recommended_books:

    book = books[
        books["id"] == book_id
    ]

    if len(book) == 0:
        continue

    book = book.iloc[0]

    result.append({

        "id":
            int(book["id"]),

        "title":
            str(book["title"]),

        "author":
            str(book["author"]),

        "image":
            str(book["image"]),

        "price":
            int(book["price"]),

        "score":
            round(float(score), 2)

    })

# =========================================
# OUTPUT
# =========================================

output = {

    "recommendations":
        result,

    "neighbors":
        neighbor_data,

    "contributions":
        contribution_data,

    "predictions":
        prediction_data

}

print(
    json.dumps(output)
)

conn.close()