@extends('layouts.user')

@section('content')
    <style>
        body {
            background: #f1f5f9;
        }

        .book-detail-card {
            border: none;
            border-radius: 32px;
            overflow: hidden;
            background: white;
            box-shadow: 0 25px 60px rgba(0, 0, 0, .08);
        }

        /* IMAGE */

        .book-image-wrapper {
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
            min-height: 100%;
            position: relative;
            overflow: hidden;
        }

        .book-image-wrapper::before {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            background: rgba(79, 70, 229, .08);
            border-radius: 50%;
            top: -100px;
            right: -100px;
        }

        .book-image {
            height: 620px;
            object-fit: contain;
            transition: .4s ease;
            z-index: 2;
            position: relative;
        }

        .book-image:hover {
            transform: scale(1.03);
        }

        /* BADGE */

        .book-badge {
            position: absolute;
            top: 25px;
            left: 25px;
            z-index: 5;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            padding: 10px 18px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 10px 25px rgba(79, 70, 229, .25);
        }

        /* CONTENT */

        .detail-content {
            padding: 50px;
        }

        .book-title {
            font-size: 3rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .book-author {
            color: #64748b;
            font-size: 18px;
            margin-bottom: 25px;
        }

        .rating-stars {
            color: #f59e0b;
            font-size: 18px;
            margin-bottom: 20px;
        }

        .book-price {
            font-size: 3rem;
            font-weight: 800;
            color: #4f46e5;
            margin-bottom: 30px;
        }

        /* INFO BOX */

        .info-box {
            background: #f8fafc;
            border-radius: 22px;
            padding: 22px;
            transition: .3s ease;
            border: 1px solid #e2e8f0;
            height: 100%;
        }

        .info-box:hover {
            transform: translateY(-5px);
            background: white;
            box-shadow: 0 15px 30px rgba(0, 0, 0, .06);
        }

        .info-label {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 8px;
            display: block;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .info-value {
            color: #0f172a;
            font-weight: 700;
            font-size: 18px;
        }

        /* BUTTON */

        .btn-modern {
            border: none;
            border-radius: 18px;
            padding: 16px 30px;
            font-weight: 700;
            font-size: 16px;
            transition: .3s ease;
        }

        .btn-buy {
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: white;
            box-shadow: 0 15px 30px rgba(34, 197, 94, .25);
        }

        .btn-buy:hover {
            transform: translateY(-3px);
            color: white;
        }

        .btn-cart {
            background: linear-gradient(135deg, #f59e0b, #f97316);
            color: white;
            box-shadow: 0 15px 30px rgba(249, 115, 22, .25);
        }

        .btn-cart:hover {
            transform: translateY(-3px);
            color: white;
        }

        /* ALERT */

        .custom-alert {
            border: none;
            border-radius: 20px;
            padding: 18px 22px;
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
            color: #166534;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .05);
        }

        @media(max-width:991px) {

            .detail-content {
                padding: 35px 25px;
            }

            .book-title {
                font-size: 2rem;
            }

            .book-price {
                font-size: 2.2rem;
            }

            .book-image {
                height: 420px;
            }

        }
    </style>

    <div class="container py-5">

        {{-- ALERT --}}
        @if (session('success'))
            <div class="alert custom-alert alert-dismissible fade show mb-4">

                <strong>Success!</strong>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif

        <div class="card book-detail-card">

            <div class="row g-0">

                {{-- IMAGE --}}
                <div class="col-lg-5">

                    <div class="book-image-wrapper d-flex align-items-center justify-content-center p-4">

                        {{-- BADGE --}}
                        <div class="book-badge">
                            📚 Best Collection
                        </div>

                        <img src="{{ $book->image }}" class="img-fluid book-image"
                            onerror="this.src='https://via.placeholder.com/400x600?text=No+Image'">

                    </div>

                </div>

                {{-- DETAIL --}}
                <div class="col-lg-7">

                    <div class="detail-content">

                        {{-- TITLE --}}
                        <h1 class="book-title mb-3">

                            {{ $book->title }}

                        </h1>

                        {{-- AUTHOR --}}
                        <div class="book-author">

                            ✍️ By {{ $book->author }}

                        </div>

                        {{-- RATING --}}
                        <div class="rating-stars">

                            @php

                                $rating10 = $book->ratings_avg_rating ?? 0;

                                $rating5 = round($rating10 / 2);

                            @endphp

                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $rating5)
                                    ⭐
                                @else
                                    ☆
                                @endif
                            @endfor

                            <span class="text-muted fs-6 ms-2">
                                ({{ number_format($rating10, 1) }}/10)
                            </span>

                        </div>

                        {{-- PRICE --}}
                        <div class="book-price">

                            Rp {{ number_format($book->price) }}

                        </div>

                        {{-- INFO --}}
                        <div class="row mb-4">

                            <div class="col-md-6 mb-3">

                                <div class="info-box">

                                    <span class="info-label">
                                        Publisher
                                    </span>

                                    <div class="info-value">

                                        {{ $book->publisher }}

                                    </div>

                                </div>

                            </div>

                            <div class="col-md-6 mb-3">

                                <div class="info-box">

                                    <span class="info-label">
                                        Year
                                    </span>

                                    <div class="info-value">

                                        {{ $book->year }}

                                    </div>

                                </div>

                            </div>

                            <div class="col-md-6 mb-3">

                                <div class="info-box">

                                    <span class="info-label">
                                        Stock
                                    </span>

                                    <div class="info-value">

                                        {{ $book->stock }} Books

                                    </div>

                                </div>

                            </div>

                            <div class="col-md-6 mb-3">

                                <div class="info-box">

                                    <span class="info-label">
                                        Book ID
                                    </span>

                                    <div class="info-value">

                                        #{{ $book->id }}

                                    </div>

                                </div>

                            </div>

                        </div>

                        {{-- BUTTON --}}
                        <div class="d-flex flex-wrap gap-3">

                            {{-- BUY --}}
                            <form action="{{ route('user.checkout', $book->id) }}" method="POST">

                                @csrf

                                <button class="btn btn-modern btn-buy">

                                    🛒 Buy Now

                                </button>

                            </form>

                            {{-- CART --}}
                            <form action="{{ route('user.cart.add', $book->id) }}" method="POST">

                                @csrf

                                <button class="btn btn-modern btn-cart">

                                    ➕ Add to Cart

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
