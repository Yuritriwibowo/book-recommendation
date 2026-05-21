<!DOCTYPE html>
<html>
<head>

    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#0f172a;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .register-card{
            width:450px;
            border:none;
            border-radius:20px;
            overflow:hidden;
        }

        .register-header{
            background:#1e293b;
            color:white;
            padding:30px;
            text-align:center;
        }

        .register-body{
            background:white;
            padding:30px;
        }

    </style>

</head>

<body>

<div class="card shadow-lg register-card">

    <div class="register-header">

        <h2>REGISTER</h2>

    </div>

    <div class="register-body">

        <form method="POST" action="{{ route('register') }}">

            @csrf

            <div class="mb-3">

                <label>Name</label>

                <input type="text"
                    name="name"
                    class="form-control"
                    required>

            </div>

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

            <div class="mb-3">

                <label>Confirm Password</label>

                <input type="password"
                    name="password_confirmation"
                    class="form-control"
                    required>

            </div>

            <button class="btn btn-dark w-100">

                Register

            </button>

        </form>

    </div>

</div>

</body>
</html>