@extends('layouts.user')

@section('content')

<div class="container py-5">


    {{-- ==========================================
        TOP RECOMMENDED BOOKS
    =========================================== --}}

<section class="mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="section-title mt-2">

                Top 10 Recommended Books

            </h2>

            <p class="section-subtitle">

                Personalized recommendations generated using
                User-Based Collaborative Filtering and
                K-Nearest Neighbor.

            </p>

        </div>

        <div>

            <span class="recommendation-count">

                {{ count($books) }} Books

            </span>

        </div>

    </div>

    <div class="row g-4">

        @forelse($books as $book)

            <div class="col-lg-3 col-md-4 col-sm-6">

    <div class="recommend-card h-100">

        {{-- Ranking --}}
        <div class="recommend-rank">

            #{{ $loop->iteration }}

        </div>

        {{-- Cover --}}
        <a href="{{ route('user.books.show', $book['id']) }}">

            <img src="{{ $book['image'] }}"
                 class="recommend-image"
                 alt="{{ $book['title'] }}">

        </a>

        {{-- Body --}}
        <div class="recommend-body">

            <span class="recommend-badge">

                Recommended

            </span>

            <h5 class="recommend-title">

                {{ Str::limit($book['title'],40) }}

            </h5>

            <p class="recommend-author">

                {{ $book['author'] }}

            </p>

            

            <div class="recommend-price">

                Rp {{ number_format($book['price'],0,',','.') }}

            </div>

            <a href="{{ route('user.books.show',$book['id']) }}"
               class="btn-view">

                View Detail

            </a>

        </div>

    </div>

</div>

        @empty

            <div class="col-12">

                <div class="alert alert-info border-0 rounded-4 shadow-sm">

                    <h5 class="fw-bold mb-2">

                        No Recommendation Available

                    </h5>

                    <p class="mb-0">

                        The system could not generate personalized
                        recommendations based on the current ratings.

                    </p>

                </div>

            </div>

        @endforelse

    </div>

</section>

{{-- ==========================================
        RECOMMENDATION CALCULATION
=========================================== --}}

<section class="mb-5">

    <div class="calculation-card">

        <div class="d-flex align-items-center mb-4">

            <div class="ms-3">

                <h2 class="section-title mb-1">

                    Recommendation Calculation

                </h2>

                <p class="section-subtitle mb-0">

                    Detailed recommendation process using
                    User-Based Collaborative Filtering + KNN.

                </p>

            </div>

        </div>

        <div class="accordion" id="recommendationAccordion">

            {{-- STEP 1 --}}
            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button
                        class="accordion-button"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#neighborCollapse">

                        Step 1 - K Nearest Neighbor

                    </button>

                </h2>

                <div
                    id="neighborCollapse"
                    class="accordion-collapse collapse show"
                    data-bs-parent="#recommendationAccordion">

                    <div class="accordion-body">

                        <div class="table-responsive">

    <table class="table table-hover align-middle">

        <thead class="table-primary">

            <tr>

                <th>User ID</th>

                <th>Similarity</th>

                <th>Common Books</th>

                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            @forelse($neighbors as $neighbor)

                <tr>

                    <td>

                        {{ $neighbor['user_id'] }}

                    </td>

                    <td>

                        {{ number_format($neighbor['similarity'],6) }}

                    </td>

                    <td>

                        {{ $neighbor['common_books'] }}

                    </td>

                    <td>

                        @if($neighbor['passed'])

                            <span class="badge bg-success">

                                Accepted

                            </span>

                        @else

                            <span class="badge bg-danger">

                                Rejected

                            </span>

                        @endif

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="4" class="text-center">

                        No neighbor found.

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>

                    </div>

                </div>

            </div>

            {{-- STEP 2 --}}
            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button
                        class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#contributionCollapse">

                        Step 2 - Neighbor Contribution

                    </button>

                </h2>

                <div
                    id="contributionCollapse"
                    class="accordion-collapse collapse"
                    data-bs-parent="#recommendationAccordion">

                    <div class="accordion-body">

                        <div class="table-responsive">

<table class="table table-striped align-middle">

<thead class="table-primary">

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

<td>{{ number_format($row['similarity'],6) }}</td>

<td>{{ $row['rating'] }}</td>

<td>{{ number_format($row['mean'],2) }}</td>

<td>{{ number_format($row['normalized'],2) }}</td>

<td>

<strong>

{{ number_format($row['contribution'],4) }}

</strong>

</td>

</tr>

@empty

<tr>

<td colspan="7" class="text-center">

No contribution data.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

                    </div>

                </div>

            </div>

            {{-- STEP 3 --}}
            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button
                        class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#predictionCollapse">

                        Step 3 - Rating Prediction

                    </button>

                </h2>

                <div
                    id="predictionCollapse"
                    class="accordion-collapse collapse"
                    data-bs-parent="#recommendationAccordion">

                    <div class="accordion-body">

                        <div class="table-responsive">

<table class="table table-bordered align-middle">

<thead class="table-primary">

<tr>

<th>Book ID</th>

<th>Score Sum</th>

<th>Similarity Sum</th>

<th>Weighted Average</th>

<th>Predicted Rating</th>

</tr>

</thead>

<tbody>

@forelse($predictions as $prediction)

<tr>

<td>

{{ $prediction['book_id'] }}

</td>

<td>

{{ number_format($prediction['score_sum'],4) }}

</td>

<td>

{{ number_format($prediction['similarity_sum'],4) }}

</td>

<td>

{{ number_format($prediction['weighted_average'],4) }}

</td>

<td>

<span class="badge bg-primary fs-6">

{{ number_format($prediction['predicted_rating'],2) }}

