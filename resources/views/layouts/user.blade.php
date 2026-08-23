<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Book Store</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Font Awesome -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">

    <!-- Google Font -->

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    @stack('styles')

    <style>


    /*
    ==========================================
                USER DROPDOWN
    ==========================================
    */

        .user-dropdown-toggle{

            display:flex;

            align-items:center;

            gap:9px;

            padding:8px 12px !important;

            background:rgba(255,255,255,.12);

            border-radius:12px;

        }

        .user-dropdown-toggle:hover{

            background:rgba(255,255,255,.20);

        }


        .user-icon{

            width:30px;

            height:30px;

            border-radius:50%;

            background:white;

            color:var(--primary);

            display:flex;

            align-items:center;

            justify-content:center;

            font-size:13px;

        }


        .user-name{

            max-width:130px;

            overflow:hidden;

            text-overflow:ellipsis;

            white-space:nowrap;

            font-weight:600;

        }


        /*
        ==========================================
                DROPDOWN MENU
        ==========================================
        */

        .user-dropdown-menu{

            width:270px;

            padding:10px;

            margin-top:10px;

            border:none;

            border-radius:16px;

            box-shadow:
            0 15px 40px rgba(15,23,42,.15);

        }


        /*
        ==========================================
                USER HEADER
        ==========================================
        */

        .user-dropdown-header{

            display:flex;

            align-items:center;

            gap:12px;

            padding:10px;

        }


        .user-dropdown-icon{

            width:45px;

            height:45px;

            border-radius:13px;

            background:#DBEAFE;

            color:#2563EB;

            display:flex;

            align-items:center;

            justify-content:center;

            font-size:18px;

            flex-shrink:0;

        }


        .user-dropdown-info{

            min-width:0;

        }


        .user-dropdown-info strong{

            display:block;

            font-size:13px;

            color:#1E293B;

            overflow:hidden;

            text-overflow:ellipsis;

            white-space:nowrap;

        }


        .user-dropdown-info small{

            display:block;

            font-size:10px;

            color:#64748B;

            overflow:hidden;

            text-overflow:ellipsis;

            white-space:nowrap;

        }


        /*
        ==========================================
                DROPDOWN ITEM
        ==========================================
        */

        .user-dropdown-item{

            width:100%;

            display:flex;

            align-items:center;

            gap:12px;

            padding:11px;

            border-radius:11px;

            border:none;

            background:transparent;

            text-align:left;

        }


        .user-dropdown-item:hover{

            background:#F8FAFC;

        }


        .user-dropdown-item.active{

            background:#EFF6FF;

        }


        .dropdown-item-icon{

            width:36px;

            height:36px;

            border-radius:10px;

            background:#F1F5F9;

            color:#475569;

            display:flex;

            align-items:center;

            justify-content:center;

            flex-shrink:0;

        }


        .user-dropdown-item strong{

            display:block;

            font-size:12px;

            color:#1E293B;

        }


        .user-dropdown-item small{

            display:block;

            font-size:10px;

            color:#94A3B8;

            margin-top:2px;

        }


        /*
        ==========================================
                    LOGOUT
        ==========================================
        */

        .logout-item{

            color:#DC2626;

        }


        .logout-item:hover{

            background:#FEF2F2;

        }


        .logout-item .dropdown-item-icon{

            background:#FEE2E2;

            color:#DC2626;

        }


        .logout-item strong{

            color:#DC2626;

        }


        :root{

            --primary:#2563EB;
            --primary-dark:#1D4ED8;
            --primary-light:#DBEAFE;

            --bg:#F8FAFC;

            --card:#FFFFFF;

            --text:#1E293B;

            --muted:#64748B;

            --border:#E2E8F0;

            --shadow:
            0 15px 40px rgba(15,23,42,.08);

        }

        *{

            margin:0;
            padding:0;
            box-sizing:border-box;

            transition:.25s ease;

        }

        body{

            background:var(--bg);

            font-family:'Poppins',sans-serif;

            color:var(--text);

        }

        a{

            text-decoration:none;

        }

        img{

            max-width:100%;

            display:block;

        }

        .container{

            max-width:1320px;

        }

        /*
        ==========================================
                    NAVBAR
        ==========================================
        */

        .navbar{

            background:var(--primary);

            height:78px;

            box-shadow:
            0 10px 25px rgba(37,99,235,.15);

            z-index:999;

        }

        .navbar-brand{

            font-size:28px;

            font-weight:800;

            color:white !important;

            display:flex;

            align-items:center;

            gap:12px;

            letter-spacing:.5px;

        }

        .navbar-brand i{

            font-size:24px;

        }

        .navbar-nav{

            align-items:center;

            gap:8px;

        }

        .nav-link{

            color:white !important;

            padding:10px 18px !important;

            border-radius:12px;

            font-weight:500;

            font-size:15px;

        }

        .nav-link:hover{

            background:rgba(255,255,255,.15);

        }

        .nav-link.active{

            background:rgba(255,255,255,.18);

        }


        /*
        ==========================================
                    CONTENT
        ==========================================
        */

        .content-wrapper{

            padding:45px 0 80px;

            min-height:calc(100vh - 78px);

        }

        /*
        ==========================================
                    CARD
        ==========================================
        */

        .card{

            border:none;

            border-radius:24px;

            overflow:hidden;

            background:white;

            box-shadow:var(--shadow);

        }

        /*
        ==========================================
                    BUTTON
        ==========================================
        */

        .btn-primary{

            background:var(--primary);

            border:none;

            border-radius:50px;

            padding:12px 26px;

            font-weight:600;

        }

        .btn-primary:hover{

            background:var(--primary-dark);

        }

        .btn-outline-primary{

            border:2px solid var(--primary);

            color:var(--primary);

            border-radius:50px;

            padding:12px 26px;

            font-weight:600;

        }

        .btn-outline-primary:hover{

            background:var(--primary);

            color:white;

        }

        /*
        ==========================================
                    SECTION TITLE
        ==========================================
        */

        .section-title{

            text-align:center;

            margin-bottom:60px;

        }

        .section-title span{

            display:inline-block;

            padding:8px 18px;

            border-radius:30px;

            background:var(--primary-light);

            color:var(--primary);

            font-size:14px;

            font-weight:600;

            margin-bottom:18px;

        }

        .section-title h2{

            font-size:42px;

            font-weight:800;

            margin-bottom:15px;

        }

        .section-title p{

            color:var(--muted);

            max-width:650px;

            margin:auto;

        }

        /*
        ==========================================
                    RESPONSIVE
        ==========================================
        */

        @media(max-width:991px){

            .navbar{

                height:auto;

                padding:15px 0;

            }

            .navbar-nav{

                margin-top:20px;

                gap:10px;

            }

            .content-wrapper{

                padding:30px 0 60px;

            }

            .section-title h2{

                font-size:34px;

            }

        }

    </style>

