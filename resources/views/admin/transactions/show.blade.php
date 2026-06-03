@extends('layouts.admin')

@section('content')
    <style>
        .book-cover {
            width: 80px;
            height: 110px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .summary-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: .3s;
        }

        .summary-card:hover {
            transform: translateY(-3px);
        }

        .summary-value {
            font-size: 32px;
            font-weight: 700;
        }

        .invoice-badge {
            font-size: 14px;
            padding: 8px 16px;
        }

        @media print {

            .no-print,
            .sidebar,
            aside,
            nav,
            .navbar,
            footer {
                display: none !important;
            }

            .card {
                box-shadow: none !important;
            }

            body {
                background: #fff;
            }
        }
    </style>

    <div class="d-flex justify-content-between align-items-center no-print mb-4">

        <div>

            <h2 class="fw-bold mb-2">
                Transaction Detail
            </h2>

            <span class="badge bg-primary invoice-badge">
                {{ $transaction->invoice_number }}
            </span>

        </div>

        <div>

            <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">

                <i class="fas fa-arrow-left"></i>
                Back

            </a>

            <button onclick="window.print()" class="btn btn-success">

                <i class="fas fa-print"></i>
                Print Invoice

            </button>

        </div>

    </div>

    {{-- SUMMARY --}}
    <div class="row mb-4">

        <div class="col-md-3">

            <div class="card summary-card border-primary shadow-sm">

                <div class="card-body">

                    <small class="text-muted">
                        Customer
                    </small>

                    <h3 class="mt-2">
                        {{ $transaction->user->name }}
                    </h3>

                    <div class="text-muted">
                        {{ $transaction->user->email }}
                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card summary-card border-success shadow-sm">

                <div class="card-body">

                    <small class="text-muted">
                        Total Payment
                    </small>

                    <div class="summary-value text-success">

                        Rp {{ number_format($transaction->total, 0, ',', '.') }}

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card summary-card border-warning shadow-sm">

                <div class="card-body">

                    <small class="text-muted">
                        Total Books
                    </small>

                    <div class="summary-value">

                        {{ $transaction->details->sum('qty') }}

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card summary-card border-info shadow-sm">

                <div class="card-body">

                    <small class="text-muted">
                        Average Rating
                    </small>

                    <div class="summary-value text-warning">

                        @if ($averageRating)
                            ⭐ {{ number_format($averageRating, 1) }}
                        @else
                            -
                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- TRANSACTION INFO --}}
    <div class="card mb-4 shadow-sm">

        <div class="card-header bg-white">

            <h5 class="mb-0">
                Transaction Information
            </h5>

        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6">

                    <table class="table-borderless table">

                        <tr>
                            <th width="180">Invoice Number</th>
                            <td>{{ $transaction->invoice_number }}</td>
                        </tr>

                        <tr>
                            <th>Transaction ID</th>
                            <td>#{{ $transaction->id }}</td>
                        </tr>

                        <tr>
                            <th>Customer Name</th>
                            <td>{{ $transaction->user->name }}</td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td>{{ $transaction->user->email }}</td>
                        </tr>

                        <tr>
                            <th>Payment Method</th>
                            <td>{{ $transaction->payment_method }}</td>
                        </tr>

                        <tr>
                            <th>Payment Status</th>
                            <td>

                                <span class="badge bg-success">

                                    {{ strtoupper($transaction->payment_status) }}

                                </span>

                            </td>
                        </tr>

                    </table>

                </div>

                <div class="col-md-6">

                    <table class="table-borderless table">

                        <tr>
                            <th width="180">Transaction Date</th>
                            <td>

                                {{ $transaction->created_at->format('d F Y H:i') }}

                            </td>
                        </tr>

                        <tr>
                            <th>Status</th>
                            <td>

                                <span class="badge bg-success">

                                    Completed

                                </span>

                            </td>
                        </tr>

                        <tr>
                            <th>Total Payment</th>

                            <td class="fw-bold text-success">

                                Rp {{ number_format($transaction->total, 0, ',', '.') }}

                            </td>
                        </tr>

                        <tr>
                            <th>Average Rating</th>

                            <td>

                                @if ($averageRating)
                                    ⭐ {{ number_format($averageRating, 1) }}/10
                                @else
                                    Belum Ada Rating
                                @endif

                            </td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>

    {{-- RATING SUMMARY --}}
    <div class="alert alert-info mb-4 shadow-sm">

        <div class="row text-center">

            <div class="col-md-4">

                <h4>

                    {{ $transaction->details->count() }}

                </h4>

                <small>
                    Purchased Books
                </small>

            </div>

            <div class="col-md-4">

                <h4>

                    {{ \App\Models\Rating::where('user_id', $transaction->user_id)->count() }}

                </h4>

                <small>
                    Books Rated
                </small>

            </div>

            <div class="col-md-4">

                <h4>

                    @if ($averageRating)
                        ⭐ {{ number_format($averageRating, 1) }}
                    @else
                        -
                    @endif

                </h4>

                <small>
                    Average Rating
                </small>

            </div>

        </div>

    </div>

    {{-- BOOK TABLE --}}
    <div class="card shadow-sm">

        <div class="card-header bg-white">

            <h5 class="mb-0">
                Purchased Books
            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table-bordered table align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th width="60">#</th>
                            <th>Book Information</th>
                            <th width="150">Price</th>
                            <th width="100">Qty</th>
                            <th width="140">User Rating</th>
                            <th width="180">Subtotal</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($transaction->details as $detail)
                            @php

                                $rating = \App\Models\Rating::where('user_id', $transaction->user_id)
                                    ->where('book_id', $detail->book_id)
                                    ->first();

                            @endphp

                            <tr>

                                <td>

                                    {{ $loop->iteration }}

                                </td>

                                <td>

                                    <div class="d-flex">

                                        <img src="{{ $detail->book->image }}" class="book-cover me-3">

                                        <div>

                                            <div class="fw-bold">

                                                {{ $detail->book->title }}

                                            </div>

                                            <small class="d-block text-muted">
                                                Author : {{ $detail->book->author }}
                                            </small>

                                            <small class="d-block text-muted">
                                                ISBN : {{ $detail->book->isbn }}
                                            </small>

                                            <small class="d-block text-muted">
                                                Publisher : {{ $detail->book->publisher }}
                                            </small>

                                            <small class="d-block text-muted">
                                                Year : {{ $detail->book->year }}
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <td>

                                    Rp {{ number_format($detail->book->price, 0, ',', '.') }}

                                </td>

                                <td>

                                    <span class="badge bg-primary">

                                        {{ $detail->qty }}

                                    </span>

                                </td>

                                <td>

                                    @if ($rating)
                                        <span class="badge bg-success">

                                            ⭐ {{ $rating->rating }}/10

                                        </span>
                                    @else
                                        <span class="badge bg-secondary">

                                            Not Rated

                                        </span>
                                    @endif

                                </td>

                                <td class="fw-bold">

                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}

                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                    <tfoot>

                        <tr>

                            <th colspan="5" class="text-end">

                                Grand Total

                            </th>

                            <th class="text-success">

                                Rp {{ number_format($transaction->total, 0, ',', '.') }}

                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

    </div>
@endsection
