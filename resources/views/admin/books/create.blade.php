@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Add New Book</h2>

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

        <form action="{{ route('admin.books.store') }}"
            method="POST">

            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        ISBN
                    </label>

                    <input type="text"
                        name="isbn"
                        class="form-control"
                        required>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Title
                    </label>

                    <input type="text"
                        name="title"
                        class="form-control"
                        required>

                </div>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Author
                    </label>

                    <input type="text"
                        name="author"
                        class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Publisher
                    </label>

                    <input type="text"
                        name="publisher"
                        class="form-control">

                </div>

            </div>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Year
                    </label>

                    <input type="number"
                        name="year"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Price
                    </label>

                    <input type="number"
                        name="price"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Stock
                    </label>

                    <input type="number"
                        name="stock"
                        class="form-control">

                </div>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Image URL
                </label>

                <input type="text"
                    name="image"
                    class="form-control">

            </div>

            <button type="submit"
                class="btn btn-primary">

                Save Book

            </button>

        </form>

    </div>

</div>

@endsection