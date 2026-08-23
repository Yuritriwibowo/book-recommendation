@extends('layouts.user')

@section('content')

<div class="container py-5">

    {{-- =====================================
        BOOKS TO RATE
    ====================================== --}}

<section class="mb-5">

    <form action="{{ route('user.rating.submit') }}" method="POST">

        @csrf

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">

            <div>

                <h2 class="section-title mt-2">

                    Books Waiting for Your Rating

                </h2>

                <p class="section-subtitle">

                    Please rate every book you have purchased. Your ratings
                    will improve the quality of future recommendations.

                </p>

            </div>

            <div>

                <span class="book-count">

                    {{ count($transaction->details) }} Books

                </span>

            </div>

        </div>

        <div class="row g-4 justify-content-center">

            @forelse($transaction->details as $detail)

                <div class="col-xl-3 col-lg-4 col-md-5 col-sm-8">

    <div class="rating-card h-100">

        {{-- Cover --}}
        <div class="rating-image-wrapper">

            <img src="{{ $detail->book->image }}"
                 alt="{{ $detail->book->title }}"
                 class="rating-image">

            <span class="rating-price">

                Rp {{ number_format($detail->book->price,0,',','.') }}

            </span>

        </div>

        {{-- Body --}}
        <div class="rating-body">

            <span class="book-badge">

                Purchased Book

            </span>

            <h5 class="book-title mt-3">

                {{ Str::limit($detail->book->title,45) }}

            </h5>

            <p class="book-author">

                {{ $detail->book->author }}

            </p>

            <div class="rating-select">

                <label class="form-label fw-semibold mb-2">

                    Give Your Rating

                </label>

                <select
                    name="ratings[{{ $detail->book->id }}]"
                    class="form-select"
                    required>

                    <option value="">

                        ⭐ Select Rating

                    </option>

                    @for($i=10;$i>=1;$i--)

                        <option value="{{ $i }}">

                            ⭐ {{ $i }}/10

                        </option>

                    @endfor

                </select>

            </div>

        </div>

    </div>

</div>

            @empty

                <div class="col-12">

                    <div class="alert alert-warning border-0 rounded-4 shadow-sm">

                        <h5 class="fw-bold mb-2">

                            No Books Available

                        </h5>

                        <p class="mb-0">

                            There are no books available to rate.

                        </p>

                    </div>

                </div>

            @endforelse

                </div>

        {{-- =====================================
                SUBMIT SECTION
        ====================================== --}}

        </div>

        <div class="text-center mt-5">

            <button
                type="submit"
                class="btn-submit-rating">

                <i class="fas fa-star me-2"></i>

                Submit Rating

            </button>

        </div>

        </form>

        </section>

        </div>

        @endsection

    </form>

</section>



        

@push('styles')

<style>

/*==========================================
        SUBMIT SECTION
==========================================*/

.submit-section{

    margin-top:60px;

}