</span>

</td>

</tr>

@empty

<tr>

<td colspan="5" class="text-center">

No prediction generated.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



</div>

@endsection


@push('styles')

<style>

.table{

    margin-bottom:0;

}

.table thead th{

    background:#2563EB !important;

    color:white;

    border:none;

    text-align:center;

    vertical-align:middle;

}

.table tbody td{

    vertical-align:middle;

}

.table-hover tbody tr:hover{

    background:#F8FAFC;

}

.table-responsive{

    border-radius:16px;

    overflow:hidden;

}

/*==================================
    CALCULATION
==================================*/

.calculation-card{

    background:#fff;

    border-radius:24px;

    padding:35px;

    box-shadow:0 10px 30px rgba(15,23,42,.06);

    border:1px solid #E2E8F0;

}

.calc-icon{

    width:60px;

    height:60px;

    border-radius:18px;

    background:#2563EB;

    color:white;

    display:flex;

    justify-content:center;

    align-items:center;

    font-size:28px;

}

.accordion-item{

    border:none;

    margin-bottom:18px;

    border-radius:18px !important;

    overflow:hidden;

    box-shadow:0 8px 20px rgba(15,23,42,.05);

}

.accordion-button{

    background:#F8FAFC;

    font-weight:700;

    color:#1E293B;

    padding:20px;

}

.accordion-button:not(.collapsed){

    background:#2563EB;

    color:white;

}

.accordion-button:focus{

    box-shadow:none;

}

.accordion-body{

    background:white;

    padding:25px;

}

/*==========================================
        RECOMMENDATION CARD
==========================================*/

.recommend-card{

    background:#fff;

    border-radius:22px;

    overflow:hidden;

    transition:.30s;

    border:1px solid #E2E8F0;

    box-shadow:0 10px 30px rgba(15,23,42,.06);

    position:relative;

}

.recommend-card:hover{

    transform:translateY(-8px);

    box-shadow:0 18px 40px rgba(15,23,42,.12);

}

.recommend-rank{

    position:absolute;

    top:15px;

    left:15px;

    background:#2563EB;

    color:white;

    padding:6px 14px;

    border-radius:30px;

    font-size:.80rem;

    font-weight:700;

    z-index:5;

}

.recommend-image{

    width:100%;

    height:320px;

    object-fit:cover;

}

.recommend-body{

    padding:22px;

}

.recommend-badge{

    display:inline-block;

    background:#DBEAFE;

    color:#2563EB;

    padding:6px 14px;

    border-radius:30px;

    font-size:.75rem;

    font-weight:700;

    margin-bottom:15px;

}

.recommend-title{

    font-weight:700;

    color:#1E293B;

    min-height:55px;

}

.recommend-author{

    color:#64748B;

    font-size:.92rem;

    margin-bottom:18px;

}

.recommend-score{

    background:#F8FAFC;

    border-radius:15px;

    padding:15px;

    text-align:center;

    margin-bottom:18px;

}

.recommend-score small{

    color:#64748B;

}

.recommend-score h4{

    margin-top:8px;

    font-weight:800;

    color:#2563EB;

}

.recommend-price{

    font-size:1.15rem;

    font-weight:800;

    color:#0F172A;

    margin-bottom:20px;

}

.btn-view{

    width:100%;

    display:block;

    text-align:center;

    background:linear-gradient(135deg,#2563EB,#3B82F6);

    color:white;

    padding:12px;

    border-radius:14px;

    text-decoration:none;

    font-weight:700;

    transition:.25s;

}

.btn-view:hover{

    color:white;

    transform:translateY(-2px);

}

.section-badge{

    display:inline-block;

    padding:8px 18px;

    border-radius:30px;

    background:#dbeafe;

    color:#2563eb;

    font-size:.80rem;

    font-weight:700;

}

.section-title{

    font-size:2.2rem;

    font-weight:800;

    color:#1e293b;

}

.section-subtitle{

    color:#64748b;

    font-size:1rem;

    margin-bottom:0;

}

.recommendation-count{

    background:#2563eb;

    color:white;

    padding:12px 24px;

    border-radius:40px;

    font-weight:700;

    box-shadow:0 10px 25px rgba(37,99,235,.25);

}

body{

    background:#f8fafc;

}

.recommendation-hero{

    margin-bottom:60px;

}

.hero-card{

    background:linear-gradient(135deg,#2563eb,#3b82f6);

    color:white;

    border-radius:30px;

    padding:60px;

    overflow:hidden;

    position:relative;

    box-shadow:0 20px 45px rgba(37,99,235,.25);

}

.hero-card::before{

    content:"";

    position:absolute;

    width:260px;

    height:260px;

    border-radius:50%;

    background:rgba(255,255,255,.08);

    right:-80px;

    top:-80px;

}

.hero-card::after{

    content:"";

    position:absolute;

    width:180px;

    height:180px;

    border-radius:50%;

    background:rgba(255,255,255,.08);

    left:-60px;

    bottom:-60px;

}

.hero-badge{

    display:inline-block;

    background:white;

    color:#2563eb;

    padding:8px 18px;

    border-radius:40px;

    font-weight:700;

    font-size:.85rem;

}

.hero-title{

    font-size:3rem;

    font-weight:800;

    line-height:1.2;

}

.hero-text{

    margin-top:20px;

    line-height:1.8;

    font-size:1.05rem;

    opacity:.95;

}

.hero-circle{

    width:220px;

    height:220px;

    margin:auto;

    border-radius:50%;

    background:rgba(255,255,255,.15);

    display:flex;

    justify-content:center;

    align-items:center;

    font-size:90px;

}

</style>

@endpush