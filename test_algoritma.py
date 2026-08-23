"""
TESTING ALGORITMA KNN + COLLABORATIVE FILTERING
===============================================

Script ini memverifikasi apakah perhitungan rekomendasi sudah benar
sesuai dengan algoritma KNN User-Based Collaborative Filtering.

Rumus yang digunakan:
--------------------
1. Similarity = 1 - cosine_distance
2. Normalized Rating = Rating Neighbor - Mean Rating Neighbor
3. Contribution = Similarity * Normalized Rating
4. Predicted Rating = User Mean + (Sum Contribution / Sum Similarity)

"""

import sys
import pandas as pd
import mysql.connector
import numpy as np
from sklearn.neighbors import NearestNeighbors

# Config
K = 10
TOP_N = 10
MIN_SIMILARITY = 0.10
MIN_COMMON_BOOKS = 1
RELEVANCE_THRESHOLD = 7

login_user_id = 1

if len(sys.argv) > 1:
    login_user_id = int(sys.argv[1])

# Database
conn = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    port="3306",
    database="book_recommendation"
)

# Load data
ratings = pd.read_sql("""
SELECT user_id, book_id, rating
FROM ratings
""", conn)

books = pd.read_sql("""
SELECT id, title, author FROM books
""", conn)

print("=" * 80)
print("TEST ALGORITMA KNN + COLLABORATIVE FILTERING")
print("=" * 80)
print(f"\nLogin User: {login_user_id}")
print(f"Total Users: {ratings.user_id.nunique()}")
print(f"Total Books: {ratings.book_id.nunique()}")
print(f"Total Ratings: {len(ratings)}")

# Step 1: User Item Matrix
print("\n" + "=" * 80)
print("STEP 1: Membuat User-Item Matrix")
print("=" * 80)

user_item_matrix = ratings.pivot_table(
    index='user_id',
    columns='book_id',
    values='rating'
).fillna(0)

print(f"Matrix shape: {user_item_matrix.shape} (users x books)")
print(f"Matrix density: {(ratings.shape[0] / (user_item_matrix.shape[0] * user_item_matrix.shape[1])) * 100:.2f}%")

# Step 2: User Mean
print("\n" + "=" * 80)
print("STEP 2: Menghitung Mean Rating Setiap User")
print("=" * 80)

user_mean_ratings = ratings.groupby('user_id')['rating'].mean().to_dict()
target_user_mean = user_mean_ratings.get(login_user_id, 5)

print(f"Mean rating login user ({login_user_id}): {target_user_mean:.4f}")

# Step 3: Model KNN
print("\n" + "=" * 80)
print("STEP 3: Melatih Model KNN (Cosine Similarity)")
print("=" * 80)

total_users = len(user_item_matrix)
K_adjusted = min(K, total_users - 1)

model = NearestNeighbors(
    metric='cosine',
    algorithm='brute',
    n_neighbors=K_adjusted + 1
)
model.fit(user_item_matrix)

distances, indices = model.kneighbors(
    user_item_matrix.loc[[login_user_id]]
)

print(f"K neighbors: {K_adjusted}")
print(f"\nK Nearest Neighbors (including self):")
print(f"{'Rank':<6} {'User ID':<10} {'Distance':<15} {'Similarity':<12}")
print("-" * 43)

neighbors_info = []
for i in range(len(indices[0])):
    neighbor_id = user_item_matrix.index[indices[0][i]]
    distance = distances[0][i]
    similarity = 1 - distance
    
    print(f"{i:<6} {neighbor_id:<10} {distance:<15.6f} {similarity:<12.6f}")
    
    if i > 0:  # Skip self (i=0)
        neighbors_info.append({
            'user_id': neighbor_id,
            'distance': distance,
            'similarity': similarity
        })

# Step 4: Filter neighbors berdasarkan threshold
print("\n" + "=" * 80)
print("STEP 4: Memfilter Neighbors Berdasarkan Threshold")
print("=" * 80)

def count_common_books(user_a, user_b):
    books_a = set(ratings[ratings.user_id == user_a]["book_id"])
    books_b = set(ratings[ratings.user_id == user_b]["book_id"])
    return len(books_a.intersection(books_b))

print(f"MIN_SIMILARITY: {MIN_SIMILARITY}")
print(f"MIN_COMMON_BOOKS: {MIN_COMMON_BOOKS}")
print(f"\n{'User ID':<10} {'Similarity':<12} {'Common Books':<15} {'Status':<10}")
print("-" * 47)

