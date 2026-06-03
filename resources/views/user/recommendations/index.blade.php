@extends('layouts.user')

@section('content')
    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">

            <h5 class="fw-bold">

                🎉 Thank You!

            </h5>

            <p class="mb-0">

                Your rating has been saved successfully.
                Here are your personalized book recommendations.

            </p>

        </div>
    @endif
    <div class="container py-4">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold mb-1">
                    Recommended Books
                </h2>

                <p class="text-muted mb-0">
                    Personalized recommendation using
                    Collaborative Filtering + KNN
                </p>

            </div>

        </div>

        {{-- RECOMMENDATION --}}
        <div class="row">

            @forelse($books as $book)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">

                    <div class="card h-100 recommendation-card border-0 shadow-sm">

                        {{-- IMAGE --}}
                        <div class="position-relative">

                            <img src="{{ $book['image'] }}" class="card-img-top"
                                style="
                            height:320px;
                            object-fit:cover;
                        ">

                            <span class="badge bg-primary position-absolute end-0 top-0 m-2">

                                Recommended

                            </span>

                        </div>

                        {{-- BODY --}}
                        <div class="card-body d-flex flex-column">

                            <h6 class="fw-bold mb-2"
                                style="
                            min-height:48px;
                        ">

                                {{ $book['title'] }}

                            </h6>

                            <small class="text-muted mb-2">

                                {{ $book['author'] }}

                            </small>

                            {{-- SCORE --}}
                            <div class="mb-3">

                                <span class="badge bg-warning text-dark">

                                    Recommendation Score :
                                    {{ $book['score'] }}

                                </span>

                            </div>

                            {{-- PRICE --}}
                            <div class="mt-auto">

                                <span class="badge bg-success fs-6">

                                    Rp
                                    {{ number_format($book['price'], 0, ',', '.') }}

                                </span>

                            </div>

                        </div>

                        {{-- FOOTER --}}
                        <div class="card-footer border-0 bg-white">

                            <a href="{{ route('user.books.show', $book['id']) }}" class="btn btn-primary w-100">

                                View Detail

                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="alert alert-info shadow-sm">

                        <h5 class="fw-bold mb-2">

                            No Recommendations Yet

                        </h5>

                        <p class="mb-0">

                            Please rate more books to get
                            personalized recommendations.

                        </p>

                    </div>

                </div>
            @endforelse

        </div>

    </div>

    <style>
        .recommendation-card {
            transition: 0.3s;
        }

        .recommendation-card:hover {
            transform: translateY(-5px);
        }

        .card {
            border-radius: 15px;
        }
    </style>
@endsection
