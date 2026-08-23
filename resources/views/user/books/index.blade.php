@extends('layouts.user')

@section('content')

<style>

/*==================================================
                    GLOBAL
==================================================*/

body{
    background:#f4f7fb;
    font-family:'Poppins',sans-serif;
}

.books-page{
    padding-bottom:60px;
}

.container-fluid-custom{
    width:95%;
    max-width:1450px;
    margin:auto;
}

/*==================================================
                    HERO
==================================================*/

.books-hero{

    background:linear-gradient(135deg,#4F46E5,#7C3AED);

    border-radius:28px;

    padding:55px 60px;

    color:#fff;

    margin:25px 0 45px;

    position:relative;

    overflow:hidden;

}

.books-hero::before{

    content:"";

    position:absolute;

    width:280px;

    height:280px;

    right:-70px;

    top:-70px;

    border-radius:50%;

    background:rgba(255,255,255,.08);

}

.books-hero::after{

    content:"";

    position:absolute;

    width:180px;

    height:180px;

    left:-60px;

    bottom:-60px;

    border-radius:50%;

    background:rgba(255,255,255,.05);

}

.hero-title{

    font-size:48px;

    font-weight:800;

    margin-bottom:15px;

    line-height:1.2;

}

.hero-desc{

    font-size:16px;

    line-height:1.8;

    color:rgba(255,255,255,.9);

    max-width:620px;

    margin-bottom:30px;

}

.hero-search{

    max-width:620px;

    position:relative;

}

.hero-search input{

    width:100%;

    border:none;

    border-radius:50px;

    padding:16px 22px 16px 55px;

    font-size:15px;

    outline:none;

    box-shadow:0 10px 25px rgba(0,0,0,.12);

}

.hero-search i{

    position:absolute;

    left:22px;

    top:18px;

    color:#94A3B8;

    font-size:18px;

}

/*==================================================
                TOOLBAR
==================================================*/

.toolbar{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:35px;

    gap:20px;

}

.toolbar-left h3{

    font-size:32px;

    font-weight:700;

    color:#1E293B;

    margin-bottom:6px;

}

.toolbar-left p{

    color:#64748B;

    margin:0;

}

.toolbar-right{

    display:flex;

    align-items:center;

    gap:15px;

}

.sort-select{

    min-width:220px;

    border-radius:14px;

    border:1px solid #E2E8F0;

    padding:12px 15px;

    font-size:14px;

    outline:none;

}

/*==================================================
                BOOK GRID
==================================================*/

.book-grid{

    margin-top:10px;

}

.book-card{

    background:#fff;

    border-radius:18px;

    overflow:hidden;

    box-shadow:0 10px 28px rgba(15,23,42,.08);

    transition:.3s;

    height:100%;

}

.book-card:hover{

    transform:translateY(-8px);

    box-shadow:0 20px 40px rgba(15,23,42,.12);

}

.book-cover{

    width:100%;

    height:250px;

    object-fit:cover;

    background:#f1f5f9;

}

.book-body{

    padding:18px;

}

.book-badge{

    display:inline-block;

    background:#DBEAFE;

    color:#2563EB;

    font-size:11px;

    font-weight:600;

    padding:5px 12px;

    border-radius:30px;

    margin-bottom:12px;

}

.book-title{

    font-size:17px;

    font-weight:700;

    color:#1E293B;

    line-height:1.45;

    height:48px;

    overflow:hidden;

}

.book-author{

    color:#64748B;

    font-size:13px;

    margin-top:8px;

    height:20px;

    overflow:hidden;

}

.book-rating{

    margin-top:12px;

    color:#F59E0B;

    font-size:14px;

}

.book-price{

    color:#2563EB;

    font-size:24px;

    font-weight:800;

    margin-top:12px;

}

.book-btn{

    width:100%;

    margin-top:18px;

    border-radius:30px;

    font-weight:600;

}

/*==================================================
                PAGINATION
==================================================*/

.pagination{

    justify-content:center;

    margin-top:50px;

}

.page-link{

    border:none;

    margin:0 4px;

    border-radius:10px;

    color:#2563EB;

    padding:10px 16px;

}

.page-item.active .page-link{

    background:#2563EB;

    color:#fff;

}

/*==================================================
                RESPONSIVE
==================================================*/

@media(max-width:992px){

.books-hero{

padding:35px;

}

.hero-title{

font-size:36px;

}

.toolbar{

flex-direction:column;

align-items:flex-start;

}

.toolbar-right{

width:100%;

}

.sort-select{

width:100%;

}

}

</style>

<div class="books-page">

<div class="container-fluid-custom">

<!-- =====================================================
                        HERO
====================================================== -->

<div class="books-hero">

    <h1 class="hero-title">

        Temukan Buku yang Anda Sukai

    </h1>

    <p class="hero-desc">

        Dapatkan rekomendasi buku berdasarkan preferensi Anda, lihat buku dengan rating 
        tertinggi, dan jelajahi koleksi terbaru di Book Store.

    </p>

    <form action="{{ route('user.books.index') }}"
          method="GET"
          class="hero-search">

        <i class="fa-solid fa-magnifying-glass"></i>

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search by title or author...">

    </form>

</div>

<!-- =====================================================
                    TOOLBAR
====================================================== -->

<div class="toolbar">

    <div class="toolbar-left">

        <h3>

            Daftar Buku

        </h3>

        <p>

            Menampilkan
            <strong>{{ $books->firstItem() ?? 0 }}</strong>
            -
            <strong>{{ $books->lastItem() ?? 0 }}</strong>

            Dari

            <strong>{{ $books->total() }}</strong>

            Buku

        </p>

    </div>

    <div class="toolbar-right">

        <form action="{{ route('user.books.index') }}"
              method="GET"
              class="d-flex align-items-center gap-3">

            {{-- mempertahankan pencarian saat sort --}}

            <input
                type="hidden"
                name="search"
                value="{{ request('search') }}">

            <select
                class="sort-select"
                name="sort"
                onchange="this.form.submit()">

                <option value="latest"
                    {{ request('sort')=='latest'?'selected':'' }}>
                    Terbaru
                </option>

                <option value="rating"
                    {{ request('sort')=='rating'?'selected':'' }}>
                    Rating Tertinggi
                </option>

                <option value="price_low"
                    {{ request('sort')=='price_low'?'selected':'' }}>
                    Harga : Termurah → Termahal
                </option>

                <option value="price_high"
                    {{ request('sort')=='price_high'?'selected':'' }}>
                    Harga : Termahal → Termurah
                </option>

                <option value="title"
                    {{ request('sort')=='title'?'selected':'' }}>
                    A - Z
                </option>

            </select>

        </form>

    </div>

</div>

<!-- =====================================================
                    BOOK GRID
====================================================== -->

<div class="row g-4 book-grid">

@forelse($books as $book)

<div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">

    <div class="book-card">

        <img
            src="{{ $book->image }}"
            class="book-cover"
            alt="{{ $book->title }}"
            onerror="this.onerror=null;this.src='{{ asset('images/no-cover.png') }}';">

        <div class="book-body">

            <span class="book-badge">

                Book Collection

            </span>

            <div class="book-title">

                {{ \Illuminate\Support\Str::limit($book->title,60) }}

            </div>

            <div class="book-author">

                <i class="fa-solid fa-user-pen me-1"></i>

                {{ $book->author }}

            </div>

            <div class="book-rating">

                <i class="fa-solid fa-star text-warning"></i>

                <strong>

                    {{ number_format($book->ratings_avg_rating ?? 0,1) }}

                </strong>

                <span class="text-muted">

                    ({{ $book->ratings_count ?? 0 }} ratings)

                </span>

            </div>

            <div class="book-price">

                Rp {{ number_format($book->price,0,',','.') }}

            </div>

            <a href="{{ route('user.books.show',$book->id) }}"
               class="btn btn-primary book-btn">

                <i class="fa-solid fa-book-open me-2"></i>

                View Details

            </a>

        </div>

    </div>

</div>

@empty

<div class="col-12">

    <div class="alert alert-light border rounded-4 text-center py-5">

        <h4 class="fw-bold mb-3">

            No Books Found

        </h4>

        <p class="text-muted mb-0">

            No books match your search.

        </p>

    </div>

</div>

@endforelse

</div>

<!-- ==========================================
                PAGINATION
=========================================== -->

@if($books->hasPages())

<div class="d-flex justify-content-center mt-5">

    {{ $books->appends(request()->query())->links() }}

</div>

@endif

</div>

</div>

<!-- ==========================================
                FOOTER
=========================================== -->



</div>

</div>

@endsection


