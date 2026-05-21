import sys
import json

import pandas as pd
import mysql.connector

from sklearn.neighbors import NearestNeighbors

# =========================================
# USER LOGIN
# =========================================

if len(sys.argv) < 2:

    print("[]")

    sys.exit()

login_user_id = int(sys.argv[1])

# =========================================
# K VALUE
# =========================================

K = 5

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
# USER ITEM MATRIX
# =========================================

user_item_matrix = ratings.pivot_table(
    index='user_id',
    columns='book_id',
    values='rating'
).fillna(0)

# =========================================
# CHECK USER
# =========================================

if login_user_id not in user_item_matrix.index:

    print("[]")

    sys.exit()

# =========================================
# TRAIN KNN MODEL
# =========================================

model = NearestNeighbors(
    metric='cosine',
    algorithm='brute',
    n_neighbors=K + 1
)

model.fit(user_item_matrix)

# =========================================
# FIND SIMILAR USER
# =========================================

distances, indices = model.kneighbors(
    user_item_matrix.loc[[login_user_id]]
)

similar_users = []

for i in range(1, len(distances[0])):

    neighbor_user = user_item_matrix.index[
        indices[0][i]
    ]

    similarity = 1 - distances[0][i]

    similar_users.append({

        "user_id":
            int(neighbor_user),

        "similarity":
            float(similarity)
    })

# =========================================
# USER RATED BOOK
# =========================================

user_rated_books = ratings[
    ratings['user_id']
    == login_user_id
]['book_id'].tolist()

# =========================================
# RECOMMENDATION SCORE
# =========================================

recommendation_scores = {}

for neighbor in similar_users:

    neighbor_id = neighbor['user_id']

    similarity = neighbor['similarity']

    neighbor_ratings = ratings[
        ratings['user_id']
        == neighbor_id
    ]

    for _, row in neighbor_ratings.iterrows():

        book_id = row['book_id']

        rating = row['rating']

        # =====================================
        # SKIP RATED BOOK
        # =====================================

        if book_id in user_rated_books:
            continue

        # =====================================
        # ONLY HIGH RATING
        # =====================================

        if rating < 7:
            continue

        # =====================================
        # INIT SCORE
        # =====================================

        if book_id not in recommendation_scores:

            recommendation_scores[
                book_id
            ] = 0

        # =====================================
        # WEIGHTED SCORE
        # =====================================

        recommendation_scores[
            book_id
        ] += similarity * rating

# =========================================
# SORT SCORE
# =========================================

recommended_books = sorted(
    recommendation_scores.items(),
    key=lambda x: x[1],
    reverse=True
)

# =========================================
# TOP 10 RECOMMENDATION
# =========================================

result = []

for book_id, score in recommended_books[:10]:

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
# OUTPUT JSON
# =========================================

print(
    json.dumps(result)
)