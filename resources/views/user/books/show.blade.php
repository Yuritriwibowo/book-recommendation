@extends('layouts.user')

@section('content')

<style>

/*==================================
            DETAIL PAGE
===================================*/

.detail-page{

    max-width:1250px;

    margin:auto;

}

/*==================================
        BREADCRUMB
===================================*/

.breadcrumb-custom{

    display:flex;

    align-items:center;

    gap:10px;

    margin-bottom:30px;

    font-size:15px;

}

.breadcrumb-custom a{

    color:#64748B;

    text-decoration:none;

    font-weight:500;

}

.breadcrumb-custom a:hover{

    color:#2563EB;

}

.breadcrumb-custom span{

    color:#94A3B8;

}

/*==================================
        MAIN CARD
===================================*/

.detail-card{

    background:#fff;

    border-radius:24px;

    padding:45px;

    box-shadow:0 15px 35px rgba(15,23,42,.08);

}

/*==================================
        BOOK COVER
===================================*/

.cover-wrapper{

    text-align:center;

}

.book-cover{

    width:250px;

    height:360px;

    object-fit:cover;

    border-radius:18px;

    box-shadow:0 20px 45px rgba(15,23,42,.18);

    transition:.3s;

}

.book-cover:hover{

    transform:translateY(-6px);

}

/*==================================
        BOOK DETAIL
===================================*/

.book-title{

    font-size:38px;

    font-weight:800;

    color:#1E293B;

    line-height:1.3;

    margin-bottom:12px;

}

.book-author{

    color:#64748B;

    font-size:18px;

    margin-bottom:22px;

}

.rating-box{

    display:inline-flex;

    align-items:center;

    gap:10px;

    padding:12px 18px;

    border-radius:50px;

    background:#FFF7ED;

    color:#F59E0B;

    font-weight:700;

    margin-bottom:35px;

}

.rating-box i{

    font-size:18px;

}

/*==================================
        INFO LIST
===================================*/

.info-item{

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding:16px 0;

    border-bottom:1px solid #E2E8F0;

}

.info-item:last-child{

    border-bottom:none;

}

.info-title{

    color:#64748B;

    font-weight:500;

}

.info-value{

    color:#1E293B;

    font-weight:700;

}

/*==================================
        BUTTON
===================================*/

.action-group{

    display:flex;

    gap:15px;

    margin-top:35px;

    flex-wrap:wrap;

}

.btn-buy{

    background:linear-gradient(135deg,#2563EB,#4F46E5);

    color:#fff;

    border:none;

    border-radius:14px;

    padding:14px 28px;

    font-weight:600;

    box-shadow:0 10px 25px rgba(37,99,235,.25);

}

.btn-buy:hover{

    color:#fff;

    transform:translateY(-3px);

}

.btn-cart{

    background:#fff;

    border:2px solid #E2E8F0;

    color:#334155;

    border-radius:14px;

    padding:14px 28px;

    font-weight:600;

}

.btn-cart:hover{

    background:#2563EB;

    color:#fff;

    border-color:#2563EB;

}

/*==================================
        QUICK INFORMATION
===================================*/

.quick-info{

    margin-top:35px;

    background:#FFFFFF;

    border:1px solid #E2E8F0;

    border-radius:20px;

    padding:28px;

    box-shadow:0 8px 25px rgba(15,23,42,.05);

}

.quick-title{

    font-size:22px;

    font-weight:700;

    color:#1E293B;

    margin-bottom:25px;

}

.quick-grid{

    display:grid;

    grid-template-columns:repeat(2,minmax(0,1fr));

    gap:18px;

}

.quick-item{

    display:flex;

    align-items:center;

    gap:16px;

    padding:16px;

    border-radius:14px;

    background:#F8FAFC;

}

.quick-icon{

    width:52px;

    height:52px;

    border-radius:14px;

    display:flex;

    align-items:center;

    justify-content:center;

    background:#DBEAFE;

    color:#2563EB;

    font-size:20px;

}

.quick-label{

    font-size:13px;

    color:#64748B;

}

.quick-value{

    font-size:16px;

    font-weight:700;

    color:#1E293B;

}

@media(max-width:768px){

.quick-grid{

grid-template-columns:1fr;

}

}

/*==================================
        RESPONSIVE
===================================*/

@media(max-width:992px){

    .detail-card{

        padding:28px;

    }

    .book-cover{

        width:210px;

        height:300px;

        margin-bottom:30px;

    }

    .book-title{

        font-size:30px;

    }

}

</style>

<div class="detail-page">

    {{-- Breadcrumb --}}
    <div class="breadcrumb-custom">

        <a href="{{ route('user.dashboard') }}">

            <i class="fa-solid fa-house"></i>

            Dashboard

        </a>

        <span>/</span>

        <a href="{{ route('user.books.index') }}">

            Books

        </a>

        <span>/</span>

        <span>{{ Str::limit($book->title,30) }}</span>

    </div>

    <div class="detail-card">

        <div class="row align-items-center">

{{-- ===============================
        LEFT : BOOK COVER
================================ --}}

<div class="col-lg-4 text-center mb-4 mb-lg-0">

    <div class="cover-wrapper">

        <img src="{{ $book->image }}"
             alt="{{ $book->title }}"
             class="book-cover"
             onerror="this.src='https://via.placeholder.com/250x360?text=No+Image'">

    </div>

</div>

{{-- ===============================
        RIGHT : BOOK DETAIL
================================ --}}

<div class="col-lg-8">

    {{-- Book Title --}}
    <h1 class="book-title">

        {{ $book->title }}

    </h1>

    {{-- Author --}}
    <div class="book-author">

        <i class="fa-solid fa-pen-nib me-2 text-primary"></i>

        {{ $book->author }}

    </div>

    {{-- Rating --}}
    <div class="rating-box">

        <i class="fa-solid fa-star"></i>

        <span>

            {{ number_format($book->ratings_avg_rating ?? 0,1) }}

        </span>

        <small class="text-secondary">

            ({{ $book->ratings_count ?? 0 }} Ratings)

        </small>

    </div>

    {{-- Book Information --}}
    <div class="info-list">

        <div class="info-item">

            <span class="info-title">

                Publisher

            </span>

            <span class="info-value">

                {{ $book->publisher ?: '-' }}

            </span>

        </div>

        <div class="info-item">

            <span class="info-title">

                ISBN

            </span>

            <span class="info-value">

                {{ $book->isbn ?: '-' }}

            </span>

        </div>

        <div class="info-item">

            <span class="info-title">

                Publication Year

            </span>

            <span class="info-value">

                {{ $book->year ?: '-' }}

            </span>

        </div>

        <div class="info-item">

            <span class="info-title">

                Stock

            </span>

            <span class="info-value">

                {{ $book->stock }} Books

            </span>

        </div>

    </div>

        {{-- ===============================
            ACTION BUTTON
    ================================ --}}

    <div class="action-group">

        {{-- Buy Now --}}
        <form action="{{ route('user.checkout', $book->id) }}" method="POST">

            @csrf

            <button type="submit" class="btn btn-buy">

                <i class="fa-solid fa-bag-shopping me-2"></i>

                Beli Sekarang

            </button>

        </form>

        {{-- Add to Cart --}}
        <form action="{{ route('user.cart.add', $book->id) }}" method="POST">

            @csrf

            <button type="submit" class="btn btn-cart">

                <i class="fa-solid fa-cart-plus me-2"></i>

                Tambahkan ke Keranjang

            </button>

        </form>

    </div>

</div>

</div>

</div>

{{-- =====================================
        QUICK INFORMATION
====================================== --}}



</div>

@endsection