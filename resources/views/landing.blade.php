<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Store Landing</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-g6ciIX+Y1B0RZs8MCBm2f1uJKLqowyFav8XT6kN6WEzP1XhIP8uo0LILo7q0D0vN" crossorigin="anonymous">
    <style>
        body { background: #0b1321; color: #f8f9fa; }
        .hero { min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .hero-card { max-width: 520px; width: 100%; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); backdrop-filter: blur(12px); }
        .hero-card .btn-outline-light { border-color: rgba(255,255,255,.4); }
        .hero-card h1 { font-weight: 700; }
        .hero-card p { color: #d8d8d8; }
    </style>
</head>
<body>
    <div class="hero">
        <div class="card hero-card p-5 shadow-lg">
            <div class="mb-4 text-center">
                <h1>BOOK STORE</h1>
                <p class="mb-0">Beli buku melalui akun user. Silakan daftar jika belum punya akun.</p>
            </div>

            <div class="d-grid gap-3">
                <a href="{{ route('user.register') }}" class="btn btn-primary btn-lg">Register sebagai User</a>
                <a href="{{ route('user.login') }}" class="btn btn-outline-light btn-lg">Login sebagai User</a>
                <a href="{{ route('login') }}" class="btn btn-link text-white">Login Admin</a>
            </div>
        </div>
    </div>
</body>
</html>
