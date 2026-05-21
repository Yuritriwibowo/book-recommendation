@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Edit Book</h2>

    <a href="{{ route('admin.books.index') }}"
        class="btn btn-secondary">

        Back

    </a>

</div>

@if ($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach ($errors->all() as $error)

        <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<div class="card shadow-sm">

    <div class="card-body">

        <form action="{{ route('admin.books.update', $book->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        ISBN
                    </label>

                    <input type="text"
                        name="isbn"
                        class="form-control"
                        value="{{ old('isbn', $book->isbn) }}">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Title
                    </label>

                    <input type="text"
                        name="title"
                        class="form-control"
                        value="{{ old('title', $book->title) }}">

                </div>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Author
                    </label>

                    <input type="text"
                        name="author"
                        class="form-control"
                        value="{{ old('author', $book->author) }}">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Publisher
                    </label>

                    <input type="text"
                        name="publisher"
                        class="form-control"
                        value="{{ old('publisher', $book->publisher) }}">

                </div>

            </div>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Year
                    </label>

                    <input type="number"
                        name="year"
                        class="form-control"
                        value="{{ old('year', $book->year) }}">

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Price
                    </label>

                    <input type="number"
                        name="price"
                        class="form-control"
                        value="{{ old('price', $book->price) }}">

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Stock
                    </label>

                    <input type="number"
                        name="stock"
                        class="form-control"
                        value="{{ old('stock', $book->stock) }}">

                </div>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Image URL
                </label>

                <input type="text"
                    name="image"
                    class="form-control"
                    value="{{ old('image', $book->image) }}">

            </div>

            @if($book->image)

            <div class="mb-3">

                <img src="{{ $book->image }}"
                    width="120"
                    class="img-thumbnail">

            </div>

            @endif

            <button type="submit"
                class="btn btn-primary">

                Update Book

            </button>

        </form>

    </div>

</div>

@endsection