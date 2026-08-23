<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Book Recommendation System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

    <style>

        body{

            min-height:100vh;

            display:flex;

            justify-content:center;

            align-items:center;

            background:linear-gradient(135deg,#1E3A8A,#2563EB);

        }

        .login-card{

            width:100%;

            max-width:360px;

            background:#ffffff;

            border-radius:18px;

            padding:28px;

            box-shadow:0 20px 45px rgba(0,0,0,.15);

        }

        .logo{

            width:60px;
            height:60px;

            margin:0 auto 18px;

            background:#2563EB;

            color:#fff;

            border-radius:50%;

            display:flex;

            justify-content:center;

            align-items:center;

            font-size:24px;

        }

        h2{

            text-align:center;

            font-size:32px;

            font-weight:700;

            color:#1E293B;

            margin-bottom:6px;

        }

        .subtitle{

            font-size:14px;

            margin-bottom:20px;

        }

        .form-control{

            height:42px;

            padding:8px 14px;

            border-radius:10px;

            font-size:14px;

        }

        .form-label{

            font-size:14px;

            font-weight:600;

        }

        .form-control:focus{

            border-color:#2563EB;

            box-shadow:0 0 0 .2rem rgba(37,99,235,.15);

        }

        .btn-login{

            width:100%;

            height:46px;

            border:none;

            border-radius:12px;

            background:#2563EB;

            color:#fff;

            font-weight:600;

        }

        .btn-login:hover{

            background:#1D4ED8;

            transform:translateY(-2px);

        }

        .footer{

            margin-top:16px;

            font-size:12px;

        }

    </style>

</head>

<body>

<div class="login-card">

    <div class="logo">

        <i class="fas fa-book"></i>

    </div>

    <h2>Administrator Login</h2>

    <p class="subtitle">

        Book Recommendation System

    </p>

    @if ($errors->any())

        <div class="alert alert-danger">

            {{ $errors->first() }}

        </div>

    @endif

    <form method="POST" action="{{ route('admin.login.store') }}">

        @csrf

        <div class="mb-3">

            <label class="form-label">

                Email

            </label>

            <input
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email') }}"
                required
                autofocus>

        </div>

        <div class="mb-4">

            <label class="form-label">

                Password

            </label>

            <input
                type="password"
                name="password"
                class="form-control"
                required>

        </div>

       <div class="text-center mt-4">

            <button
                type="submit"
                class="btn-login">

                <i class="fas fa-right-to-bracket me-2"></i>

                Login Administrator

            </button>

        </div>

    </form>

    

</div>

</body>

</html>