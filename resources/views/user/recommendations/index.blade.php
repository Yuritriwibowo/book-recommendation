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
        <div class="mb-4">

            <h2 class="fw-bold">
                Recommended Books
            </h2>

            <p class="text-muted">
                Personalized recommendation using
                Collaborative Filtering + KNN
            </p>

        </div>

        {{-- RECOMMENDATION --}}
        <div class="row">

            @forelse($books as $book)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">

                    <div class="card h-100 recommendation-card border-0 shadow-sm">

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

                        <div class="card-body d-flex flex-column">

                            <h6 class="fw-bold" style="min-height:50px;">

                                {{ $book['title'] }}

                            </h6>

                            <small class="text-muted mb-2">

                                {{ $book['author'] }}

                            </small>

                            <div class="mb-3">

                                <span class="badge bg-warning text-dark">

                                    Recommendation Score :
                                    {{ $book['score'] }}

                                </span>

                            </div>

                            <div class="mt-auto">

                                <span class="badge bg-success fs-6">

                                    Rp
                                    {{ number_format($book['price'], 0, ',', '.') }}

                                </span>

                            </div>

                        </div>

                        <div class="card-footer border-0 bg-white">

                            <a href="{{ route('user.books.show', $book['id']) }}" class="btn btn-primary w-100">

                                View Detail

                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="alert alert-info">

                        No recommendation available.

                    </div>

                </div>
            @endforelse

        </div>

        {{-- ===================================================== --}}
        {{-- DETAIL PERHITUNGAN --}}
        {{-- ===================================================== --}}

        <hr class="my-5">

        <h3 class="fw-bold mb-4">

            Recommendation Calculation

        </h3>

        {{-- ====================================== --}}
        {{-- K NEIGHBOR --}}
        {{-- ====================================== --}}

        <div class="card mb-4 shadow-sm">

            <div class="card-header bg-primary text-white">

                K Nearest Neighbor

            </div>

            <div class="card-body table-responsive">

                <table class="table-bordered table">

                    <thead>

                        <tr>

                            <th>Neighbor User</th>

                            <th>Similarity</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($neighbors as $row)
                            <tr>

                                <td>

                                    {{ $row['user_id'] }}

                                </td>

                                <td>

                                    {{ number_format($row['similarity'], 6) }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="2">

                                    No Neighbor Found

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- ====================================== --}}
        {{-- CONTRIBUTION --}}
        {{-- ====================================== --}}

        <div class="card mb-4 shadow-sm">

            <div class="card-header bg-success text-white">

                Neighbor Contribution

            </div>

            <div class="card-body table-responsive">

                <table class="table-bordered table">

                    <thead>

                        <tr>

                            <th>Neighbor</th>

                            <th>Book ID</th>

                            <th>Similarity</th>

                            <th>Rating</th>

                            <th>Mean</th>

                            <th>Normalized</th>

                            <th>Contribution</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($contributions as $row)
                            <tr>

                                <td>{{ $row['neighbor'] }}</td>

                                <td>{{ $row['book_id'] }}</td>

                                <td>{{ $row['similarity'] }}</td>

                                <td>{{ $row['rating'] }}</td>

                                <td>{{ $row['mean'] }}</td>

                                <td>{{ $row['normalized'] }}</td>

                                <td>{{ $row['contribution'] }}</td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7">

                                    No Contribution Data

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- ====================================== --}}
        {{-- PREDICTION --}}
        {{-- ====================================== --}}

        <div class="card mb-4 shadow-sm">

            <div class="card-header bg-warning">

                Prediction Formula

            </div>

            <div class="card-body table-responsive">

                <table class="table-bordered table">

                    <thead>

                        <tr>

                            <th>Book ID</th>

                            <th>Score Sum</th>

                            <th>Similarity Sum</th>

                            <th>Weighted Average</th>

                            <th>Predicted Rating</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($predictions as $row)
                            <tr>

                                <td>{{ $row['book_id'] }}</td>

                                <td>{{ $row['score_sum'] }}</td>

                                <td>{{ $row['similarity_sum'] }}</td>

                                <td>{{ $row['weighted_average'] }}</td>

                                <td>

                                    <span class="badge bg-success">

                                        {{ $row['predicted_rating'] }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5">

                                    No Prediction Data

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <style>
        .recommendation-card {
            transition: .3s;
        }

        .recommendation-card:hover {
            transform: translateY(-5px);
        }

        .card {
            border-radius: 15px;
        }

        .table th {
            white-space: nowrap;
        }
    </style>
@endsection
