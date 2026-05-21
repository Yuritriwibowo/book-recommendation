<!DOCTYPE html>
<html>
<head>

    <title>Admin Login</title>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <style>

        body{
            background:#0f172a;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:Arial, Helvetica, sans-serif;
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

        .login-header h2{
            font-weight:bold;
        }

        .login-body{
            padding:30px;
            background:white;
        }

        .btn-login{
            background:#1e293b;
            color:white;
            border:none;
            padding:10px;
            border-radius:10px;
        }

        .btn-login:hover{
            background:#334155;
            color:white;
        }

    </style>

</head>

<body>

<div class="card shadow-lg login-card">

    <!-- HEADER -->

    <div class="login-header">

        <h2>
            BOOK STORE
        </h2>

        <p class="mb-0">
            Admin Login System
        </p>

    </div>

    <!-- BODY -->

    <div class="login-body">

        @if(session('status'))

        <div class="alert alert-success">

            {{ session('status') }}

        </div>

        @endif

        @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

        @endif

        <form method="POST"
              action="{{ route('login') }}">

            @csrf

            <!-- EMAIL -->

            <div class="mb-3">

                <label class="form-label">

                    Email

                </label>

                <input type="email"
                       name="email"
                       class="form-control"
                       required>

            </div>

            <!-- PASSWORD -->

            <div class="mb-3">

                <label class="form-label">

                    Password

                </label>

                <input type="password"
                       name="password"
                       class="form-control"
                       required>

            </div>

            <!-- REMEMBER -->

            <div class="mb-3 form-check">

                <input type="checkbox"
                       class="form-check-input"
                       name="remember">

                <label class="form-check-label">

                    Remember Me

                </label>

            </div>

            <!-- BUTTON -->

            <button type="submit"
                    class="btn btn-login w-100">

                <i class="fa fa-right-to-bracket"></i>

                Login

            </button>

        </form>

    </div>

</div>

</body>
</html>