@extends('layouts.user')

@section('content')

    <div class="container py-4">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold mb-1">

                    Transaction History

                </h2>

                <p class="text-muted mb-0">

                    Your purchased books and ratings

                </p>

            </div>

            <a href="{{ route('user.recommendation') }}" class="btn btn-primary">

                Recommendation

            </a>

        </div>

        {{-- TRANSACTIONS --}}
        @forelse($transactions as $transaction)
            <div class="card mb-4 border-0 shadow-sm">

                <div class="card-body">

                    {{-- TOP --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>

                            <h5 class="fw-bold mb-1">

                                Transaction #{{ $transaction->id }}

                            </h5>

                            <small class="text-muted">

                                {{ $transaction->created_at->format('d M Y H:i') }}

                            </small>

                        </div>

                        <h5 class="fw-bold text-success mb-0">

                            Rp {{ number_format($transaction->total, 0, ',', '.') }}

                        </h5>

                    </div>

                    <hr>

                    {{-- BOOK LIST --}}
                    @foreach ($transaction->details as $detail)
                        <div class="row align-items-center mb-4">

                            {{-- IMAGE --}}
                            <div class="col-md-2">

                                <img src="{{ $detail->book->image }}" class="img-fluid rounded shadow-sm"
                                    style="
                            width:100%;
                            height:120px;
                            object-fit:cover;
                        ">

                            </div>

                            {{-- BOOK INFO --}}
                            <div class="col-md-6">

                                <h6 class="fw-bold mb-1">

                                    {{ $detail->book->title }}

                                </h6>

                                <small class="text-muted">

                                    {{ $detail->book->author }}

                                </small>

                                <div class="mt-2">

                                    <span class="badge bg-primary">

                                        Qty :
                                        {{ $detail->qty }}

                                    </span>

                                </div>

                            </div>

                            {{-- ACTION --}}
                            <div class="col-md-4 text-end">

                                {{-- VIEW DETAIL --}}
                                <a href="{{ route('user.books.show', $detail->book->id) }}"
                                    class="btn btn-outline-secondary mb-2">

                                    View Book

                                </a>

                                <br>

                                {{-- GIVE RATING --}}
                                <a href="{{ route('user.rating.page', $transaction->id) }}" class="btn btn-primary">

                                    Give Rating

                                </a>

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>

        @empty

            <div class="alert alert-info shadow-sm">

                You don't have any transactions yet.

            </div>
        @endforelse

    </div>

@endsection
