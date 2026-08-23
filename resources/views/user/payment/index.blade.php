@extends('layouts.user')

@section('content')

<style>

/*====================================
            CHECKOUT
====================================*/

.checkout-page{

    max-width:1350px;

    margin:auto;

}

/*====================================
            HEADER
====================================*/

.checkout-header{

    margin-bottom:35px;

}

.checkout-title{

    font-size:40px;

    font-weight:800;

    color:#1E293B;

    margin-bottom:10px;

}

.checkout-subtitle{

    color:#64748B;

    font-size:16px;

}

/*====================================
        CARD
====================================*/

.checkout-card{

    background:#FFFFFF;

    border-radius:24px;

    padding:35px;

    border:1px solid #E2E8F0;

    box-shadow:0 15px 40px rgba(15,23,42,.06);

}

/*====================================
        SECTION TITLE
====================================*/

.card-title-custom{

    font-size:24px;

    font-weight:700;

    color:#1E293B;

    margin-bottom:25px;

}

/*====================================
        ORDER SUMMARY
====================================*/

.summary-card{

    position:sticky;

    top:100px;

}

/*====================================
        RESPONSIVE
====================================*/

@media(max-width:991px){

.checkout-title{

font-size:32px;

}

.summary-card{

position:relative;

top:0;

margin-top:30px;

}

}

/*====================================
        SUMMARY
====================================*/

.summary-item{

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding:16px 0;

    font-size:15px;

    color:#475569;

}

.summary-item strong{

    color:#1E293B;

    font-weight:700;

}

.summary-divider{

    margin:18px 0;

    border-color:#E2E8F0;

}

.summary-total{

    display:flex;

    justify-content:space-between;

    align-items:center;

    font-size:18px;

    font-weight:700;

    margin-bottom:25px;

}

.total-price{

    font-size:28px;

    color:#2563EB;

    font-weight:800;

}

.secure-box{

    margin-top:20px;

    padding:15px;

    border-radius:14px;

    background:#F8FAFC;

    color:#64748B;

    font-size:14px;

    border:1px solid #E2E8F0;

}

/*====================================
        COMPLETE PAYMENT
====================================*/

