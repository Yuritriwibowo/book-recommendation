@extends('layouts.user')

@section('content')
<div class="container py-5">

    <div class="row">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4">

                    <h2 class="fw-bold mb-4">
                        💳 Payment Method
                    </h2>

                    <form action="{{ route('user.payment.process') }}" method="POST">

                        @csrf

                        <div class="mb-4">

                            <label class="form-label fw-bold">
                                Select Payment Method
                            </label>

                            <select
                                name="payment_method"
                                class="form-select form-select-lg"
                                required>

                                <option value="">
                                    Choose Payment Method
                                </option>

                                <option value="Bank Transfer">
                                    🏦 Bank Transfer
                                </option>

                                <option value="Virtual Account">
                                    🔢 Virtual Account
                                </option>

                                <option value="E-Wallet">
                                    📱 E-Wallet
                                </option>

                                <option value="Credit Card">
                                    💳 Credit Card
                                </option>

                            </select>

                        </div>

                        <button
                            class="btn btn-success btn-lg w-100 rounded-pill">

                            Pay Now

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body">

                    <h4 class="fw-bold mb-4">
                        Order Summary
                    </h4>

                    <div class="d-flex justify-content-between mb-2">

                        <span>Subtotal</span>

                        <span>
                            Rp {{ number_format($total,0,',','.') }}
                        </span>

                    </div>

                    <div class="d-flex justify-content-between mb-2">

                        <span>Admin Fee</span>

                        <span>
                            Rp 2.500
                        </span>

                    </div>

                    <hr>

                    <div
                        class="d-flex justify-content-between fw-bold fs-5">

                        <span>Total Payment</span>

                        <span class="text-success">

                            Rp {{ number_format($total + 2500,0,',','.') }}

                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection