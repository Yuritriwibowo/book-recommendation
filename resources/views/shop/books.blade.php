@extends('layouts.shop')

@section('title','All Books')

@section('content')

<section class="index-header">

    <div class="container">

        <div class="text-center">

            <span class="index-badge">

                📚 Book Collection

            </span>

            <h1 class="index-title mt-3">

                Explore Our Books

            </h1>

            <p class="index-description">

                Discover books from various categories and find your next favorite read.

            </p>

        </div>

        <div class="search-box mt-5">

            <form method="GET"
      action="{{ route('books.index') }}">

    <div class="row g-3">

        <div class="col-lg-7">

            <div class="input-group">

                <span class="input-group-text">

                    <i class="fas fa-search"></i>

                </span>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="form-control"
                    placeholder="Search title or author">

            </div>

        </div>

        <div class="col-lg-3">

            <select
                name="sort"
                class="form-select">

                <option value="latest"
                    {{ request('sort')=='latest' ? 'selected':'' }}>
                    Latest
                </option>

                <option value="title"
                    {{ request('sort')=='title' ? 'selected':'' }}>
                    Title A-Z
                </option>

                <option value="price_low"
                    {{ request('sort')=='price_low' ? 'selected':'' }}>
                    Lowest Price
                </option>

                <option value="price_high"
                    {{ request('sort')=='price_high' ? 'selected':'' }}>
                    Highest Price
                </option>

            </select>

        </div>

        <div class="col-lg-2">

            <button
                class="btn btn-primary w-100">

                Search

            </button>

        </div>

    </div>

</form>

        </div>

    </div>

</section>

<section class="py-5">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">

    <h5 class="fw-bold">

        Showing {{ $books->total() }} Books

    </h5>

</div>

        <div class="row g-4">

            @forelse($books as $book)

            <div class="col-lg-3 col-md-6">

                <div class="book-card">

                    @if($book->image)

                        <img src="{{ $book->image }}"
                             class="book-image"
                             onerror="this.src='https://via.placeholder.com/300x420?text=No+Image'">

                    @else

                        <img src="https://via.placeholder.com/300x420?text=No+Image"
                             class="book-image">

                    @endif

                    <div class="book-body">

                        <h5>

                            {{ $book->title }}

                        </h5>

                        <p class="author">

                            {{ $book->author }}

                        </p>

                        <div class="price">

                            Rp {{ number_format($book->price,0,',','.') }}

                        </div>

                        <a href="{{ route('books.show',$book->id) }}"
                           class="btn btn-primary w-100 rounded-pill">

                            View Detail

                        </a>

                    </div>

                </div>

            </div>

            @empty

            <div class="col-12">

                <div class="alert alert-info">

                    No books found.

                </div>

            </div>

            @endforelse

        </div>

        <div class="mt-5">

            {{ $books->withQueryString()->links() }}

        </div>

    </div>

</section>

@endsection

@push('styles')

<style>

.catalog-header{

    background:white;

    padding:80px 0 50px;

}

.catalog-badge{

    display:inline-block;

    background:#dbeafe;

    color:#2563eb;

    padding:10px 20px;

    border-radius:30px;

    font-weight:600;

}

.catalog-title{

    font-size:50px;

    font-weight:800;

}

.catalog-description{

    color:#64748b;

    max-width:650px;

    margin:auto;

}

.search-box{

    max-width:700px;

    margin:auto;

}

.search-box .form-control{

    height:60px;

}

.search-box .input-group-text{

    background:white;

}

.book-card{

    background:white;

    border-radius:20px;

    overflow:hidden;

    box-shadow:0 10px 25px rgba(0,0,0,.08);

    transition:.3s;

    height:100%;

}

.book-card:hover{

    transform:translateY(-8px);

}

.book-image{

    width:100%;

    height:350px;

    object-fit:cover;

}

.book-body{

    padding:20px;

}

.book-body h5{

    font-weight:700;

    min-height:60px;

}

.author{

    color:#6b7280;

}

.price{

    color:#2563eb;

    font-size:22px;

    font-weight:700;

    margin:20px 0;

}

.form-select{

    height:60px;

    border-radius:12px;

}

.form-control{

    border-radius:12px;

}

.input-group-text{

    border-radius:12px 0 0 12px;

}

</style>

@endpush