.btn-payment{

    width:100%;

    height:58px;

    border:none;

    border-radius:16px;

    background:linear-gradient(135deg,#2563EB,#4F46E5);

    color:#fff;

    font-size:16px;

    font-weight:700;

    letter-spacing:.3px;

    box-shadow:0 15px 35px rgba(37,99,235,.20);

    transition:.25s;

}

.btn-payment:hover{

    transform:translateY(-3px);

    color:#fff;

    box-shadow:0 20px 40px rgba(37,99,235,.30);

}

.btn-payment:active{

    transform:scale(.98);

}

.payment-note{

    text-align:center;

    margin-top:18px;

    color:#64748B;

    font-size:13px;

}

/*====================================
        ANIMATION
====================================*/

.checkout-card{

    animation:fadeUp .5s ease;

}

@keyframes fadeUp{

    from{

        opacity:0;

        transform:translateY(25px);

    }

    to{

        opacity:1;

        transform:translateY(0);

    }

}

/*====================================
        FOCUS
====================================*/

.payment-option input:focus + .payment-card{

    outline:3px solid rgba(37,99,235,.15);

    outline-offset:3px;

}

/*====================================
        RESPONSIVE
====================================*/

@media (max-width:991px){

    .checkout-page{

        padding:0 12px;

    }

    .checkout-card{

        padding:25px;

    }

    .checkout-title{

        font-size:30px;

    }

    .card-title-custom{

        font-size:22px;

    }

    .total-price{

        font-size:24px;

    }

}

@media (max-width:576px){

    .checkout-title{

        font-size:26px;

    }

    .checkout-subtitle{

        font-size:14px;

    }

    .payment-card{

        padding:16px;

        gap:14px;

    }

    .payment-icon{

        width:50px;

        height:50px;

        font-size:20px;

    }

    .payment-content h6{

        font-size:15px;

    }

    .payment-content small{

        font-size:13px;

    }

    .summary-item{

        font-size:14px;

    }

    .summary-total{

        font-size:16px;

    }

    .total-price{

        font-size:22px;

    }

    .btn-payment{

        height:54px;

        font-size:15px;

    }

}

</style>

<div class="checkout-page">

    {{-- Header --}}

    <div class="checkout-header">

        <h1 class="checkout-title">

            Checkout

        </h1>

        <p class="checkout-subtitle">

            Tinjau pesanan Anda dan pilih metode pembayaran yang Anda sukai.

        </p>

    </div>

    <div class="row g-4">

        {{-- LEFT --}}

        <div class="col-lg-8">

            <div class="checkout-card">

                <h3 class="card-title-custom">

                    Metode Pembayaran

                </h3>

                <form action="{{ route('user.payment.process') }}"
                      method="POST">

                    @csrf
                    {{-- ==========================
        PAYMENT METHOD
========================== --}}

<div class="payment-list">

    {{-- Bank Transfer --}}
    <label class="payment-option">

        <input type="radio"
               name="payment_method"
               value="Bank Transfer"
               required>

        <div class="payment-card">

            <div class="payment-icon bg-primary-subtle text-primary">

                <i class="fa-solid fa-building-columns"></i>

            </div>

            <div class="payment-content">

                <h6>Bank Transfer</h6>

                <small>Transfer via BCA, BRI, BNI, Mandiri</small>

            </div>

        </div>

    </label>

    {{-- Virtual Account --}}
    <label class="payment-option">

        <input type="radio"
               name="payment_method"
               value="Virtual Account">

        <div class="payment-card">

            <div class="payment-icon bg-success-subtle text-success">

                <i class="fa-solid fa-barcode"></i>

            </div>

            <div class="payment-content">

                <h6>Virtual Account</h6>

                <small>Pembayaran via Virtual Account</small>

            </div>

        </div>

    </label>

    {{-- E-Wallet --}}
    <label class="payment-option">

        <input type="radio"
               name="payment_method"
               value="E-Wallet">

        <div class="payment-card">

            <div class="payment-icon bg-warning-subtle text-warning">

                <i class="fa-solid fa-wallet"></i>

            </div>

            <div class="payment-content">

                <h6>E-Wallet</h6>

                <small>OVO, GoPay, DANA, ShopeePay</small>

            </div>

        </div>

    </label>

    {{-- Credit Card --}}
    <label class="payment-option">

        <input type="radio"
               name="payment_method"
               value="Credit Card">

        <div class="payment-card">

            <div class="payment-icon bg-danger-subtle text-danger">

                <i class="fa-regular fa-credit-card"></i>

            </div>

            <div class="payment-content">

                <h6>Credit Card</h6>

                <small>Visa, Mastercard & JCB</small>

            </div>

        </div>

    </label>

</div>
            </div>

        </div>

        {{-- ==========================
                ORDER SUMMARY
        ========================== --}}

        <div class="col-lg-4">

            <div class="checkout-card summary-card">

                <h3 class="card-title-custom">

                    Ringkasan Pesanan

                </h3>

                <div class="summary-item">

                    <span>

                        <i class="fa-solid fa-book text-primary me-2"></i>

                        Total Buku

                    </span>

                    <strong>

                        Rp {{ number_format($total,0,',','.') }}

                    </strong>

                </div>

                <div class="summary-item">

                    <span>

                        <i class="fa-solid fa-receipt text-warning me-2"></i>

                        Admin

                    </span>

                    <strong>

                        Rp 2.500

                    </strong>

                </div>

                <hr class="summary-divider">

                <div class="summary-total">

                    <span>

                        Total Pembayaran

                    </span>

                    <span class="total-price">

                        Rp {{ number_format($total + 2500,0,',','.') }}

                    </span>

                </div>

                <div class="secure-box">

                    <i class="fa-solid fa-shield-halved text-success me-2"></i>

                    Pembayaran aman yang dilindungi oleh enkripsi SSL.

                </div>

            </div>

        </div>

    </div>
<div class="mt-4">

    <button type="submit" class="btn-payment">

        <i class="fa-solid fa-lock me-2"></i>

        Selesaikan Pembayaran

    </button>

    <div class="payment-note">

       Dengan menyelesaikan pembayaran ini, Anda menyetujui syarat dan ketentuan pembelian kami.

    </div>

</div>

</form>

</div>

<div class="pb-5"></div>

@endsection