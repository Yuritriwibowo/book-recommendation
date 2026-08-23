@extends('layouts.shop')

@section('title', $book->title)

@section('content')

<div class="container py-5">

    <a href="{{ route('books.index') }}"
       class="btn btn-outline-secondary rounded-pill mb-4">

        <i class="fas fa-arrow-left me-2"></i>

        Back to Books

    </a>

    <div class="card shadow-lg border-0 rounded-4">

        <div class="row g-0">

            <!-- Cover -->

            <div class="col-lg-4">

                @if($book->image)

                    <img src="{{ $book->image }}"
                         class="book-detail-image"
                         alt="{{ $book->title }}"
                         onerror="this.src='https://via.placeholder.com/400x600?text=No+Image'">

                @else

                    <img src="https://via.placeholder.com/400x600?text=No+Image"
                         class="book-detail-image">

                @endif

            </div>

            <!-- Detail -->

            <div class="col-lg-8">

                <div class="p-5">

                    <h2 class="fw-bold">

                        {{ $book->title }}

                    </h2>

                    <h5 class="text-muted mb-4">

                        {{ $book->author }}

                    </h5>

                    <div class="mb-4">

    @for($i=1;$i<=5;$i++)

        @if($i <= round($averageRating))

            <i class="fas fa-star text-warning"></i>

        @else

            <i class="far fa-star text-warning"></i>

        @endif

    @endfor

    <span class="ms-2">

        {{ number_format($averageRating,1) }}

        ({{ $totalRatings }} Ratings)

    </span>

</div>

                    <table class="table table-borderless">

                        <tr>

                            <th width="170">ISBN</th>

                            <td>{{ $book->isbn }}</td>

                        </tr>

                        <tr>

                            <th>Publisher</th>

                            <td>{{ $book->publisher }}</td>

                        </tr>

                        <tr>

                            <th>Year</th>

                            <td>{{ $book->year }}</td>

                        </tr>

                        <tr>

                            <th>Stock</th>

                            <td>

                                @if($book->stock > 0)

                                    <span class="badge bg-success">

                                        {{ $book->stock }} Books

                                    </span>

                                @else

                                    <span class="badge bg-danger">

                                        Out of Stock

                                    </span>

                                @endif

                            </td>

                        </tr>

                        <tr>

                            <th>Price</th>

                            <td>

                                <span class="price-tag">

                                    Rp {{ number_format($book->price,0,',','.') }}

                                </span>

                            </td>

                        </tr>

                    </table>

                    <hr>

                    <h5>Description</h5>

                    <p class="text-muted">

                        This book is available in our collection.

                        Login to purchase and receive personalized recommendations.

                    </p>

                    <a href="{{ route('user.login') }}"
                       class="btn btn-primary btn-lg rounded-pill mt-3">

                        <i class="fas fa-right-to-bracket me-2"></i>

                        Login to Purchase

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<hr class="my-5">

<h3 class="fw-bold mb-4">

    Related Books

</h3>

<div class="row">

    @foreach($relatedBooks as $related)

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card border-0 shadow-sm h-100">

            @if($related->image)

                <img src="{{ $related->image }}"
                     class="card-img-top"
                     style="height:280px;object-fit:cover;">

            @else

                <img src="https://via.placeholder.com/300x420?text=No+Image"
                     class="card-img-top">

            @endif

            <div class="card-body">

                <h6 class="fw-bold">

                    {{ Str::limit($related->title,40) }}

                </h6>

                <p class="text-muted">

                    {{ $related->author }}

                </p>

                <div class="fw-bold text-primary mb-3">

                    Rp {{ number_format($related->price,0,',','.') }}

                </div>

                <a href="{{ route('books.show',$related->id) }}"
                   class="btn btn-outline-primary w-100">

                    View Detail

                </a>

            </div>

        </div>

    </div>

    @endforeach

</div>

@endsection

@push('styles')

<style>

.book-detail-image{

    width:100%;

    height:100%;

    min-height:650px;

    object-fit:cover;

    border-radius:20px 0 0 20px;

}

.price-tag{

    color:#2563eb;

    font-size:28px;

    font-weight:700;

}

.table th{

    color:#374151;

    width:170px;

}

.table td{

    color:#6b7280;

}

@media(max-width:992px){

.book-detail-image{

    border-radius:20px 20px 0 0;

    min-height:420px;

}

}

</style>

@endpush