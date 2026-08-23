<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>BOOK ADMIN</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{

            background:#f4f7fb;

            font-family:'Segoe UI',sans-serif;

            overflow-x:hidden;

        }

        /* ========================================= */

        /* SIDEBAR */

        /* ========================================= */

        .sidebar{

            position:fixed;

            left:0;

            top:0;

            width:270px;

            height:100vh;

            background:linear-gradient(180deg,#16213e,#0f172a);

            color:#fff;

            display:flex;

            flex-direction:column;

            z-index:999;

            box-shadow:8px 0 25px rgba(0,0,0,.12);

        }

        .sidebar-header{

            padding:30px 25px;

            border-bottom:1px solid rgba(255,255,255,.08);

        }

        .sidebar-header h2{

            font-size:30px;

            font-weight:700;

            margin-bottom:3px;

            letter-spacing:.5px;

        }

        .sidebar-header small{

            color:#cbd5e1;

            font-size:14px;

        }

        /* ========================================= */

        /* MENU */

        /* ========================================= */

        .sidebar-menu{

            padding:18px;

            flex:1;

        }

        .sidebar-menu a{

            display:flex;

            align-items:center;

            gap:15px;

            text-decoration:none;

            color:#dbe4f0;

            padding:14px 18px;

            margin-bottom:8px;

            border-radius:14px;

            transition:.3s;

            font-size:15px;

            font-weight:600;

        }

        .sidebar-menu a i{

            width:24px;

            text-align:center;

            font-size:18px;

        }

        .sidebar-menu a:hover{

            background:rgba(255,255,255,.10);

            color:white;

            transform:translateX(5px);

        }

        .sidebar-menu a.active{

            background:linear-gradient(90deg,#2563eb,#3b82f6);

            color:white;

            box-shadow:0 10px 20px rgba(37,99,235,.30);

        }

        /* ========================================= */

        /* FOOTER SIDEBAR */

        /* ========================================= */

        .sidebar-footer{

            padding:20px;

            border-top:1px solid rgba(255,255,255,.08);

        }

        .admin-card{

            display:flex;

            align-items:center;

            gap:15px;

        }

        .admin-avatar{

            width:50px;

            height:50px;

            border-radius:50%;

            background:#2563eb;

            display:flex;

            align-items:center;

            justify-content:center;

            font-size:22px;

        }

        .admin-name{

            font-weight:600;

            font-size:15px;

        }

        .admin-status{

            color:#4ade80;

            font-size:13px;

        }

        /* ========================================= */

        /* CONTENT */

        /* ========================================= */

        .content{

            margin-left:270px;

            padding:30px;

        }

    </style>
<link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
</head>

<body>

<!-- ======================================== -->

<!-- SIDEBAR -->

<!-- ======================================== -->

<div class="sidebar">

    <div class="sidebar-header">

        <h2>

            BOOK ADMIN

        </h2>

        <small>

            Recommendation System

        </small>

    </div>

    <div class="sidebar-menu">

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

            <i class="fas fa-house"></i>

            Dashboard

        </a>

        <a href="{{ route('admin.books.index') }}"
           class="{{ request()->routeIs('admin.books.*') ? 'active' : '' }}">

            <i class="fas fa-book"></i>

            Books

        </a>

        <a href="{{ route('admin.users.index') }}"
           class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">

            <i class="fas fa-users"></i>

            Users

        </a>

        <a href="{{ route('admin.transactions.index') }}"
           class="{{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">

            <i class="fas fa-cart-shopping"></i>

            Transactions

        </a>

        <a href="{{ route('admin.import.index') }}"
           class="{{ request()->routeIs('admin.import.*') ? 'active' : '' }}">

            <i class="fas fa-file-import"></i>

            Dataset Management

        </a>

        <a href="{{ route('admin.evaluation') }}"
           class="{{ request()->routeIs('admin.evaluation') ? 'active' : '' }}">

            <i class="fas fa-chart-line"></i>

            Evaluasi Sistem

        </a>

        <a href="{{ route('admin.calculation') }}"
           class="{{ request()->routeIs('admin.calculation') ? 'active' : '' }}">

            <i class="fas fa-calculator"></i>

            Perhitungan KNN + CF

        </a>

    </div>

    <div class="sidebar-footer">

        <div class="admin-card">

            <div class="admin-avatar">

                <i class="fas fa-user"></i>

            </div>

            <div>

                <div class="admin-name">

                    {{ auth()->user()->name }}

                </div>

                <div class="admin-status">

                    ● Administrator

                </div>

            </div>

        </div>

    </div>

</div>

<!-- ======================================== -->

<!-- CONTENT -->

<!-- ======================================== -->

<div class="content">

{{-- BAGIAN 2 DIMULAI DARI SINI --}}

<!-- ======================================== -->
<!-- TOPBAR -->
<!-- ======================================== -->

<div class="card border-0 shadow-sm mb-4">

    <div class="card-body py-3 px-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap">

            <div>

                <h3 class="fw-bold mb-1">

                    Welcome,
                    {{ auth()->user()->name }}

                    👋

                </h3>

                <p class="text-muted mb-0">

                    Selamat datang di halaman Administrator
                    Book Recommendation System

                </p>

            </div>

            <div class="text-end">

                <div class="mb-2">

                    <span class="badge bg-primary fs-6 px-3 py-2">

                        <i class="fas fa-calendar-days me-2"></i>

                        {{ now()->translatedFormat('d F Y') }}

                    </span>

                </div>

                <form action="{{ route('admin.logout') }}"
                    method="POST">

                    @csrf

                    <button type="submit"
                        class="btn btn-danger rounded-pill px-4">

                        <i class="fas fa-right-from-bracket me-2"></i>

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- ======================================== -->
<!-- PAGE CONTENT -->
<!-- ======================================== -->

@yield('content')

</div>

{{-- BAGIAN 3 DIMULAI DARI SINI --}}

<style>

/* ========================================================= */
/* SCROLLBAR SIDEBAR */
/* ========================================================= */

.sidebar-menu{

    overflow-y:auto;

    scrollbar-width:thin;

    scrollbar-color:#475569 transparent;

}

.sidebar-menu::-webkit-scrollbar{

    width:6px;

}

.sidebar-menu::-webkit-scrollbar-track{

    background:transparent;

}

.sidebar-menu::-webkit-scrollbar-thumb{

    background:#475569;

    border-radius:20px;

}

.sidebar-menu::-webkit-scrollbar-thumb:hover{

    background:#64748b;

}

/* ========================================================= */
/* CARD ANIMATION */
/* ========================================================= */

.card{

    transition:.3s;

    border-radius:18px;

}

.card:hover{

    transform:translateY(-4px);

    box-shadow:0 15px 35px rgba(0,0,0,.10)!important;

}

/* ========================================================= */
/* BUTTON */
/* ========================================================= */

.btn{

    border-radius:12px;

    transition:.25s;

}

.btn:hover{

    transform:translateY(-2px);

}

/* ========================================================= */
/* CONTENT ANIMATION */
/* ========================================================= */

.content{

    animation:fadeIn .4s ease;

}

@keyframes fadeIn{

    from{

        opacity:0;

        transform:translateY(15px);

    }

    to{

        opacity:1;

        transform:none;

    }

}

/* ========================================================= */
/* RESPONSIVE */
/* ========================================================= */

@media(max-width:992px){

    .sidebar{

        width:80px;

    }

    .sidebar-header h2,

    .sidebar-header small,

    .sidebar-menu span,

    .admin-name,

    .admin-status{

        display:none;

    }

    .sidebar-menu a{

        justify-content:center;

        padding:15px;

    }

    .sidebar-menu a i{

        margin:0;

        width:auto;

        font-size:20px;

    }

    .content{

        margin-left:80px;

        padding:20px;

    }

}

@media(max-width:768px){

    .content{

        margin-left:0;

        padding:15px;

    }

    .sidebar{

        position:relative;

        width:100%;

        height:auto;

    }

}

/* ========================================================= */
/* TABLE */
/* ========================================================= */

.table{

    border-radius:12px;

    overflow:hidden;

}

.table thead{

    background:#2563eb;

    color:white;

}

/* ========================================================= */
/* ALERT */
/* ========================================================= */

.alert{

    border:none;

    border-radius:14px;

}

/* ========================================================= */
/* BADGE */
/* ========================================================= */

.badge{

    border-radius:30px;

    padding:8px 14px;

    font-weight:500;

}

</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
</body>

</html>