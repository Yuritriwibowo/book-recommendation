<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Register | BookStore</title>

    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">

    <!-- Google Font -->

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

<style>

*{

    margin:0;

    padding:0;

    box-sizing:border-box;

    font-family:'Poppins',sans-serif;

}

:root{

    --primary:#2563EB;

    --primary-dark:#1D4ED8;

    --secondary:#60A5FA;

    --white:#FFFFFF;

    --text:#1E293B;

    --gray:#64748B;

    --border:#E2E8F0;

}

body{

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    background:
    linear-gradient(
        rgba(15,23,42,.82),
        rgba(15,23,42,.82)
    ),
    url('https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1800&q=80');

    background-size:cover;

    background-position:center;

    overflow:auto;

    padding:30px 0;

}

/* ===========================
   CONTAINER
=========================== */

.register-container{

    width:670px;

    max-width:82%;

    min-height:620px;

    display:grid;

    grid-template-columns:40% 60%;

    background:rgba(255,255,255,.10);

    backdrop-filter:blur(16px);

    border:1px solid rgba(255,255,255,.15);

    border-radius:18px;

    overflow:hidden;

    box-shadow:0 18px 40px rgba(0,0,0,.35);

}

/* ===========================
   LEFT SIDE
=========================== */

.left-side{

    background:
    linear-gradient(
        135deg,
        #2563EB,
        #3B82F6,
        #60A5FA
    );

    color:#fff;

    padding:28px;

    display:flex;

    flex-direction:column;

    justify-content:center;

}

.logo{

    width:50px;

    height:50px;

    border-radius:50%;

    background:rgba(255,255,255,.15);

    display:flex;

    justify-content:center;

    align-items:center;

    font-size:20px;

    margin-bottom:16px;

}

.left-side h1{

    font-size:28px;

    font-weight:700;

    margin-bottom:12px;

}

.left-side p{

    font-size:13px;

    line-height:1.7;

    color:rgba(255,255,255,.92);

    margin-bottom:20px;

}

.feature{

    display:flex;

    align-items:center;

    gap:10px;

    margin-bottom:10px;

    font-size:12px;

}

.feature i{

    color:#FFD54A;

}

/* ===========================
   RIGHT SIDE
=========================== */

.right-side{

    background:#FFFFFF;

    display:flex;

    justify-content:center;

    align-items:center;

    padding:25px 30px;

}

.register-box{

    width:100%;

    max-width:290px;

    margin:auto;

}

.register-box h2{

    font-size:22px;

    font-weight:700;

    color:#1E293B;

    margin-bottom:6px;

}

.register-box p{

    font-size:12px;

    color:#64748B;

    margin-bottom:20px;

    line-height:1.6;

}

/* ===========================
   ALERT
=========================== */

.alert{

    border-radius:10px;

    font-size:12px;

    margin-bottom:18px;

}

.alert ul{

    margin:0;

    padding-left:18px;

}

/* ===========================
   FORM
=========================== */

.form-group{

    margin-bottom:14px;

}

.form-group label{

    display:block;

    margin-bottom:6px;

    font-size:12px;

    font-weight:600;

    color:#334155;

}

.input-group-custom{

    width:100%;

    height:40px;

    display:flex;

    align-items:center;

    background:#fff;

    border:1px solid #E2E8F0;

    border-radius:10px;

    overflow:hidden;

    transition:.3s;

}

.input-group-custom:focus-within{

    border-color:#2563EB;

    box-shadow:0 0 0 3px rgba(37,99,235,.12);

}

.input-group-custom span{

    width:42px;

    text-align:center;

    color:#64748B;

    font-size:14px;

}

.input-group-custom input{

    flex:1;

    height:100%;

    border:none;

    outline:none;

    padding:0 10px;

    font-size:12px;

    background:transparent;

}

.input-group-custom input::placeholder{

    color:#94A3B8;

}

.toggle-password{

    width:42px;

    height:100%;

    border:none;

    background:transparent;

    color:#64748B;

    cursor:pointer;

    transition:.3s;

}

.toggle-password:hover{

    color:#2563EB;

}

/* ===========================
   BUTTON
=========================== */

.btn-register{

    width:100%;

    height:42px;

    border:none;

    border-radius:10px;

    background:linear-gradient(
        135deg,
        #2563EB,
        #3B82F6
    );

    color:#fff;

    font-size:13px;

    font-weight:600;

    transition:.3s;

}

.btn-register:hover{

    transform:translateY(-2px);

    box-shadow:0 12px 25px rgba(37,99,235,.30);

}

/* ===========================
   DIVIDER
=========================== */

.divider{

    position:relative;

    text-align:center;

    margin:18px 0;

}

.divider::before{

    content:"";

    position:absolute;

    top:50%;

    left:0;

    width:100%;

    height:1px;

    background:#E2E8F0;

}

.divider span{

    position:relative;

    background:#fff;

    padding:0 12px;

    font-size:11px;

    color:#64748B;

}

/* ===========================
   LINK
=========================== */

.bottom-link{

    text-align:center;

    margin-top:15px;

}

.bottom-link p{

    font-size:12px;

    color:#64748B;

    margin-bottom:10px;

}

.bottom-link a{

    color:#2563EB;

    text-decoration:none;

    font-weight:600;

    transition:.3s;

}

.bottom-link a:hover{

    color:#1D4ED8;

}

.back-home{

    display:inline-flex;

    align-items:center;

    gap:8px;

    margin-top:6px;

    font-size:12px;

    text-decoration:none;

}

