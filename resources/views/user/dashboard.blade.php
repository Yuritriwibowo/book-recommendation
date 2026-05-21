@extends('layouts.user')

@section('content')

<style>

    .dashboard-title{
        font-weight:700;
        color:#0f172a;
    }

    .stats-card{
        border:none;
        border-radius:20px;
        overflow:hidden;
        position:relative;
        background:linear-gradient(135deg,#2563eb,#1d4ed8);
    }

    .stats-card::before{
        content:'';
        position:absolute;
        width:120px;
        height:120px;
        background:rgba(255,255,255,0.1);
        border-radius:50%;
        top:-30px;
        right:-30px;
    }

    .stats-card h5{
        font-size:18px;
        opacity:0.9;
    }

    .stats-card h2{
        font-size:42px;
        font-weight:700;
    }

    .section-title{
        font-weight:700;
        color:#0f172a;
    }

    .book-card{
        border:none;
        border-radius:20px;
        overflow:hidden;
        transition:0.3s;
        background:white;
    }

    .book-card:hover{
        transform:translateY(-8px);
        box-shadow:0 15px 35px rgba(0,0,0,0.12);
    }

    .book-image{
        height:280px;
        object-fit:cover;
    }

    .book-title{
        font-size:16px;
        font-weight:700;
        color:#0f172a;
        min-height:50px;
    }

    .book-author{
        color:#64748b;
        font-size:14px;
    }

    .btn-detail{
        background:#2563eb;
        border:none;
        border-radius:12px;
        padding:10px;
        font-weight:600;
    }

    .btn-detail:hover{
        background:#1d4ed8;
    }

    .welcome-box{
        background:white;
        border-radius:20px;
        padding:25px;
        margin-bottom:30px;
        box-shadow:0 5px 15px rgba(0,0,0,0.05);
    }

</style>

<div class="welcome-box d-flex justify-content-between align-items-center flex-wrap">

    <div>

        <h2 class="dashboard-title mb-2">
            Welcome Back 👋
        </h2>

        <p class="text-muted mb-0">
            Explore your favorite books and manage your reading activity.
        </p>

    </div>

</div>

<div class="row mb-5">

    <div class="col-md-4">

        <div class="card stats-card text-white p-4 shadow">

            <h5>Total Transactions</h5>

            <h2>{{ $transactions }}</h2>

        </div>

    </div>

</div>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h3 class="section-title mb-0">
        Latest Books
    </h3>

    <a href="{{ route('user.books.index') }}"
       class="btn btn-outline-primary rounded-pill px-4">

        View All

    </a>

</div>

<div class="row">

    @foreach($books as $book)

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">

        <div class="card book-card h-100 shadow-sm">

            @if($book->image)

            <img src="{{ $book->image }}"
                 class="card-img-top book-image">

            @else

            <img src="https://via.placeholder.com/300x400?text=No+Image"
                 class="card-img-top book-image">

            @endif

            <div class="card-body d-flex flex-column">

                <h6 class="book-title">

                    {{ $book->title }}

                </h6>

                <p class="book-author mb-3">

                    {{ $book->author }}

                </p>

                <div class="mt-auto">

                    <a href="{{ route('user.books.show', $book->id) }}"
                       class="btn btn-detail btn-primary w-100">

                        View Detail

                    </a>

                </div>

            </div>

        </div>

    </div>

    @endforeach

</div>

@endsection