</head>

<body>

<!-- ==========================================
                NAVBAR
========================================== -->

<nav class="navbar navbar-expand-lg sticky-top">

    <div class="container">

        <!-- Logo -->

        <a class="navbar-brand" href="{{ route('user.dashboard') }}">

            <i class="fa-solid fa-book-open-reader"></i>

            <span>Book Store</span>

        </a>

        <!-- Mobile Button -->

        <button class="navbar-toggler border-0 shadow-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarUser">

            <i class="fa-solid fa-bars text-white"></i>

        </button>

        <!-- Menu -->

        <div class="collapse navbar-collapse justify-content-end"
             id="navbarUser">

            <ul class="navbar-nav align-items-lg-center">

                <li class="nav-item">

                    <a href="{{ route('user.dashboard') }}"
                       class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">

                        <i class="fa-solid fa-house me-2"></i>

                        Beranda

                    </a>

                </li>

                <li class="nav-item">

                    <a href="{{ route('user.books.index') }}"
                       class="nav-link {{ request()->routeIs('user.books.*') ? 'active' : '' }}">

                        <i class="fa-solid fa-book me-2"></i>

                        Buku

                    </a>

                </li>

                <li class="nav-item">

                    <a href="{{ route('user.history') }}"
                       class="nav-link {{ request()->routeIs('user.history') ? 'active' : '' }}">

                        <i class="fa-solid fa-clock-rotate-left me-2"></i>

                        Riwayat

                    </a>

                </li>

                <li class="nav-item">

                    <a href="{{ route('user.cart.index') }}"
                       class="nav-link {{ request()->routeIs('user.cart.*') ? 'active' : '' }}">

                        <i class="fa-solid fa-cart-shopping me-2"></i>

                        Keranjang

                    </a>

                </li>

                <li class="nav-item dropdown ms-lg-3 mt-3 mt-lg-0">

                    <a class="nav-link user-dropdown-toggle dropdown-toggle"
                    href="#"
                    role="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">

                        <span class="user-icon">

                            <i class="fa-solid fa-user"></i>

                        </span>

                        <span class="user-name">

                            {{ auth()->user()->name }}

                        </span>

                    </a>


                    <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu">


                        {{-- USER INFO --}}

                        <li>

                            <div class="user-dropdown-header">

                                <div class="user-dropdown-icon">

                                    <i class="fa-solid fa-user"></i>

                                </div>

                                <div class="user-dropdown-info">

                                    <strong>

                                        {{ auth()->user()->name }}

                                    </strong>

                                    <small>

                                        {{ auth()->user()->email }}

                                    </small>

                                </div>

                            </div>

                        </li>


                        <li>
                            <hr class="dropdown-divider">
                        </li>


                        {{-- PROFILE --}}

                        <li>

                            <a class="dropdown-item user-dropdown-item
                                {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                            href="{{ route('profile.edit') }}">

                                <span class="dropdown-item-icon">

                                    <i class="fa-solid fa-user"></i>

                                </span>

                                <span>

                                    <strong>Profile</strong>

                                    <small>
                                        Kelola akun
                                    </small>

                                </span>

                            </a>

                        </li>


                        {{-- LOGOUT --}}

                        <li>

                            <form action="{{ route('user.logout') }}"
                                method="POST">

                                @csrf

                                <button
                                    type="submit"
                                    class="dropdown-item user-dropdown-item logout-item">

                                    <span class="dropdown-item-icon">

                                        <i class="fa-solid fa-right-from-bracket"></i>

                                    </span>

                                    <span>

                                        <strong>Logout</strong>

                                        <small>
                                            Keluar dari akun
                                        </small>

                                    </span>

                                </button>

                            </form>

                        </li>

                    </ul>

                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- ==========================================
                CONTENT
========================================== -->

<main class="content-wrapper">

    <div class="container">

        @yield('content')

    </div>

</main>

<!-- ==========================================
                FOOTER
========================================== -->

<footer class="py-4">

    <div class="container">

        

    </div>

</footer>

<!-- Bootstrap -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>

</html>