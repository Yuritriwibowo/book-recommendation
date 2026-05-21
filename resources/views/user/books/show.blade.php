@extends('layouts.user')

@section('content')
    <div class="container py-4">

        <!-- SUCCESS ALERT -->

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4 shadow-sm">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>
        @endif

        <div class="card rounded-4 overflow-hidden border-0 shadow-lg">

            <div class="row g-0">

                <!-- BOOK IMAGE -->

                <div class="col-md-4 bg-light d-flex align-items-center justify-content-center p-4">

                    <img src="{{ $book->image }}" class="img-fluid rounded-4 w-100 shadow"
                        style="
                        height: 600px;
                        object-fit: contain;
                        background: #f8f9fa;
                        padding: 20px;
                    ">

                </div>

                <!-- BOOK DETAIL -->

                <div class="col-md-8">

                    <div class="card-body p-5">

                        <!-- TITLE -->

                        <h1 class="fw-bold mb-2">
                            {{ $book->title }}
                        </h1>

                        <h5 class="text-muted mb-4">
                            ✍️ {{ $book->author }}
                        </h5>

                        <!-- PRICE -->

                        <div class="mb-4">

                            <span class="badge bg-primary fs-5 rounded-pill px-4 py-3 shadow-sm">

                                Rp {{ number_format($book->price) }}

                            </span>

                        </div>

                        <!-- BOOK INFO -->

                        <div class="row mb-4">

                            <div class="col-md-6 mb-3">

                                <div class="bg-light rounded-4 h-100 p-3">

                                    <small class="text-muted d-block">
                                        Publisher
                                    </small>

                                    <strong>
                                        {{ $book->publisher }}
                                    </strong>

                                </div>

                            </div>

                            <div class="col-md-6 mb-3">

                                <div class="bg-light rounded-4 h-100 p-3">

                                    <small class="text-muted d-block">
                                        Year
                                    </small>

                                    <strong>
                                        {{ $book->year }}
                                    </strong>

                                </div>

                            </div>

                            <div class="col-md-6 mb-3">

                                <div class="bg-light rounded-4 h-100 p-3">

                                    <small class="text-muted d-block">
                                        Stock
                                    </small>

                                    <strong>
                                        {{ $book->stock }}
                                    </strong>

                                </div>

                            </div>

                            <div class="col-md-6 mb-3">

                                <div class="bg-light rounded-4 h-100 p-3">

                                    <small class="text-muted d-block">
                                        Book ID
                                    </small>

                                    <strong>
                                        #{{ $book->id }}
                                    </strong>

                                </div>

                            </div>

                        </div>

                        <!-- ACTION BUTTONS -->

                        <div class="d-flex flex-wrap gap-3">

                            <!-- BUY NOW -->

                            <form action="{{ route('user.checkout', $book->id) }}" method="POST">

                                @csrf

                                <button class="btn btn-success btn-lg rounded-pill px-5 shadow-sm">

                                    🛒 Buy Book

                                </button>

                            </form>

                            <!-- ADD TO CART -->

                            <form action="{{ route('user.cart.add', $book->id) }}" method="POST">

                                @csrf

                                <button class="btn btn-warning btn-lg rounded-pill px-5 text-white shadow-sm">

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
