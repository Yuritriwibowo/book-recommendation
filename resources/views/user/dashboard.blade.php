@extends('layouts.user')

@section('content')

<style>

/* =========================================================
                    DASHBOARD
========================================================= */

.dashboard{
    padding-bottom:40px;
}

/* =========================================================
                    HERO
========================================================= */

.hero{
    background:linear-gradient(135deg,#2563EB,#3B82F6);
    border-radius:24px;
    padding:45px 50px;
    color:#fff;
    margin-bottom:45px;
    overflow:hidden;
    position:relative;
}

.hero::before{
    content:'';
    position:absolute;
    width:260px;
    height:260px;
    right:-80px;
    top:-80px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
}

.hero h1{
    font-size:38px;
    font-weight:700;
    margin-bottom:15px;
}

.hero p{
    max-width:520px;
    font-size:15px;
    line-height:1.8;
    color:rgba(255,255,255,.9);
    margin-bottom:25px;
}

.hero .btn{
    border-radius:30px;
    padding:11px 22px;
    font-weight:600;
}

/* =========================================================
                    SECTION
========================================================= */

.section{
    margin-bottom:55px;
}

.section-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:22px;
}

.section-header h2{
    font-size:26px;
    font-weight:700;
    color:#1E293B;
    margin:0;
}

.section-header p{
    margin:6px 0 0;
    color:#64748B;
    font-size:14px;
}

.view-all{
    color:#2563EB;
    font-weight:600;
    text-decoration:none;
}

.view-all:hover{
    color:#1D4ED8;
}

/* =========================================================
                    BOOK CARD
========================================================= */

.book-card{
    background:#fff;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(15,23,42,.08);
    transition:.25s;
    height:100%;
}

.book-card:hover{
    transform:translateY(-6px);
    box-shadow:0 16px 32px rgba(15,23,42,.12);
}

.book-cover{
    width:100%;
    height:185px;
    object-fit:cover;
}

.book-body{
    padding:15px;
}

.book-badge{
    display:inline-block;
    background:#DBEAFE;
    color:#2563EB;
    padding:5px 10px;
    border-radius:20px;
    font-size:11px;
    font-weight:600;
    margin-bottom:10px;
}

.book-title{
    font-size:15px;
    font-weight:600;
    color:#1E293B;
    line-height:1.5;
    height:44px;
    overflow:hidden;
    display:-webkit-box;
    -webkit-line-clamp:2;
    -webkit-box-orient:vertical;
}

.book-author{
    color:#64748B;
    font-size:13px;
    margin-top:6px;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
}

.book-rating{
    margin-top:10px;
    font-size:13px;
}

.book-price{
    color:#2563EB;
    font-size:17px;
    font-weight:700;
    margin-top:10px;
}

.book-btn{
    width:100%;
    border-radius:30px;
    margin-top:15px;
    font-size:13px;
    font-weight:600;
    padding:9px;
}

/* =========================================================
                    RESPONSIVE
========================================================= */

@media(max-width:991px){

.hero{
    padding:35px;
}

.hero h1{
    font-size:30px;
}

.section-header{
    flex-direction:column;
    align-items:flex-start;
    gap:10px;
}

}

</style>

<div class="dashboard">

    <!-- HERO -->

    <div class="hero">

        <h1>

            Temukan Buku Favoritmu 

        </h1>

        <p>

            Jelajahi rekomendasi buku untuk Anda, buku dengan rating 
            tertinggi, dan koleksi terbaru yang tersedia di toko kami.

        </p>

        <a href="{{ route('user.books.index') }}"
           class="btn btn-light">

            <i class="fa-solid fa-book-open me-2"></i>

            Daftar Buku

        </a>

    </div>

{{-- =====================================================
    RECOMMENDED FOR YOU
===================================================== --}}

@if($hasRating && $recommendedBooks->count() > 0)

<div class="section-header">

    <div>

        <h2>
            <i class="fa-solid fa-sparkles text-primary me-2"></i>
            Recommended For You
        </h2>

        <p>
            Personalized recommendations selected for you.
        </p>

    </div>

    <a href="{{ route('user.books.index') }}" class="view-all">

        View All
        <i class="fa-solid fa-arrow-right ms-1"></i>

    </a>

</div>


