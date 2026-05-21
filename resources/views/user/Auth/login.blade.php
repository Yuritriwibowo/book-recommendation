<!DOCTYPE html>
<html>
<head>

    <title>User Login</title>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body{
            background:#0f172a;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-card{
            width:420px;
            border:none;
            border-radius:20px;
            overflow:hidden;
        }

        .login-header{
            background:#1e293b;
            color:white;
            padding:30px;
            text-align:center;
        }

        .login-body{
            padding:30px;
            background:white;
        }

        .btn-login{
            background:#2563eb;
            color:white;
        }

        .btn-login:hover{
            background:#1d4ed8;
            color:white;
        }

    </style>

</head>

<body>

<div class="card shadow-lg login-card">

    <div class="login-header">

        <h2>BOOK STORE</h2>

        <p class="mb-0">
            User Login
        </p>

    </div>

    <div class="login-body">

        <form method="POST"
              action="{{ route('user.login.store') }}">

            @csrf

            <div class="mb-3">

                <label>Email</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label>Password</label>

                <input type="password"
                       name="password"
                       class="form-control"
                       required>

            </div>

            <button type="submit"
                    class="btn btn-login w-100">

                Login

            </button>

        </form>

        <div class="text-center mt-3">

            <a href="{{ route('user.register') }}">

                Register Account

            </a>

        </div>

    </div>

</div>

</body>
</html>