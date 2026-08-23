@extends('layouts.shop')

@section('title', 'Home')

@section('content')

<!-- =========================
        HERO SECTION
========================= -->

<section class="hero-section">

    <div class="container">

        <div class="row align-items-center min-vh-100">

            <div class="col-lg-6">

                <span class="hero-tag">

                    📚 Welcome to BookStore

                </span>

                <h1 class="hero-title mt-4">

                    Find Your

                    <span>Next Favorite Book</span>

                </h1>

                <p class="hero-description">

                    Discover thousands of books from various categories.

                    Login to receive personalized book recommendations
                    powered by User-Based Collaborative Filtering
                    and K-Nearest Neighbor.

                </p>

                <div class="mt-5">

                    <a href="#recommended-books"
                        class="btn btn-primary btn-lg rounded-pill px-4 me-3">

                        <i class="fas fa-book-open me-2"></i>

                        Explore Books

                    </a>

                    <a href="{{ route('user.login') }}"class="btn btn-outline-primary btn-lg rounded-pill px-4">

                        <i class="fas fa-sign-in-alt me-2"></i>

                        Login

                    </a>

                </div>

            </div>

            <div class="col-lg-6 text-center">

                <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?w=900"
                    class="img-fluid hero-image"
                    alt="Books">

            </div>

        </div>

    </div>

</section>

<!-- ===========================
        RECOMMENDED BOOKS
=========================== -->

<section id="recommended-books" class="recommended-section">

    <div class="container">

        <div class="text-center mb-5">

            <span class="section-badge">

                📖 Featured Collection

            </span>

            <h2 class="section-title mt-3">

                Recommended Books

            </h2>

            <p class="section-description">

                Explore our handpicked collection of books loved by readers.

            </p>

        </div>

        <div class="row">

            @foreach($books as $book)

            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4">

                <div class="book-card">

                    <div class="book-image-wrapper">

                        @if($book->image)

                            <img src="{{ $book->image }}"
                                 class="book-cover"
                                 alt="{{ $book->title }}"
                                 onerror="this.src='https://via.placeholder.com/300x420?text=No+Image'">

                        @else

                            <img src="https://via.placeholder.com/300x420?text=No+Image"
                                 class="book-cover">

                        @endif

                    </div>

                    <div class="book-body">

                        <span class="book-category">

                            Featured

                        </span>

                        <h5 class="book-title-card">

                            {{ Str::limit($book->title, 45) }}

                        </h5>

                        <p class="book-author">

                            <i class="fas fa-user-edit"></i>

                            {{ $book->author }}

                        </p>

                        <div class="book-price">

                            Rp {{ number_format($book->price,0,',','.') }}

                        </div>

                        <a href="{{ route('books.show',$book->id) }}"
                           class="btn btn-primary w-100 rounded-pill mt-3">

                            View Details

                        </a>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

        <div class="text-center mt-5">

            <a href="{{ route('user.login') }}"
               class="btn btn-outline-primary btn-lg rounded-pill px-5">

                View All Books

                <i class="fas fa-arrow-right ms-2"></i>

            </a>

        </div>

    </div>

</section>

<!-- ======================================
            WHY CHOOSE US
======================================= -->

<section class="why-section">

    <div class="container">

        <div class="text-center mb-5">

            <span class="section-badge">

                Why Choose Us

            </span>

            <h2 class="section-title mt-3">

                Why Readers Love BookStore

            </h2>

            <p class="section-description">

                Experience a smarter and more enjoyable way to discover books.

            </p>

        </div>

        <div class="row g-4">

            <div class="col-lg-3 col-md-6">

                <div class="feature-card">

                    <div class="feature-icon">

                        🤖

                    </div>

                    <h4>

                        AI Recommendation

                    </h4>

                    <p>

                        Personalized book recommendations using
                        User-Based Collaborative Filtering & KNN.

                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="feature-card">

                    <div class="feature-icon">

                        📚

                    </div>

                    <h4>

                        Large Collection

                    </h4>

                    <p>

                        Browse books from various genres and categories.

                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="feature-card">

                    <div class="feature-icon">

                        ⭐

                    </div>

                    <h4>

                        Trusted Ratings

                    </h4>

                    <p>

                        Read community ratings before choosing your next book.

                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="feature-card">

                    <div class="feature-icon">

                        🚀

                    </div>

                    <h4>

                        Fast Purchase

                    </h4>

                    <p>

                        Buy books easily after logging into your account.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ======================================
            STATISTICS
======================================= -->

<section class="stats-section">

    <div class="container">

        <div class="row text-center">

            <div class="col-lg-3 col-md-6 mb-4">

                <div class="stats-card">

                    <h2>

                        {{ \App\Models\Book::count() }}+

                    </h2>

                    <p>Total Books</p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6 mb-4">

    <div class="stats-card">

        <h2>

            {{ \App\Models\book::count() }}+

        </h2>

        <p>Categories</p>

    </div>

</div>

            <div class="col-lg-3 col-md-6 mb-4">

                <div class="stats-card">

                    <h2>

                        {{ \App\Models\User::count() }}+

                    </h2>

                    <p>Readers</p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6 mb-4">

                <div class="stats-card">

                    <h2>

                        {{ \App\Models\Rating::count() }}+

                    </h2>

                    <p>Ratings</p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ======================================
        POPULAR CATEGORIES
======================================= -->

