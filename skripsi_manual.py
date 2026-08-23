import pandas as pd
import mysql.connector

from sklearn.neighbors import NearestNeighbors

# ==========================================
# KONFIGURASI
# ==========================================

LOGIN_USER = 277157
K = 10
TOP_N = 10

print("="*70)
print("     PERHITUNGAN MANUAL SKRIPSI")
print(" USER-BASED COLLABORATIVE FILTERING + KNN")
print("="*70)

# ==========================================
# KONEKSI DATABASE
# ==========================================

conn = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    port="3306",
    database="book_recommendation"
)

print("\n[OK] Database berhasil terhubung.")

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
    title,
    author,
    price
FROM books
""", conn)

users = pd.read_sql("""
SELECT
    id,
    name
FROM users
""", conn)

print("\n==============================================")
print("STEP 1 : LOAD DATA")
print("==============================================")

print(f"Total User    : {users['id'].nunique()}")
print(f"Total Buku    : {books['id'].nunique()}")
print(f"Total Rating  : {len(ratings)}")

print("\n==============================================")
print("10 USER DENGAN JUMLAH RATING TERBANYAK")
print("==============================================")

user_counts = (
    ratings.groupby("user_id")
           .size()
           .sort_values(ascending=False)
)

print(user_counts.head(10))

print("\n==============================================")
print("STEP 2 : DATA PREPROCESSING")
print("==============================================")

print("\nLogin User :", LOGIN_USER)

# Mengecek apakah user ada
if LOGIN_USER not in ratings["user_id"].unique():
    print("User tidak ditemukan.")
    exit()

# Rating milik login user
user_rating = ratings[
    ratings.user_id == LOGIN_USER
]

print(f"Jumlah Rating User : {len(user_rating)}")

# Mean Rating User
user_mean = user_rating["rating"].mean()

print(f"Mean Rating User   : {round(user_mean,4)}")

print("\n----------------------------------------------")
print("DATA RATING USER")
print("----------------------------------------------")

print(user_rating.sort_values("book_id"))

print("\n==============================================")
print("VALIDASI DATASET")
print("==============================================")

print("\nMissing Value")

print(ratings.isnull().sum())

print("\nJumlah User")

print(ratings.user_id.nunique())

print("\nJumlah Buku")

print(ratings.book_id.nunique())

print("\nJumlah Rating")

print(len(ratings))

# ==============================================
# STEP 3 : USER ITEM MATRIX
# ==============================================

print("\n==============================================")
print("STEP 3 : USER ITEM MATRIX")
print("==============================================")

# Membentuk User-Item Matrix
user_item_matrix = ratings.pivot_table(
    index="user_id",
    columns="book_id",
    values="rating"
).fillna(0)

# Statistik Matrix
jumlah_user = user_item_matrix.shape[0]
jumlah_buku = user_item_matrix.shape[1]
jumlah_rating = len(ratings)

density = (jumlah_rating / (jumlah_user * jumlah_buku)) * 100

print(f"\nJumlah User pada Matrix   : {jumlah_user}")
print(f"Jumlah Buku pada Matrix   : {jumlah_buku}")
print(f"Jumlah Rating             : {jumlah_rating}")
print(f"Matrix Density            : {density:.4f}%")

# ==============================================
# MENAMPILKAN 10 BUKU YANG DIRATING LOGIN USER
# ==============================================

print("\n==============================================")
print("10 BUKU YANG DIRATING OLEH LOGIN USER")
print("==============================================")

# Ambil data rating login user
login_user_rating = ratings[
    ratings["user_id"] == LOGIN_USER
].sort_values(
    by="rating",
    ascending=False
)

# Ambil 10 rating tertinggi
login_user_rating = login_user_rating.head(10)

# Gabungkan dengan tabel books
login_user_rating = login_user_rating.merge(
    books,
    left_on="book_id",
    right_on="id",
    how="left"
)

# Tampilkan
print(
    login_user_rating[
        [
            "book_id",
            "title",
            "rating"
        ]
    ].to_string(index=False)
)

# ==============================================
# MEMBENTUK MATRIX KHUSUS LOGIN USER
# ==============================================

print("\n==============================================")
print("USER ITEM MATRIX LOGIN USER")
print("==============================================")

sample_books = login_user_rating["book_id"].tolist()

matrix_login_user = user_item_matrix.loc[
    [LOGIN_USER],
    sample_books
]

print(matrix_login_user)

print("\n==============================================")
print("SELESAI STEP 3")
print("==============================================")

# ==========================================
# STEP 4 : COSINE SIMILARITY & K-NEAREST NEIGHBOR
# ==========================================

print("\n==============================================")
print("STEP 4 : COSINE SIMILARITY")
print("==============================================")

# Konfigurasi sama seperti main.py
K = 10
MIN_SIMILARITY = 0.10
MIN_COMMON_BOOKS = 1

# Jika jumlah user kurang dari K
if len(user_item_matrix) <= K:
    K = len(user_item_matrix) - 1

# ==========================================
# FUNGSI MENGHITUNG COMMON BOOKS
# ==========================================

def count_common_books(user_a, user_b):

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

# ==========================================
# MEMBANGUN MODEL KNN
# ==========================================

model = NearestNeighbors(
    metric="cosine",
    algorithm="brute",
    n_neighbors=K + 1
)

model.fit(user_item_matrix)

distances, indices = model.kneighbors(
    user_item_matrix.loc[[LOGIN_USER]]
)

print(f"\nTarget User : {LOGIN_USER}")

print("\n--------------------------------------------------------------------------------")
print(f"{'User ID':<12}{'Similarity':<15}{'Common Books':<18}{'Status'}")
print("--------------------------------------------------------------------------------")

similar_users = []

for i in range(1, len(indices[0])):

    neighbor_id = user_item_matrix.index[
        indices[0][i]
    ]

    similarity = 1 - distances[0][i]

    common_books = count_common_books(
        LOGIN_USER,
        neighbor_id
    )

    passed = (
        similarity >= MIN_SIMILARITY
        and
        common_books >= MIN_COMMON_BOOKS
    )

    status = "LOLOS" if passed else "GAGAL"

    print(
        f"{neighbor_id:<12}"
        f"{similarity:<15.6f}"
        f"{common_books:<18}"
        f"{status}"
    )

    if passed:

        similar_users.append({

            "user_id": int(neighbor_id),

            "similarity": float(similarity)

        })

print("\n==============================================")
print("NEIGHBOR TERPILIH")
print("==============================================")

if len(similar_users) == 0:

    print("Tidak ada neighbor yang lolos filter.")

else:

    for i, n in enumerate(similar_users, 1):

        print(
            f"{i}. User {n['user_id']} "
            f"(Similarity = {n['similarity']:.6f})"
        )


# ==========================================
# STEP 5 : COLLABORATIVE FILTERING
# ==========================================

print("\n==============================================")
print("STEP 5 : COLLABORATIVE FILTERING")
print("==============================================")

# ==========================================
# MEAN RATING SETIAP USER
# ==========================================

user_mean_ratings = ratings.groupby(
    "user_id"
)["rating"].mean().to_dict()

target_user_mean = user_mean_ratings.get(
    LOGIN_USER,
    0
)

print(f"\nTarget User : {LOGIN_USER}")
print(f"Mean Rating : {target_user_mean:.4f}")

# ==========================================
# BUKU YANG SUDAH DIRATING LOGIN USER
# ==========================================

user_rated_books = ratings[
    ratings.user_id == LOGIN_USER
]["book_id"].tolist()

print(f"Jumlah Buku yang Sudah Dirating : {len(user_rated_books)}")

# ==========================================
# PROSES COLLABORATIVE FILTERING
# ==========================================

recommendation_scores = {}
similarity_sums = {}

contribution_data = []

print("\nNeighbor yang Digunakan")

for i, neighbor in enumerate(similar_users, start=1):

    print(
        f"{i}. User {neighbor['user_id']} "
        f"(Similarity = {neighbor['similarity']:.6f})"
    )

print("\n----------------------------------------------")
print("Menghitung kontribusi rating neighbor...")
print("----------------------------------------------")

jumlah_kandidat = 0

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

        # Lewati buku yang sudah dirating login user
        if book_id in user_rated_books:
            continue

        jumlah_kandidat += 1

        if book_id not in recommendation_scores:

            recommendation_scores[book_id] = 0
            similarity_sums[book_id] = 0

        normalized_rating = rating - neighbor_mean

        contribution = similarity * normalized_rating

        recommendation_scores[book_id] += contribution

        similarity_sums[book_id] += abs(similarity)

        contribution_data.append({

            "neighbor": neighbor_id,
            "book_id": book_id,
            "rating": rating,
            "mean": round(neighbor_mean,4),
            "normalized": round(normalized_rating,4),
            "similarity": round(similarity,6),
            "contribution": round(contribution,6)

        })

print(f"\nJumlah Neighbor Digunakan : {len(similar_users)}")
print(f"Jumlah Buku Kandidat      : {jumlah_kandidat}")
print(f"Jumlah Buku Unik          : {len(recommendation_scores)}")

print("\n==============================================")
print("COLLABORATIVE FILTERING BERHASIL")
print("==============================================")