<div class="row g-4">

    @foreach($recommendedBooks as $book)

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">

        <div class="book-card">

            <img
                src="{{ $book->image }}"
                class="book-cover"
                alt="{{ $book->title }}"
                onerror="this.onerror=null;this.src='{{ asset('images/no-cover.png') }}';"
            >

            <div class="book-body">

                <span class="book-badge">
                    Recommended
                </span>

                <div class="book-title">

                    {{ $book->title }}

                </div>

                <div class="book-author">

                    {{ $book->author }}

                </div>

                <div class="book-rating">

                    <i class="fa-solid fa-star text-warning"></i>

                    {{ number_format($book->ratings_avg_rating ?? 0, 1) }}

                </div>

                <div class="book-price">

                    Rp {{ number_format($book->price, 0, ',', '.') }}

                </div>

                <a
                    href="{{ route('user.books.show', $book->id) }}"
                    class="btn btn-outline-primary book-btn"
                >

                    Details
                    <i class="fa-solid fa-arrow-right ms-1"></i>

                </a>

            </div>

        </div>

    </div>

    @endforeach

</div>

@endif

{{-- =====================================================
        TOP RATED BOOKS
===================================================== --}}

<div class="section">

    <div class="section-header">

        <div>

            <h2>

                <i class="fa-solid fa-star text-warning me-2"></i>

                Top Rated Books

            </h2>

            <p>

                Buku-buku dengan rating tertinggi menurut pembaca kami.

            </p>

        </div>

        <a href="{{ route('user.books.index') }}" class="view-all">

            Lihat Semua
            <i class="fa-solid fa-arrow-right ms-1"></i>

        </a>

    </div>

    <div class="row g-4">

        @foreach($topRatedBooks as $book)

        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">

            <div class="book-card">

                <img src="{{ $book->image }}"
                class="book-cover"
                alt="{{ $book->title }}"
                onerror="this.onerror=null;this.src='{{ asset('images/no-cover.png') }}';">

                <div class="book-body">

                    <span class="book-badge">

                        Top Rated

                    </span>

                    <div class="book-title">

                        {{ $book->title }}

                    </div>

                    <div class="book-author">

                        {{ $book->author }}

                    </div>

                    <div class="book-rating">

                        <i class="fa-solid fa-star text-warning"></i>

                        {{ number_format($book->ratings_avg_rating ?? 0,1) }}

                    </div>

                    <div class="book-price">

                        Rp {{ number_format($book->price,0,',','.') }}

                    </div>

                    <a href="{{ route('user.books.show',$book->id) }}"
                       class="btn btn-outline-primary book-btn">

                        Details
                        <i class="fa-solid fa-arrow-right ms-1"></i>

                    </a>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

{{-- =====================================================
        NEW ARRIVAL
===================================================== --}}

<div class="section">

    <div class="section-header">

        <div>

            <h2>

                <i class="fa-solid fa-book-open text-primary me-2"></i>

                New Arrival

            </h2>

            <p>

                Buku-buku baru yang telah ditambahkan ke toko buku kami.

            </p>

        </div>

        <a href="{{ route('user.books.index') }}" class="view-all">

            Lihat Semua
            <i class="fa-solid fa-arrow-right ms-1"></i>

        </a>

    </div>

    <div class="row g-4">

        @foreach($newBooks as $book)

        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">

            <div class="book-card">

                <img src="{{ $book->image }}"
                class="book-cover"
                alt="{{ $book->title }}"
                onerror="this.onerror=null;this.src='{{ asset('images/no-cover.png') }}';">

                <div class="book-body">

                    <span class="book-badge">

                        New

                    </span>

                    <div class="book-title">

                        {{ $book->title }}

                    </div>

                    <div class="book-author">

                        {{ $book->author }}

                    </div>

                    <div class="book-rating">

                        <i class="fa-solid fa-star text-warning"></i>

                        {{ number_format($book->ratings_avg_rating ?? 0,1) }}

                    </div>

                    <div class="book-price">

                        Rp {{ number_format($book->price,0,',','.') }}

                    </div>

                    <a href="{{ route('user.books.show',$book->id) }}"
                       class="btn btn-outline-primary book-btn">

                        Details
                        <i class="fa-solid fa-arrow-right ms-1"></i>

                    </a>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

</div>

@endsection