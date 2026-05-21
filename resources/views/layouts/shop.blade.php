<!DOCTYPE html>
<html>
<head>
    <title>Book Store</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, Helvetica, sans-serif;
        }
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
        .hero-card {
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,.12);
            background: white;
        }
        .book-card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .book-card:hover {
            transform: translateY(-5px);
        }
        .login-box a.btn {
            min-width: 160px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('books.index') }}">BOOK STORE</a>
        <div class="d-flex align-items-center ms-auto gap-3">
            <a href="{{ route('books.index') }}">Books</a>
            <a href="{{ route('user.login') }}">Login</a>
            <a href="{{ route('user.register') }}">Register</a>
        </div>
    </div>
</nav>
<div class="container py-4">
    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
