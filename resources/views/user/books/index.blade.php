@extends('layouts.user')

@section('content')
    <style>
        body {
            background: #f1f5f9;
        }

        .hero-section {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 28px;
            padding: 60px 50px;
            color: white;
            margin-bottom: 45px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .08);
            top: -90px;
            right: -90px;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .05);
            bottom: -90px;
            left: -90px;
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .hero-text {
            font-size: 16px;
            opacity: .9;
            max-width: 600px;
            line-height: 1.7;
        }

        .search-box {
            background: white;
            border-radius: 18px;
            padding: 14px 22px;
            display: flex;
            align-items: center;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .12);
        }

        .search-box input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 15px;
            background: transparent;
        }

        .search-box i {
            color: #64748b;
            font-size: 18px;
        }

        .section-title {
            font-weight: 800;
            font-size: 2rem;
            color: #0f172a;
        }

        .book-card {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            background: white;
            transition: .35s ease;
            position: relative;
        }

        .book-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, .15);
        }

        .book-image {
            height: 300px;
            object-fit: cover;
            width: 100%;
            transition: .4s;
        }

        .book-card:hover .book-image {
            transform: scale(1.06);
        }

        .empty-image {
            height: 300px;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 14px;
        }

        .book-badge {
            position: absolute;
            top: 16px;
            left: 16px;
            z-index: 2;
            color: white;
            padding: 7px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .badge-best {
            background: #4f46e5;
        }

        .badge-popular {
            background: #16a34a;
        }

        .badge-new {
            background: #0f172a;
        }

        .book-title {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;

            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;

            overflow: hidden;

            min-height: 60px;
        }

        .book-author {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .book-price {
            color: #4f46e5;
            font-size: 28px;
            font-weight: 800;
        }

        .rating-stars {
            color: #f59e0b;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .btn-detail {
            border: none;
            border-radius: 14px;
            padding: 12px;
            font-weight: 700;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            transition: .3s;
            box-shadow: 0 10px 25px rgba(124, 58, 237, .25);
        }

        .btn-detail:hover {
            transform: translateY(-2px);
            opacity: .95;
        }

        .pagination {
            justify-content: center;
        }

        .alert-custom {
            background: white;
            border: none;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .05);
        }

        @media(max-width:768px) {

            .hero-section {
                padding: 40px 25px;
                text-align: center;
            }

            .hero-title {
                font-size: 2.2rem;
            }

            .hero-text {
                margin: auto;
            }

            .book-image {
                height: 250px;
            }

        }
    </style>

    {{-- HERO --}}
    <div class="hero-section">

        <div class="row align-items-center">

            <div class="col-lg-7">

                <h1 class="hero-title mb-3">
                    Discover Your Favorite Books 📚
                </h1>

                <p class="hero-text mb-4">
                    Find the best books, novels, educational references,
                    and inspiring stories with a modern and comfortable shopping experience.
                </p>

                <form action="{{ route('user.books.index') }}" method="GET">

                    <div class="search-box">

                        <i class="fas fa-search me-3"></i>

                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search books, authors...">

                    </div>

                </form>

            </div>

            <div class="col-lg-5 d-none d-lg-block text-center">

                <img src="https://cdn-icons-png.flaticon.com/512/2232/2232688.png" class="img-fluid"
                    style="max-height:280px;">

            </div>

        </div>

    </div>

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="section-title mb-1">
                Popular Books
            </h2>

            <p class="text-muted mb-0">
                Explore the latest and best-selling books
            </p>

        </div>

    </div>

    {{-- BOOK LIST --}}
    <div class="row">

        @forelse($books as $book)
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">

                <div class="card book-card h-100">

                    {{-- BADGE --}}
                    @php

                        $badge = 'new';

                        if ($book->ratings_count >= 10) {
                            $badge = 'best';
                        } elseif ($book->ratings_count >= 5) {
                            $badge = 'popular';
                        }

                    @endphp

                    @if ($badge == 'best')
                        <div class="book-badge badge-best">
                            🔥 Best Seller
                        </div>
                    @elseif($badge == 'popular')
                        <div class="book-badge badge-popular">
                            ⭐ Popular
                        </div>
                    @else
                        <div class="book-badge badge-new">
                            🆕 New
                        </div>
                    @endif

                    {{-- IMAGE --}}
                    @if ($book->image)
                        <img src="{{ $book->image }}" class="book-image"
                            onerror="this.src='https://via.placeholder.com/300x400?text=No+Image'">
                    @else
                        <div class="empty-image">
                            No Image Available
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">

                        <h5 class="book-title">
                            {{ $book->title }}
                        </h5>

                        <div class="book-author">
                            By {{ $book->author }}
                        </div>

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

                        </div>

                        <div class="mt-auto">

                            <div class="book-price mb-3">
                                Rp {{ number_format($book->price) }}
                            </div>

                            <a href="{{ route('user.books.show', $book->id) }}" class="btn btn-primary btn-detail w-100">

                                <i class="fas fa-book-open me-2"></i>

                                View Details

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-custom">

                    <h4 class="fw-bold mb-2">
                        No Books Found
                    </h4>

                    <p class="text-muted mb-0">
                        Try searching with another keyword.
                    </p>

                </div>

            </div>
        @endforelse

    </div>

    {{-- PAGINATION --}}
    <div class="mt-5">

        {{ $books->links() }}

    </div>
@endsection
