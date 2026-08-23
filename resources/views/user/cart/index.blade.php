@extends('layouts.user')

@section('content')

    <h2 class="mb-4">
        Keranjang Belanja
    </h2>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">

            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

        </div>
    @endif

    @if ($cart && $cart->items->count())
        <div class="card rounded-4 border-0 shadow-sm">

            <div class="card-body">

                @php
                    $total = 0;
                @endphp

                @foreach ($cart->items as $item)
                    @php

                        $subtotal = $item->book->price * $item->qty;

                        $total += $subtotal;

                    @endphp

                    <div class="d-flex justify-content-between align-items-center border-bottom py-3">

                        <!-- BOOK -->

                        <div class="d-flex align-items-center">

                            <img src="{{ $item->book->image }}" width="80" class="me-3 rounded">

                            <div>

                                <h5 class="mb-1">
                                    {{ $item->book->title }}
                                </h5>

                                <small class="text-muted">
                                    {{ $item->book->author }}
                                </small>

                            </div>

                        </div>

                        <!-- QTY -->

                        <div>

                            Qty:
                            {{ $item->qty }}

                        </div>

                        <!-- PRICE -->

                        <div>

                            Rp {{ number_format($subtotal) }}

                        </div>

                        <!-- REMOVE -->

                        <form action="{{ route('user.cart.remove', $item->id) }}" method="POST">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">

                                Hapus

                            </button>

                        </form>

                    </div>
                @endforeach

                <!-- TOTAL -->

                <div class="mt-4 text-end">

                    <h3 class="mb-4">

                        Total:
                        Rp {{ number_format($total) }}

                    </h3>

                    <!-- BUTTON -->

                    <button type="button" class="btn btn-success btn-lg rounded-pill px-5" onclick="submitCheckout()">

                        🛒 Checkout

                    </button>

                </div>

            </div>

        </div>

        <!-- HIDDEN FORM -->

        <form id="checkoutForm" action="{{ route('user.checkout.cart') }}" method="POST" style="display:none;">

            @csrf

        </form>

        <script>
            function submitCheckout() {
                document
                    .getElementById('checkoutForm')
                    .submit();
            }
        </script>
    @else
        <div class="alert alert-info">

            Keranjang masih kosong

        </div>
    @endif

@endsection
