<!DOCTYPE html>
<html>

<head>

    <title>User Register</title>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0f172a;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-card {
            width: 450px;
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }

        .register-header {
            background: #1e293b;
            color: white;
            padding: 30px;
            text-align: center;
        }

        .register-body {
            padding: 30px;
            background: white;
        }

        .btn-register {
            background: #2563eb;
            color: white;
        }

        .btn-register:hover {
            background: #1d4ed8;
            color: white;
        }
    </style>

</head>

<body>

    <div class="card register-card shadow-lg">

        <div class="register-header">

            <h2>BOOK STORE </h2>

            <p class="mb-0">
                User Registration
            </p>

        </div>

        <div class="register-body">

            <form method="POST" action="{{ route('user.register.store') }}">

                @csrf

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Location</label>
                    <input type="text" name="location" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Age</label>
                    <input type="number" name="age" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-register w-100">

                    Register

                </button>

            </form>

            <div class="mt-3 text-center">

                <a href="{{ route('user.login') }}">

                    Already have account?

                </a>

            </div>

        </div>

    </div>

</body>

</html>