/* ===========================
   ANIMATION
=========================== */

.register-container{

    animation:fadeUp .7s ease;

}

.left-side{

    animation:slideLeft .8s ease;

}

@keyframes fadeUp{

    from{

        opacity:0;

        transform:translateY(25px);

    }

    to{

        opacity:1;

        transform:translateY(0);

    }

}

@keyframes slideLeft{

    from{

        opacity:0;

        transform:translateX(-30px);

    }

    to{

        opacity:1;

        transform:translateX(0);

    }

}

/* ===========================
   RESPONSIVE
=========================== */

@media(max-width:768px){

.register-container{

    width:95%;

    grid-template-columns:1fr;

}

.left-side{

    display:none;

}

.right-side{

    padding:30px 24px;

}

.register-box{

    max-width:100%;

}

}

</style>

</head>

<body>

<div class="register-container">

    <!-- LEFT -->

    <div class="left-side">

        <div class="logo">

            <i class="fas fa-book-open"></i>

        </div>

        <h1>BookStore</h1>

        <p>

            Bergabunglah dengan BookStore untuk mendapatkan
            rekomendasi buku yang dipersonalisasi berdasarkan
            preferensi dan riwayat pembacaan Anda.

        </p>

        <div class="feature">

            <i class="fas fa-circle-check"></i>

            <span>Rekomendasi Buku Cerdas</span>

        </div>

        <div class="feature">

            <i class="fas fa-circle-check"></i>

            <span>Koleksi Ribuan Buku</span>

        </div>

        <div class="feature">

            <i class="fas fa-circle-check"></i>

            <span>Belanja Aman & Mudah</span>

        </div>

    </div>

    <!-- RIGHT -->

    <div class="right-side">

        <div class="register-box">

            <h2>Buat Akun Baru 📚</h2>

            <p>

                Lengkapi data di bawah ini untuk mulai
                menikmati layanan BookStore.

            </p>

            @if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

@if($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<form action="{{ route('user.register.store') }}" method="POST">

    @csrf

    <!-- ===========================
         NAMA LENGKAP
    ============================ -->

    <div class="form-group">

        <label>Nama Lengkap</label>

        <div class="input-group-custom">

            <span>

                <i class="fas fa-user"></i>

            </span>

            <input
                type="text"
                name="name"
                placeholder="Masukkan nama lengkap"
                value="{{ old('name') }}"
                required>

        </div>

    </div>

    <!-- ===========================
         EMAIL
    ============================ -->

    <div class="form-group">

        <label>Email</label>

        <div class="input-group-custom">

            <span>

                <i class="fas fa-envelope"></i>

            </span>

            <input
                type="email"
                name="email"
                placeholder="Masukkan email"
                value="{{ old('email') }}"
                required>

        </div>

    </div>

    <!-- ===========================
         LOKASI
    ============================ -->

    <div class="form-group">

        <label>Lokasi</label>

        <div class="input-group-custom">

            <span>

                <i class="fas fa-location-dot"></i>

            </span>

            <input
                type="text"
                name="location"
                placeholder="Masukkan lokasi"
                value="{{ old('location') }}"
                required>

        </div>

    </div>
        <!-- ===========================
         UMUR
    ============================ -->

    <div class="form-group">

        <label>Umur</label>

        <div class="input-group-custom">

            <span>

                <i class="fas fa-cake-candles"></i>

            </span>

            <input
                type="number"
                name="age"
                min="1"
                max="100"
                placeholder="Masukkan umur"
                value="{{ old('age') }}"
                required>

        </div>

    </div>

    <!-- ===========================
         PASSWORD
    ============================ -->

    <div class="form-group">

        <label>Password</label>

        <div class="input-group-custom">

            <span>

                <i class="fas fa-lock"></i>

            </span>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password"
                required>

            <button
                type="button"
                class="toggle-password"
                id="togglePassword">

                <i class="fas fa-eye"></i>

            </button>

        </div>

    </div>

    <!-- ===========================
         KONFIRMASI PASSWORD
    ============================ -->

    <div class="form-group">

        <label>Konfirmasi Password</label>

        <div class="input-group-custom">

            <span>

                <i class="fas fa-lock"></i>

            </span>

            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Ulangi password"
                required>

        </div>

    </div>

    <button
        type="submit"
        class="btn-register">

        <i class="fas fa-user-plus me-2"></i>

        Daftar Sekarang

    </button>

</form>

<div class="divider">

    <span>ATAU</span>

</div>

<div class="bottom-link">

    <p>

        Sudah punya akun?

        <a href="{{ route('user.login') }}">

            Login

        </a>

    </p>

    <a
        href="{{ route('books.index') }}"
        class="back-home">

        <i class="fas fa-arrow-left"></i>

        Kembali ke Book Store

    </a>

</div>

        </div>

    </div>

</div>

<script>

document.addEventListener("DOMContentLoaded",function(){

    const nameInput=document.querySelector("input[name='name']");

    if(nameInput){

        nameInput.focus();

    }

    const password=document.getElementById("password");

    const confirmPassword=document.getElementById("password_confirmation");

    const toggle=document.getElementById("togglePassword");

    toggle.addEventListener("click",function(){

        const type=password.type==="password"
            ?"text"
            :"password";

        password.type=type;

        confirmPassword.type=type;

        this.innerHTML=
            type==="password"
            ?'<i class="fas fa-eye"></i>'
            :'<i class="fas fa-eye-slash"></i>';

    });

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>