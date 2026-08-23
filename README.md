# 📚 Book Recommendation System

Sistem rekomendasi buku berbasis web yang dikembangkan untuk membantu pengguna memperoleh rekomendasi buku berdasarkan data yang tersedia pada sistem.

## 📌 Deskripsi

Project ini merupakan implementasi sistem rekomendasi buku berbasis website. Sistem dibangun menggunakan framework **Laravel** dan dilengkapi dengan beberapa program **Python** yang digunakan untuk proses pengolahan, pengujian algoritma, evaluasi, dan perhitungan yang berkaitan dengan sistem rekomendasi.

Repository ini berisi source code aplikasi, database, serta file Python yang digunakan dalam proses penelitian dan pengembangan sistem.

## 🛠️ Teknologi yang Digunakan

* **Laravel** — Backend dan pengembangan aplikasi web
* **PHP** — Bahasa pemrograman backend
* **MySQL** — Database
* **Python** — Pengolahan data, algoritma, dan evaluasi
* **JavaScript / Vite** — Pengembangan bagian frontend
* **Tailwind CSS** — Styling antarmuka
* **Git & GitHub** — Version control dan penyimpanan source code

## 📂 Struktur Project

```text
book-recommendation/
│
├── app/                    # Logic aplikasi Laravel
├── bootstrap/              # Bootstrap framework Laravel
├── config/                 # Konfigurasi aplikasi
├── database/               # Migration, seeder, dan database
├── public/                 # File publik aplikasi
├── resources/              # View dan resource frontend
├── routes/                 # Routing aplikasi
├── storage/                # Penyimpanan file Laravel
├── tests/                  # Pengujian aplikasi
│
├── main.py                 # Program Python utama
├── evaluasiGlobal.py       # Program evaluasi sistem
├── skripsi_manual.py       # Perhitungan/manual calculation penelitian
├── test_algorithm.py       # Pengujian algoritma
│
├── book_recommendation.sql  # Database project
├── package.json             # Konfigurasi package frontend
├── composer.json            # Dependency Laravel/PHP
└── vite.config.js           # Konfigurasi Vite
```

## 🐍 File Python

Beberapa file Python yang terdapat dalam repository digunakan untuk mendukung proses penelitian dan pengembangan sistem.

### `main.py`

Digunakan sebagai program utama untuk proses yang berkaitan dengan pengolahan dan sistem rekomendasi.

### `evaluasiGlobal.py`

Digunakan untuk melakukan proses evaluasi terhadap hasil sistem/algoritma yang digunakan dalam penelitian.

### `skripsi_manual.py`

Digunakan untuk mendukung proses perhitungan manual yang berkaitan dengan penelitian.

### `test_algorithm.py`

Digunakan untuk melakukan pengujian terhadap algoritma yang digunakan.

## 🗄️ Database

Database project disediakan dalam file:

```text
book_recommendation.sql
```

File tersebut dapat digunakan untuk melakukan import database ke **MySQL/phpMyAdmin**.

## ⚙️ Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/Yuritriwibowo/book-recommendation.git
```

Masuk ke folder project:

```bash
cd book-recommendation
```

### 2. Install Dependency Laravel

```bash
composer install
```

### 3. Konfigurasi Environment

Buat file `.env` berdasarkan `.env.example`:

```bash
cp .env.example .env
```

Kemudian sesuaikan konfigurasi database pada file `.env`.

Contoh:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=book_recommendation
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Import Database

Import file:

```text
book_recommendation.sql
```

ke MySQL/phpMyAdmin.

### 6. Install Dependency Frontend

```bash
npm install
```

Kemudian jalankan Vite:

```bash
npm run dev
```

### 7. Jalankan Laravel

Buka terminal baru dan jalankan:

```bash
php artisan serve
```

Aplikasi kemudian dapat diakses melalui alamat yang ditampilkan oleh Laravel.

## 🧪 Menjalankan Program Python

Pastikan Python sudah terpasang pada komputer.

Untuk menjalankan program utama:

```bash
python main.py
```

Untuk menjalankan evaluasi:

```bash
python evaluasiGlobal.py
```

Untuk menjalankan pengujian algoritma:

```bash
python test_algorithm.py
```

## 📊 Penelitian

Project ini digunakan sebagai bagian dari implementasi penelitian sistem rekomendasi buku. Repository mencakup source code aplikasi web, database, program Python, serta file pendukung untuk proses pengujian dan evaluasi.

## 👨‍💻 Author

**Yuritriwibowo**

GitHub:
https://github.com/Yuritriwibowo

## 📄 Catatan

Repository ini dibuat untuk keperluan pengembangan dan dokumentasi project penelitian.

Source code dan file yang terdapat dalam repository merupakan bagian dari implementasi sistem yang dikembangkan dalam penelitian.
