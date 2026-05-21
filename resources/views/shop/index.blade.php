@extends('layouts.shop')

@section('content')

<div class="row mb-4">
    <div class="col-md-8">
        <div class="hero-card p-5 mb-4">
            <h1>Welcome to the Book Store</h1>
            <p class="lead">Browse books and view details. To buy a book, please login or register first.</p>
        </div>
    </div>
    <div class="col-md-4 d-flex align-items-center justify-content-center">
        <div class="login-box text-center">
            <a href="{{ route('user.login') }}" class="btn btn-primary mb-2">Login</a>
            <a href="{{ route('user.register') }}" class="btn btn-outline-secondary">Register</a>
        </div>
    </div>
</div>

<h2 class="mb-4">Latest Books</h2>

<div class="row">
    @foreach($books as $book)
        <div class="col-md-3 mb-4">
            <div class="card book-card h-100">
                @if($book->image)
                    <img src="{{ $book->image }}" class="card-img-top" style="height:250px;object-fit:cover;">
                @endif
                <div class="card-body d-flex flex-column">
                    <h6>{{ $book->title }}</h6>
                    <p class="text-muted">{{ $book->author }}</p>
                    <h5 class="mb-3">Rp {{ number_format($book->price) }}</h5>
                    <a href="{{ route('books.show', $book->id) }}" class="btn btn-primary btn-sm mt-auto">Detail Book</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-4">
    {{ $books->links() }}
</div>

@endsection