.submit-card{

    background:linear-gradient(135deg,#2563EB,#3B82F6);

    border-radius:24px;

    padding:28px 35px;

    color:#fff;

    box-shadow:0 20px 45px rgba(37,99,235,.20);

}

.submit-title{

    font-size:1.8rem;

    font-weight:800;

    margin-bottom:10px;

}

.submit-text{

    opacity:.95;

    line-height:1.8;

}

.btn-submit-rating{

    background:linear-gradient(135deg,#2563EB,#3B82F6);

    color:white;

    border:none;

    border-radius:50px;

    padding:14px 40px;

    font-weight:700;

    font-size:1rem;

    box-shadow:0 12px 30px rgba(37,99,235,.25);

    transition:.3s;

}

.btn-submit-rating:hover{

    transform:translateY(-3px);

    color:white;

    box-shadow:0 18px 35px rgba(37,99,235,.35);

}

.btn-submit-rating:hover{

    transform:translateY(-3px);

    background:#F8FAFC;

    color:#1D4ED8;

}

/*====================================
        RATING CARD
====================================*/

.rating-card{

    background:#fff;

    border-radius:24px;

    overflow:hidden;

    border:1px solid #E2E8F0;

    box-shadow:0 10px 30px rgba(15,23,42,.06);

    transition:.30s;

}

.rating-card:hover{

    transform:translateY(-8px);

    box-shadow:0 18px 40px rgba(15,23,42,.12);

}

.rating-image-wrapper{

    position:relative;

    overflow:hidden;

}

.rating-image{

    width:100%;

    height:240px;

    object-fit:cover;

    transition:.35s;

}

.rating-card:hover .rating-image{

    transform:scale(1.05);

}

.rating-price{

    position:absolute;

    top:18px;

    right:18px;

    background:#2563EB;

    color:#fff;

    padding:6px 14px;

    border-radius:30px;

    font-weight:700;

    font-size:.75rem;

}

.rating-body{

    padding:18px;

}

.book-badge{

    display:inline-block;

    padding:6px 14px;

    border-radius:30px;

    background:#DBEAFE;

    color:#2563EB;

    font-size:.75rem;

    font-weight:700;

}

.book-title{

    font-size:1.05rem;

    font-weight:800;

    color:#1E293B;

    min-height:50px;

}

.book-author{

    color:#64748B;

    margin-bottom:25px;

}

.rating-select{

    margin-top:20px;

}

.form-select{

    border-radius:14px;

    border:1px solid #CBD5E1;

    padding:10px 14px;

    font-size:.95rem;

}

.form-select:focus{

    border-color:#2563EB;

    box-shadow:0 0 0 .2rem rgba(37,99,235,.15);

}

/*==========================================
        SECTION TITLE
==========================================*/

.section-badge{

    display:inline-block;

    padding:8px 18px;

    border-radius:30px;

    background:#DBEAFE;

    color:#2563EB;

    font-size:.85rem;

    font-weight:700;

}

.section-title{

    font-size:2.2rem;

    font-weight:800;

    color:#1E293B;

}

.section-subtitle{

    color:#64748B;

    font-size:1rem;

    margin-bottom:0;

}

.book-count{

    background:#2563EB;

    color:white;

    padding:12px 24px;

    border-radius:40px;

    font-weight:700;

    box-shadow:0 10px 25px rgba(37,99,235,.20);

}

body{

    background:#f8fafc;

}

.rating-hero{

    margin-bottom:60px;

}

.hero-card{

    background:linear-gradient(135deg,#2563eb,#3b82f6);

    color:#fff;

    border-radius:30px;

    padding:45px;

    position:relative;

    overflow:hidden;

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

    padding:8px 18px;

    border-radius:30px;

    background:#ffffff;

    color:#2563eb;

    font-weight:700;

    font-size:.85rem;

}

.hero-title{

    font-size:2.5rem;

    font-weight:800;

    line-height:1.2;

}

.hero-text{

    margin-top:20px;

    font-size:1.05rem;

    line-height:1.8;

    opacity:.95;

}

.hero-circle{

    width:170px;

    height:170px;

    margin:auto;

    border-radius:50%;

    background:rgba(255,255,255,.15);

    display:flex;

    justify-content:center;

    align-items:center;

    font-size:70px;

}

/*==========================================
        RESPONSIVE
==========================================*/

@media (max-width:992px){

    .hero-card{

        padding:40px;

        text-align:center;

    }

    .hero-title{

        font-size:2.3rem;

    }

    .hero-circle{

        width:170px;

        height:170px;

        font-size:70px;

        margin-top:30px;

    }

    .submit-card{

        text-align:center;

    }

}

@media (max-width:768px){

    .hero-card{

        padding:30px;

    }

    .hero-title{

        font-size:2rem;

    }

    .section-title{

        font-size:1.7rem;

    }

    .book-count{

        margin-top:15px;

    }

    .rating-image{

        height:260px;

    }

    .submit-title{

        font-size:1.5rem;

    }

    .btn-submit-rating{

        width:100%;

        margin-top:20px;

    }

}

</style>

@endpush