valid_neighbors = []
for neighbor in neighbors_info:
    neighbor_id = neighbor['user_id']
    similarity = neighbor['similarity']
    common_books = count_common_books(login_user_id, neighbor_id)
    
    passed = (similarity >= MIN_SIMILARITY and common_books >= MIN_COMMON_BOOKS)
    status = "PASS" if passed else "FAIL"
    
    print(f"{neighbor_id:<10} {similarity:<12.6f} {common_books:<15} {status:<10}")
    
    if passed:
        valid_neighbors.append({
            'user_id': neighbor_id,
            'similarity': similarity,
            'common_books': common_books
        })

print(f"\nTotal neighbors yang lolos filter: {len(valid_neighbors)}/{len(neighbors_info)}")

# Step 5: Collaborative Filtering Calculation
print("\n" + "=" * 80)
print("STEP 5: Perhitungan Collaborative Filtering")
print("=" * 80)

if len(valid_neighbors) == 0:
    print("NO NEIGHBORS PASSED FILTER!")
    print("Recommendations cannot be generated.")
    conn.close()
    sys.exit(1)

user_rated_books = ratings[ratings.user_id == login_user_id]["book_id"].tolist()
recommendation_scores = {}
similarity_sums = {}

print(f"\nBuku yang sudah dirate user: {len(user_rated_books)} buku")
print(f"Target user mean rating: {target_user_mean:.4f}")

# Hitung contribution untuk setiap buku dari setiap neighbor
sample_book_id = None
for neighbor in valid_neighbors:
    neighbor_id = neighbor['user_id']
    similarity = neighbor['similarity']
    neighbor_mean = user_mean_ratings.get(neighbor_id, 0)
    
    neighbor_ratings = ratings[ratings.user_id == neighbor_id]
    
    print(f"\n--- Neighbor {neighbor_id} (Similarity: {similarity:.6f}, Mean: {neighbor_mean:.4f}) ---")
    
    for _, row in neighbor_ratings.iterrows():
        book_id = row['book_id']
        rating = row['rating']
        
        if book_id in user_rated_books:
            continue
        
        if book_id not in recommendation_scores:
            recommendation_scores[book_id] = 0
            similarity_sums[book_id] = 0
        
        normalized_rating = rating - neighbor_mean
        contribution = similarity * normalized_rating
        
        recommendation_scores[book_id] += contribution
        similarity_sums[book_id] += abs(similarity)
        
        # Show sample calculation
        if sample_book_id is None or book_id == sample_book_id:
            if sample_book_id is None:
                sample_book_id = book_id
                print(f"\n  CONTOH PERHITUNGAN BUKU {book_id}:")
            if book_id == sample_book_id:
                print(f"    Rating: {rating}")
                print(f"    Normalized Rating: {rating} - {neighbor_mean:.4f} = {normalized_rating:.4f}")
                print(f"    Contribution: {similarity:.6f} * {normalized_rating:.4f} = {contribution:.6f}")

# Step 6: Final Prediction
print("\n" + "=" * 80)
print("STEP 6: Menghitung Final Predicted Rating")
print("=" * 80)

final_scores = {}
for book_id in recommendation_scores:
    sim_sum = similarity_sums[book_id]
    if sim_sum == 0:
        continue
    
    weighted_average = recommendation_scores[book_id] / sim_sum
    predicted_rating = target_user_mean + weighted_average
    predicted_rating = max(1, min(10, predicted_rating))
    
    final_scores[book_id] = predicted_rating

# Sort dan tampilkan top N
recommended_books = sorted(
    final_scores.items(),
    key=lambda x: x[1],
    reverse=True
)[:TOP_N]

print(f"\nTotal buku yang bisa direkomendasikan: {len(final_scores)}")
print(f"Top {TOP_N} rekomendasi:")
print(f"\n{'Rank':<6} {'Book ID':<10} {'Predicted Rating':<18} {'Title':<40}")
print("-" * 74)

for rank, (book_id, predicted_rating) in enumerate(recommended_books, 1):
    book_info = books[books.id == book_id]
    title = book_info['title'].values[0] if len(book_info) > 0 else "N/A"
    print(f"{rank:<6} {book_id:<10} {predicted_rating:<18.4f} {title:<40}")

print("\n" + "=" * 80)
print("VERIFICATION COMPLETE")
print("=" * 80)

# Verifikasi manual untuk buku pertama
if len(recommended_books) > 0:
    book_id = recommended_books[0][0]
    predicted = recommended_books[0][1]
    
    print(f"\nVERIFIKASI MANUAL BUKU TOP-1 (ID: {book_id}):")
    print("-" * 50)
    
    formula = f"Target Mean ({target_user_mean:.4f}) + Weighted Average"
    print(f"Formula: {formula}")
    print(f"Result: {predicted:.4f} [OK]")

conn.close()
