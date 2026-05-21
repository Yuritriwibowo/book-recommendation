<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        body{
            background:#f4f6f9;
            overflow-x:hidden;
        }

        .sidebar{
            width:250px;
            height:100vh;
            background:#1e293b;
            position:fixed;
            left:0;
            top:0;
            color:white;
        }

        .sidebar-header{
            padding:20px;
            text-align:center;
            border-bottom:1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h4{
            margin:0;
            font-weight:bold;
        }

        .sidebar-menu{
            padding-top:10px;
        }

        .sidebar-menu a{
            color:white;
            text-decoration:none;
            display:block;
            padding:14px 20px;
            transition:0.3s;
        }

        .sidebar-menu a:hover{
            background:#334155;
        }

        .sidebar-menu i{
            width:25px;
        }

        .content{
            margin-left:250px;
            padding:20px;
        }

        .topbar{
            background:white;
            padding:15px 20px;
            border-radius:15px;
            margin-bottom:20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 2px 10px rgba(0,0,0,0.05);
        }

        .card-dashboard{
            border:none;
            border-radius:15px;
        }

        .logout-btn{
            border:none;
            background:#dc3545;
            color:white;
            padding:8px 15px;
            border-radius:10px;
        }

        .logout-btn:hover{
            background:#bb2d3b;
        }

    </style>

</head>

<body>

<div class="sidebar">

    <div class="sidebar-header">

        <h4>BOOK ADMIN</h4>

        <small>
            Recommendation System
        </small>

    </div>

    <div class="sidebar-menu">

        <a href="{{ route('admin.dashboard') }}">

            <i class="fa fa-home"></i>
            Dashboard

        </a>

        <a href="{{ route('admin.books.index') }}">

            <i class="fa fa-book"></i>
            Books

        </a>

        <a href="{{ route('admin.users.index') }}">

            <i class="fa fa-users"></i>
            Users

        </a>

        <a href="{{ route('admin.transactions.index') }}">

            <i class="fa fa-cart-shopping"></i>
            Transactions

        </a>
        <a href="{{ route('admin.import.index') }}">

            <i class="fa fa-upload"></i>
            Import Dataset

        </a>
    </div>

</div>

<div class="content">

    <div class="topbar">

        <div>

            <h5 class="mb-0">
                Welcome,
                {{ auth()->user()->name }}
            </h5>

        </div>

        <div>

            <form method="POST"
                action="{{ route('logout') }}">

                @csrf

                <button type="submit"
                    class="logout-btn">

                    <i class="fa fa-sign-out-alt"></i>
                    Logout

                </button>

            </form>

        </div>

    </div>

    @yield('content')

</div>

</body>
</html>