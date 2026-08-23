<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login | BookStore</title>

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

body{

    min-height:100vh;

    overflow:hidden;

    background:#0f172a;

}

:root{

    --primary:#2563eb;

    --primary2:#3b82f6;

    --white:#ffffff;

    --text:#334155;

    --gray:#64748b;

    --border:#dbe4ef;

}

/* ===============================
   BACKGROUND
================================ */

body{

    background:
    linear-gradient(rgba(15,23,42,.82),
    rgba(15,23,42,.82)),
    url('https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1800&q=80');

    background-size:cover;

    background-position:center;

    background-repeat:no-repeat;

    display:flex;

    justify-content:center;

    align-items:center;

}

/* ===============================
   CONTAINER
================================ */

.login-container{

    width:650px;

    max-width:78%;

    min-height:410px;

    display:grid;

    grid-template-columns:40% 60%;

    border-radius:18px;

    overflow:hidden;

    background:rgba(255,255,255,.12);

    backdrop-filter:blur(15px);

    box-shadow:0 15px 35px rgba(0,0,0,.35);

}

/* ===============================
   LEFT
================================ */

.left-side{

    background:
    linear-gradient(
        135deg,
        #2563eb,
        #3b82f6,
        #60a5fa
    );

    color:white;

    padding:25px;

    display:flex;

    flex-direction:column;

    justify-content:center;

}

.logo{

    width:48px;

    height:48px;

    font-size:18px;

    margin-bottom:12px;

}

.left-side h1{

    font-size:24px;

    font-weight:700;

    margin-bottom:10px;

}

.left-side p{

    font-size:12px;

    line-height:1.6;

    margin-bottom:18px;

}

.feature{

    display:flex;

    align-items:center;

    gap:15px;

    margin-bottom:8px;

    font-size:11px;

}

.feature i{

    color:#FFD54A;

    font-size:12px;

}

/* ===============================
   RIGHT
================================ */

.right-side{

    background:white;

    display:flex;

    align-items:center;

    justify-content:center;

    padding:22px 28px;

}

.login-box{

    width:100%;

    max-width:430px;

}

.login-box h2{

    color:#0F172A;

    font-size:20px;

    font-weight:700;

}

.login-box p{

    color:var(--gray);

    margin-top:10px;

    margin-bottom:35px;

}

.alert{

    border-radius:14px;

    margin-bottom:25px;

}

/* =====================================
   FORM
===================================== */

.form-group{

    margin-bottom:22px;

}

.form-group label{

    display:block;

    margin-bottom:5px;

    font-size:12px;

    font-weight:600;

    color:#334155;

}

.input-group-custom{

    width:100%;

    height:38px;

    display:flex;

    align-items:center;

    border:1px solid #dbe4ef;

    border-radius:10px;

    overflow:hidden;

    background:#fff;

    transition:.3s;

}

.input-group-custom:focus-within{

    border-color:#2563eb;

    box-shadow:
    0 0 0 4px rgba(37,99,235,.12);

}

.input-group-custom span{

    width:42px;

    text-align:center;

    color:#64748b;

    font-size:14px;

}

.input-group-custom input{

    flex:1;

    border:none;

    outline:none;

    height:100%;

    padding:0 8px;

    font-size:12px;

    background:transparent;

}

.input-group-custom input::placeholder{

    color:#94a3b8;

}

.toggle-password{

    width:55px;

    height:100%;

    border:none;

    background:transparent;

    cursor:pointer;

    color:#64748b;

    transition:.3s;

}

.toggle-password:hover{

    color:#2563eb;

}

/* =====================================
   OPTIONS
===================================== */

.login-option{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:28px;

}

.form-check-label{

    color:#475569;

    font-size:14px;

}

.forgot-password{

    color:#2563eb;

    font-size:14px;

    text-decoration:none;

    transition:.3s;

}

.forgot-password:hover{

    color:#1d4ed8;

}

/* =====================================
   BUTTON
===================================== */

.btn-login{

    width:100%;

    height:38px;

    border:none;

    border-radius:10px;

    background:
    linear-gradient(
        135deg,
        #2563eb,
        #3b82f6
    );

    color:white;

    font-size:13px;

    font-weight:600;

    transition:.35s;

}

.btn-login:hover{

    transform:translateY(-3px);

    box-shadow:
    0 18px 35px rgba(37,99,235,.35);

}

/* =====================================
   DIVIDER
===================================== */

.divider{

    position:relative;

    text-align:center;

    margin:12px 0;

}

.divider::before{

    content:"";

    position:absolute;

    top:50%;

    left:0;

    width:100%;

    height:1px;

    background:#e2e8f0;

}

.divider span{

    position:relative;

    padding:0 18px;

    background:white;

    color:#64748b;

    font-size:11px;

}

