<!DOCTYPE html>
<html>

<head>

    <title>User Panel</title>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, Helvetica, sans-serif;
        }

        /*
        |--------------------------------------------------------------------------
        | NAVBAR
        |--------------------------------------------------------------------------
        */

        .navbar {
            background: #1e293b;
            padding: 15px 0;
        }

        .navbar-brand {
            color: white !important;
            font-size: 28px;
            font-weight: bold;
        }

        .navbar a {
            color: white !important;
            text-decoration: none;
            font-size: 17px;
        }

        .navbar a:hover {
            color: #38bdf8 !important;
        }

        /*
        |--------------------------------------------------------------------------
        | CARD
        |--------------------------------------------------------------------------
        */

        .book-card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .book-card:hover {
            transform: translateY(-5px);
        }

        /*
        |--------------------------------------------------------------------------
        | CONTENT
        |--------------------------------------------------------------------------
        */

        .content-wrapper {
            padding-top: 30px;
        }

        /*
        |--------------------------------------------------------------------------
        | BUTTON
        |--------------------------------------------------------------------------
        */

        .btn-danger {
            border-radius: 10px;
            padding: 7px 18px;
        }
    </style>

</head>

<body>

    <!-- NAVBAR -->

    <nav class="navbar navbar-expand-lg">

        <div class="container">

            <!-- LOGO -->

            <a class="navbar-brand" href="{{ route('user.dashboard') }}">

                BOOK STORE

            </a>

            <!-- MENU -->

            <div class="d-flex align-items-center">

                <a href="{{ route('user.dashboard') }}" class="me-4">

                    <i class="fa fa-home"></i>
                    Dashboard

                </a>

                <a href="{{ route('user.books.index') }}" class="me-4">

                    <i class="fa fa-book"></i>
                    Books

                </a>

                <a href="{{ route('user.history') }}" class="me-4">

                    <i class="fa fa-clock-rotate-left"></i>
                    History

                </a>
                <a href="{{ route('user.cart.index') }}" class="me-4">

                    <i class="fa fa-cart-shopping"></i>
                    Cart

                </a>
                <!-- LOGOUT -->

                <form action="{{ route('logout') }}" method="POST">

                    @csrf

                    <button type="submit" class="btn btn-danger btn-sm">

                        <i class="fa fa-right-from-bracket"></i>
                        Logout

                    </button>

                </form>

            </div>

        </div>

    </nav>

    <!-- CONTENT -->

    <div class="content-wrapper container">

        @yield('content')

    </div>

    <!-- BOOTSTRAP -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