<section class="category-section">

    <div class="container">

        <div class="text-center mb-5">

            <span class="section-badge">

                Browse Books

            </span>

            <h2 class="section-title mt-3">

                Popular Categories

            </h2>

            <p class="section-description">

                Explore books from your favorite categories.

            </p>

        </div>

        <div class="row g-4">

            <div class="col-lg-2 col-md-4 col-6">

                <div class="category-card">

                    💻

                    <h5>Program</h5>

                </div>

            </div>

            <div class="col-lg-2 col-md-4 col-6">

                <div class="category-card">

                    📖

                    <h5>Novel</h5>

                </div>

            </div>

            <div class="col-lg-2 col-md-4 col-6">

                <div class="category-card">

                    💼

                    <h5>Business</h5>

                </div>

            </div>

            <div class="col-lg-2 col-md-4 col-6">

                <div class="category-card">

                    🧠

                    <h5>Psychology</h5>

                </div>

            </div>

            <div class="col-lg-2 col-md-4 col-6">

                <div class="category-card">

                    🏛

                    <h5>History</h5>

                </div>

            </div>

            <div class="col-lg-2 col-md-4 col-6">

                <div class="category-card">

                    👶

                    <h5>Children</h5>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection


@push('styles')

<style>

/*==========================================
            HERO
==========================================*/

.hero-section{

    background:#f8fafc;

    padding:60px 0;

}

.hero-tag{

    background:#e0f2fe;

    color:#2563eb;

    padding:10px 20px;

    border-radius:30px;

    font-weight:600;

}

.hero-title{

    font-size:60px;

    font-weight:800;

    line-height:1.2;

    color:#0f172a;

}

.hero-title span{

    color:#2563eb;

}

.hero-description{

    margin-top:25px;

    font-size:18px;

    color:#64748b;

    line-height:1.9;

}

.hero-image{

    border-radius:25px;

    box-shadow:0 20px 60px rgba(0,0,0,.15);

    transition:.4s;

}

.hero-image:hover{

    transform:scale(1.03);

}

.btn{

    padding:14px 32px;

    font-weight:600;

}

@media(max-width:992px){

.hero-section{

text-align:center;

padding:80px 0;

}

.hero-title{

font-size:42px;

}

.hero-image{

margin-top:50px;

}

}

/*==========================================
        RECOMMENDED BOOKS
==========================================*/

.recommended-section{

    padding:100px 0;

    background:#ffffff;

}

.section-badge{

    display:inline-block;

    background:#dbeafe;

    color:#2563eb;

    padding:10px 20px;

    border-radius:30px;

    font-weight:600;

}

.section-title{

    font-size:42px;

    font-weight:800;

    color:#0f172a;

}

.section-description{

    color:#64748b;

    max-width:650px;

    margin:auto;

}

.book-card{

    background:#fff;

    border-radius:20px;

    overflow:hidden;

    box-shadow:0 10px 30px rgba(0,0,0,.08);

    transition:.35s;

    height:100%;

}

.book-card:hover{

    transform:translateY(-10px);

    box-shadow:0 20px 40px rgba(0,0,0,.15);

}

.book-image-wrapper{

    overflow:hidden;

}

.book-cover{

    width:100%;

    height:380px;

    object-fit:cover;

    transition:.4s;

}

.book-card:hover .book-cover{

    transform:scale(1.08);

}

.book-body{

    padding:25px;

}

.book-category{

    display:inline-block;

    background:#eff6ff;

    color:#2563eb;

    padding:6px 14px;

    border-radius:20px;

    font-size:13px;

    font-weight:600;

    margin-bottom:15px;

}

.book-title-card{

    font-size:22px;

    font-weight:700;

    color:#0f172a;

    min-height:60px;

}

.book-author{

    color:#64748b;

    margin:15px 0;

}

.book-price{

    color:#2563eb;

    font-size:24px;

    font-weight:800;

}

/*==========================================
            WHY CHOOSE US
==========================================*/

.why-section{

    padding:100px 0;

    background:#f8fafc;

}

.feature-card{

    background:#ffffff;

    padding:40px 30px;

    border-radius:20px;

    text-align:center;

    transition:.35s;

    box-shadow:0 10px 25px rgba(0,0,0,.05);

    height:100%;

}

.feature-card:hover{

    transform:translateY(-10px);

    box-shadow:0 20px 40px rgba(0,0,0,.12);

}

.feature-icon{

    width:80px;

    height:80px;

    margin:auto;

    border-radius:50%;

    background:#2563eb;

    color:white;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:34px;

    margin-bottom:25px;

}

.feature-card h4{

    font-weight:700;

    margin-bottom:15px;

    color:#0f172a;

}

.feature-card p{

    color:#64748b;

    line-height:1.8;

}

/*==========================================
            STATISTICS
==========================================*/

.stats-section{

    padding:90px 0;

    background:#2563eb;

}

.stats-card{

    color:white;

}

.stats-card h2{

    font-size:52px;

    font-weight:800;

    margin-bottom:10px;

}

.stats-card p{

    font-size:18px;

    opacity:.9;

}

/*==========================================
        POPULAR CATEGORY
==========================================*/

.category-section{

    padding:100px 0;

    background:white;

}

.category-card{

    background:#f8fafc;

    border-radius:20px;

    padding:35px 20px;

    text-align:center;

    transition:.35s;

    cursor:pointer;

    height:100%;

}

.category-card:hover{

    background:#2563eb;

    color:white;

    transform:translateY(-10px);

}

.category-card{

    font-size:48px;

}

.category-card h5{

    margin-top:20px;

    font-weight:700;

}



</style>

@endpush