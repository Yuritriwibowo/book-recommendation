@extends('layouts.user')

@section('content')

    <div class="container py-4">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold mb-1">

                    Riwayat Transaksi

                </h2>

                <p class="text-muted mb-0">

                    Buku yang Anda beli dan peringkatnya

                </p>

            </div>

            <a href="{{ route('user.recommendation') }}" class="btn btn-primary">

                Recommendation

            </a>

        </div>

        {{-- TRANSACTION LIST --}}
        @forelse($transactions as $transaction)
            <div class="card mb-4 border-0 shadow-sm">

                <div class="card-body">

                    {{-- TOP --}}
                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <h4 class="fw-bold">

                                {{ $transaction->invoice_number }}

                            </h4>

                            <div class="mt-2">

                                <span class="badge bg-success">

                                    {{ strtoupper($transaction->payment_status) }}

                                </span>

                                <span class="badge bg-primary">

                                    {{ $transaction->payment_method }}

                                </span>

                            </div>

                            <small class="text-muted">

                                {{ $transaction->created_at->format('d M Y H:i') }}

                            </small>

                        </div>

                        <div>

                            <h3 class="fw-bold text-success">

                                Rp {{ number_format($transaction->total, 0, ',', '.') }}

                            </h3>

                        </div>

                    </div>

                    <hr>

                    {{-- BOOKS --}}
                    @foreach ($transaction->details as $detail)
                        @php

                            $userRating = \App\Models\Rating::where('user_id', auth()->id())
                                ->where('book_id', $detail->book->id)
                                ->first();

                        @endphp

                        <div class="row align-items-center mb-4">

                            {{-- IMAGE --}}
                            <div class="col-md-2">

                                <img src="{{ $detail->book->image }}" class="img-fluid rounded shadow-sm"
                                    style="
                                    width:100%;
                                    height:140px;
                                    object-fit:cover;
                                ">

                            </div>

                            {{-- INFO --}}
                            <div class="col-md-6">

                                <h5 class="fw-bold">

                                    {{ $detail->book->title }}

                                </h5>

                                <p class="text-muted mb-1">

                                    {{ $detail->book->author }}

                                </p>

                                <div class="mb-2">

                                    <span class="badge bg-primary">

                                        Qty :
                                        {{ $detail->qty }}

                                    </span>

                                </div>

                                @if ($userRating)
                                    <span class="badge bg-success">

                                        ⭐ Rated :
                                        {{ $userRating->rating }}/10

                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">

                                        Not Rated Yet

                                    </span>
                                @endif

                            </div>

                            {{-- ACTION --}}
                            <div class="col-md-4 text-end">

                                <a href="{{ route('user.books.show', $detail->book->id) }}"
                                    class="btn btn-outline-secondary mb-2">

                                    View Book

                                </a>

                                <br>

                                @if (!$userRating)
                                    <a href="{{ route('user.rating.page', $transaction->id) }}" class="btn btn-primary">

                                        Give Rating

                                    </a>
                                @else
                                    <button class="btn btn-success" disabled>

                                        Rated {{ $userRating->rating }}/10

                                    </button>
                                @endif

                            </div>

                        </div>

                        @if (!$loop->last)
                            <hr>
                        @endif
                    @endforeach

                </div>

            </div>

        @empty

            <div class="alert alert-info">

                Tidak Ada Riwayat Transaksi

            </div>
        @endforelse

        <div class="mt-3">

            {{ $transactions->links() }}

        </div>

    </div>

@endsection
