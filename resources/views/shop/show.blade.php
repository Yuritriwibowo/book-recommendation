@extends('layouts.shop')

@section('content')

<div class="row">
    <div class="col-md-4">
        <img src="{{ $book->image }}" class="img-fluid rounded shadow">
    </div>
    <div class="col-md-8">
        <h2>{{ $book->title }}</h2>
        <p class="text-muted">{{ $book->author }}</p>
        <table class="table">
            <tr><th>Publisher</th><td>{{ $book->publisher }}</td></tr>
            <tr><th>Year</th><td>{{ $book->year }}</td></tr>
            <tr><th>Stock</th><td>{{ $book->stock }}</td></tr>
            <tr><th>Price</th><td>Rp {{ number_format($book->price) }}</td></tr>
        </table>

        @auth
            <form action="{{ route('user.checkout', $book->id) }}" method="POST">
                @csrf
                <button class="btn btn-success">Buy Book</button>
            </form>
        @else
            <div class="alert alert-info">
                Please <a href="{{ route('user.login') }}">login</a> or <a href="{{ route('user.register') }}">register</a> to buy this book.
            </div>
        @endauth

        <a href="{{ route('books.index') }}" class="btn btn-secondary mt-3">Back to Books</a>
    </div>
</div>

@endsection