/* =====================================
   BOTTOM LINK
===================================== */

.bottom-link{

    text-align:center;
       font-size:11px;

}

.bottom-link p{

    color:#64748b;

    margin-bottom:18px;

    font-size:15px;

}

.bottom-link a{

    color:#2563eb;

    font-weight:600;

    text-decoration:none;

    transition:.3s;

}

.bottom-link a:hover{

    color:#1d4ed8;

}

.back-home{

    display:inline-flex;

    align-items:center;

    gap:10px;

    margin-top:8px;

    color:#2563eb;

    font-weight:600;

    transition:.3s;

}

.back-home:hover{

    transform:translateX(-4px);

}

/* =====================================
   ANIMATION
===================================== */

.login-box{

    animation:fadeUp .8s ease;

}

.left-side{

    animation:slideLeft 1s ease;

}

@keyframes fadeUp{

    from{

        opacity:0;

        transform:translateY(35px);

    }

    to{

        opacity:1;

        transform:translateY(0);

    }

}

@keyframes slideLeft{

    from{

        opacity:0;

        transform:translateX(-40px);

    }

    to{

        opacity:1;

        transform:translateX(0);

    }

}

/* =====================================
   RESPONSIVE
===================================== */

@media(max-width:992px){

.login-container{

    grid-template-columns:1fr;

}

.left-side{

    display:none;

}

.right-side{

    padding:45px 28px;

}

.login-box{

    max-width:100%;

}

}

@media(max-width:576px){

body{

    padding:18px;

}

.login-container{

    min-height:auto;

    border-radius:20px;

}

.right-side{

    padding:30px 20px;

}

.login-box h2{

    font-size:28px;

}

.btn-login{

    height:52px;

}

}

/* =====================================
   SCROLLBAR
===================================== */

::-webkit-scrollbar{

    width:8px;

}

::-webkit-scrollbar-thumb{

    background:#3b82f6;

    border-radius:20px;

}

::-webkit-scrollbar-track{

    background:#e2e8f0;

}

</style>

</head>

<body>

<div class="login-container">

    <!-- LEFT SIDE -->

    <div class="left-side">

        <div class="logo">

            <i class="fas fa-book-open"></i>

        </div>

        <h1>BookStore</h1>

        <p>

            Temukan ribuan buku terbaik dengan sistem rekomendasi
            berbasis <strong>User-Based Collaborative Filtering</strong>
            dan <strong>K-Nearest Neighbor</strong> yang membantu
            menemukan bacaan sesuai minatmu.

        </p>

        <div class="feature">

            <i class="fas fa-circle-check"></i>

            <span>Rekomendasi Buku Cerdas</span>

        </div>

        <div class="feature">

            <i class="fas fa-circle-check"></i>

            <span>Ribuan Koleksi Buku</span>

        </div>

        <div class="feature">

            <i class="fas fa-circle-check"></i>

            <span>Belanja Aman & Mudah</span>

        </div>

    </div>

    <!-- RIGHT SIDE -->

    <div class="right-side">

        <div class="login-box">

            <h2>Selamat Datang 👋</h2>

            

                        @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('user.login.store') }}" method="POST">

                @csrf

                <div class="form-group">

                    <label>Email</label>

                    <div class="input-group-custom">

                        <span>
                            <i class="fas fa-envelope"></i>
                        </span>

                        <input
                            type="email"
                            name="email"
                            placeholder="Masukkan Email"
                            value="{{ old('email') }}"
                            required>

                    </div>

                </div>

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
                            placeholder="Masukkan Password"
                            required>

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword">

                            <i class="fas fa-eye"></i>

                        </button>

                    </div>

                </div>

                <div class="login-option">

                    <div class="form-check">

                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="remember">

                        <label
                            class="form-check-label"
                            for="remember">

                            Remember Me

                        </label>

                    </div>

                </div>

                <button
                    class="btn-login"
                    type="submit">

                    <i class="fas fa-right-to-bracket me-2"></i>

                    Login

                </button>

            </form>

            <div class="divider">

                <span>ATAU</span>

            </div>

            <div class="bottom-link">

                <p>

                    Belum punya akun?

                    <a href="{{ route('user.register') }}">

                        Daftar Sekarang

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

const password =
document.getElementById("password");

const toggle =
document.getElementById("togglePassword");

toggle.addEventListener("click",function(){

    if(password.type==="password"){

        password.type="text";

        this.innerHTML=
        '<i class="fas fa-eye-slash"></i>';

    }else{

        password.type="password";

        this.innerHTML=
        '<i class="fas fa-eye"></i>';

    }

});

window.onload=function(){

    document.querySelector(".login-container")
    .style.opacity="1";

};

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>