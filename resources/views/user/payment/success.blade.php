@extends('layouts.user')

@section('content')
    <div class="container py-5">

        <div class="card rounded-4 border-0 shadow">

            <div class="card-body p-5 text-center">

                <div class="mb-4">

                    <i class="fas fa-check-circle text-success" style="font-size:100px">
                    </i>

                </div>

                <h1 class="text-success fw-bold">

                    Payment Successful

                </h1>

                <p class="text-muted">

                    Thank you for your purchase

                </p>

                <div class="bg-light rounded-4 mx-auto p-4" style="max-width:500px">

                    <div class="mb-2">

                        <strong>Invoice Number</strong>

                        <br>

                        {{ $transaction->invoice_number }}

                    </div>

                    <div class="mb-2">

                        <strong>Payment Method</strong>

                        <br>

                        {{ $transaction->payment_method }}

                    </div>

                    <div class="mb-2">

                        <strong>Status</strong>

                        <br>

                        <span class="badge bg-success">

                            PAID

                        </span>

                    </div>

                    <div>

                        <strong>Total Payment</strong>

                        <br>

                        Rp {{ number_format($transaction->total, 0, ',', '.') }}

                    </div>

                </div>

                <div class="mt-4">

                    <a href="{{ route('user.rating.page', $transaction->id) }}" class="btn btn-primary btn-lg rounded-pill">

                        ⭐ Give Rating

                    </a>

                </div>

            </div>

        </div>

    </div>
@endsection
