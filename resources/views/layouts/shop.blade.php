<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Book Recommendation System</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Font Awesome -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Font -->

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{

            background:#f4f7fb;

            color:#1f2937;

        }

        a{

            text-decoration:none;

        }

        /*
        =====================================
                    NAVBAR
        =====================================
        */

        .navbar{

            background:linear-gradient(135deg,#1e3a8a,#2563eb);

            padding:18px 0;

            box-shadow:0 10px 35px rgba(0,0,0,.15);

        }

        .navbar-brand{

            color:white !important;

            font-size:30px;

            font-weight:800;

            letter-spacing:1px;

        }

        .navbar-brand i{

            margin-right:8px;

            color:#FFD43B;

        }

        .navbar-nav .nav-link{

            color:white !important;

            font-weight:500;

            margin-left:12px;

            transition:.3s;

            position:relative;

        }

        .navbar-nav .nav-link:hover{

            color:#FFD43B !important;

        }

        .navbar-nav .nav-link::after{

            content:"";

            position:absolute;

            left:0;

            bottom:-6px;

            width:0;

            height:2px;

            background:white;

            transition:.3s;

        }

        .navbar-nav .nav-link:hover::after{

            width:100%;

        }

        
        .btn-login{

    border-radius:50px;

    padding:10px 22px;

    background:white;

    color:#2563eb;

    font-weight:600;

    border:none;

    transition:.3s;

}

.btn-login:hover{

    background:#e5e7eb;

    transform:translateY(-2px);

}

.btn-register{

    border-radius:50px;

    padding:10px 22px;

    border:2px solid white;

    color:white;

    font-weight:600;

    transition:.3s;

}

.btn-register:hover{

    background:white;

    color:#2563eb;

}

        /*
        =====================================
              CONTENT
        =====================================
        */

        .main-content{

            padding-top:45px;

            padding-bottom:70px;

            min-height:85vh;

        }

        /*
        =====================================
            FOOTER
        =====================================
        */

        footer{

            background:#111827;

            color:white;

            padding:35px 0;

            margin-top:80px;

        }

        footer h5{

            font-weight:700;

        }

        footer p{

            color:#d1d5db;

            margin-bottom:0;

        }

        footer hr{

            border-color:rgba(255,255,255,.15);

        }

        /*
        =====================================
            GLOBAL CARD
        =====================================
        */

        .card{

            border:none;

            border-radius:20px;

        }

        /*
        =====================================
            RESPONSIVE
        =====================================
        */

        @media(max-width:992px){

            .navbar-nav{

                margin-top:20px;

            }

            .navbar-nav .nav-link{

                margin-left:0;

                margin-bottom:10px;

            }

            .btn-login,

            .btn-register{

                width:100%;

                margin-top:10px;

            }

        }

    </style>

    @stack('styles')

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container">

        <a class="navbar-brand"

           href="{{ route('books.index') }}">

            <i class="fas fa-book-open-reader"></i>

            BOOK STORE

        </a>

        <button class="navbar-toggler"

                type="button"

                data-bs-toggle="collapse"

                data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse"

             id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">

                    <a class="nav-link"
                    href="{{ route('home') }}">

                    <i class="fas fa-house me-1"></i>

                    Home

                </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"

                       href="{{ route('user.login') }}">

                        <i class="fas fa-book me-1"></i>

                        Books

                    </a>

                </li>

                <li class="nav-item">

                <a class="nav-link"href="{{ route('user.login') }}">

                    <i class="fas fa-right-to-bracket me-1"></i>

                    Login

                </a>

            </li>

            <li class="nav-item">

                <a class="nav-link"
                href="{{ route('user.register') }}">

                    <i class="fas fa-user-plus me-1"></i>

                    Register

                </a>

            </li>

            </ul>

        </div>

    </div>

</nav>

<div class="container main-content">

    @yield('content')

</div>

<footer>

    <div class="container">

        <div class="row">

            <div class="col-lg-6">

                <h5>

                    <i class="fas fa-book-open-reader me-2"></i>

                    Book Recommendation System

                </h5>

                <p class="mt-3">

                    A web-based book recommendation and online bookstore
                    developed using Laravel and User-Based Collaborative
                    Filtering (K-Nearest Neighbor).

                </p>

            </div>

            <div class="col-lg-6 text-lg-end mt-4 mt-lg-0">

                <h6>

                    Quick Access

                </h6>

                <p>

                    Home • Books • Login • Register

                </p>

            </div>

        </div>

        <hr>

        

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>

</html>
