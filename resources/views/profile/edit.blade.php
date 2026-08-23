@extends('layouts.user')

@section('content')

<div class="profile-page">

    {{-- =========================================
         PROFILE HEADER
    ========================================== --}}

    <div class="profile-hero">

        <div class="profile-hero-content">

            <div class="profile-user-icon">

                <i class="fa-solid fa-user"></i>

            </div>

            <div class="profile-user-info">

                <span class="welcome-text">
                    Selamat datang
                </span>

                <h1>
                    {{ auth()->user()->name }}
                </h1>

                <p>
                    Kelola informasi profil, keamanan akun,
                    dan pengaturan akun Anda.
                </p>

            </div>

        </div>


        <div class="profile-stats">

            <div class="profile-stat">

                <i class="fa-solid fa-calendar-days"></i>

                <div>

                    <small>
                        Member Since
                    </small>

                    <strong>
                        {{ auth()->user()->created_at
                            ? auth()->user()->created_at->format('d M Y')
                            : '-' }}
                    </strong>

                </div>

            </div>


            <div class="profile-stat">

                <i class="fa-solid fa-envelope"></i>

                <div>

                    <small>
                        Email
                    </small>

                    <strong>
                        {{ auth()->user()->email }}
                    </strong>

                </div>

            </div>


            <div class="profile-stat">

                <i class="fa-solid fa-shield-halved"></i>

                <div>

                    <small>
                        Role
                    </small>

                    <strong>
                        {{ ucfirst(auth()->user()->role ?? 'User') }}
                    </strong>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================
         PROFILE CONTENT
    ========================================== --}}

    <div class="profile-layout">


        {{-- =====================================
             SIDEBAR
        ====================================== --}}

        <div class="profile-sidebar">

            <div class="sidebar-title">
                MENU PROFILE
            </div>


            <a href="#profile-information"
               class="profile-menu active">

                <div class="menu-icon blue">

                    <i class="fa-solid fa-user"></i>

                </div>

                <div>

                    <strong>
                        Informasi Profil
                    </strong>

                    <span>
                        Perbarui informasi akun
                    </span>

                </div>

            </a>


            <a href="#profile-password"
               class="profile-menu">

                <div class="menu-icon yellow">

                    <i class="fa-solid fa-lock"></i>

                </div>

                <div>

                    <strong>
                        Ubah Password
                    </strong>

                    <span>
                        Ganti password akun
                    </span>

                </div>

            </a>


            <a href="#profile-delete"
               class="profile-menu delete-menu">

                <div class="menu-icon red">

                    <i class="fa-solid fa-trash"></i>

                </div>

                <div>

                    <strong>
                        Hapus Akun
                    </strong>

                    <span>
                        Hapus akun secara permanen
                    </span>

                </div>

            </a>

        </div>


        {{-- =====================================
             MAIN CONTENT
        ====================================== --}}

        <div class="profile-main">


            {{-- =================================
                 INFORMASI PROFIL
            ================================== --}}

            <section id="profile-information"
                     class="profile-card">

                <div class="profile-card-header">

                    <div class="card-header-icon blue">

                        <i class="fa-solid fa-user"></i>

                    </div>

                    <div>

                        <h3>
                            Informasi Profil
                        </h3>

                        <p>
                            Perbarui informasi nama dan email akun Anda.
                        </p>

                    </div>

                </div>


                <div class="profile-card-body">

                    @include(
                        'profile.partials.update-profile-information-form'
                    )

                </div>

            </section>



            {{-- =================================
                 PASSWORD
            ================================== --}}

            <section id="profile-password"
                     class="profile-card">

                <div class="profile-card-header">

                    <div class="card-header-icon yellow">

                        <i class="fa-solid fa-lock"></i>

                    </div>

                    <div>

                        <h3>
                            Ubah Password
                        </h3>

                        <p>
                            Pastikan password baru Anda aman dan mudah diingat.
                        </p>

                    </div>

                </div>


                <div class="profile-card-body">

                    @include(
                        'profile.partials.update-password-form'
                    )

                </div>

            </section>



            {{-- =================================
                 DELETE ACCOUNT
            ================================== --}}

            <section id="profile-delete"
                     class="profile-card delete-card">

                <div class="profile-card-header">

                    <div class="card-header-icon red">

                        <i class="fa-solid fa-trash"></i>

                    </div>

                    <div>

                        <h3 class="text-danger">
                            Hapus Akun
                        </h3>

                        <p>
                            Hapus akun Anda secara permanen.
                        </p>

                    </div>

                </div>


                <div class="profile-card-body">

                    @include(
                        'profile.partials.delete-user-form'
                    )

                </div>

            </section>


        </div>

    </div>

</div>


<style>

/* =====================================================
   PROFILE PAGE
===================================================== */

.profile-page{

    padding:10px 0 50px;

}


/* =====================================================
   HERO
===================================================== */

.profile-hero{

    background:
    linear-gradient(
        135deg,
        #2563EB 0%,
        #1D4ED8 55%,
        #3B82F6 100%
    );

    border-radius:26px;

    padding:38px 42px 25px;

    color:white;

    box-shadow:
    0 18px 45px rgba(37,99,235,.20);

    margin-bottom:25px;

    position:relative;

    overflow:hidden;

}

.profile-hero::after{

    content:"";

    position:absolute;

    width:300px;

    height:300px;

    border-radius:50%;

    background:rgba(255,255,255,.07);

    right:-100px;

    top:-160px;

}

.profile-hero-content{

    display:flex;

    align-items:center;

    gap:25px;

    position:relative;

    z-index:2;

}

.profile-user-icon{

    width:105px;

    height:105px;

    border-radius:50%;

    background:rgba(255,255,255,.16);

    border:3px solid rgba(255,255,255,.8);

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:40px;

    flex-shrink:0;

}

.profile-user-info .welcome-text{

    font-size:14px;

    opacity:.85;

}

.profile-user-info h1{

    margin:3px 0 5px;

    font-size:34px;

    font-weight:800;

}

.profile-user-info p{

    margin:0;

    font-size:14px;

    opacity:.9;

}


/* =====================================================
   STATS
===================================================== */

.profile-stats{

    margin-top:30px;

    padding-top:22px;

    border-top:1px solid rgba(255,255,255,.25);

    display:flex;

    position:relative;

    z-index:2;

}

.profile-stat{

    flex:1;

    display:flex;

    align-items:center;

    gap:13px;

    padding:0 25px;

    border-right:1px solid rgba(255,255,255,.22);

}

.profile-stat:first-child{

    padding-left:0;

}

.profile-stat:last-child{

    border-right:none;

}

.profile-stat > i{

    font-size:20px;

    opacity:.9;

}

.profile-stat small{

    display:block;

    font-size:11px;

    opacity:.75;

    margin-bottom:3px;

}

.profile-stat strong{

    display:block;

    font-size:13px;

    font-weight:600;

}


/* =====================================================
   LAYOUT
===================================================== */

.profile-layout{

    display:grid;

    grid-template-columns:270px 1fr;

    gap:25px;

    align-items:start;

}


/* =====================================================
   SIDEBAR
===================================================== */

.profile-sidebar{

    background:white;

    border-radius:20px;

    border:1px solid #E2E8F0;

    padding:18px 12px;

    box-shadow:
    0 10px 30px rgba(15,23,42,.05);

    position:sticky;

    top:100px;

}

.sidebar-title{

    font-size:11px;

    font-weight:700;

    color:#94A3B8;

    padding:5px 13px 15px;

    letter-spacing:.5px;

}

.profile-menu{

    display:flex;

    align-items:center;

    gap:12px;

    padding:14px 12px;

    border-radius:13px;

    color:#1E293B;

    margin-bottom:5px;

}

.profile-menu:hover{

    background:#F8FAFC;

    color:#2563EB;

}

.profile-menu.active{

    background:#EFF6FF;

    color:#2563EB;

    border-left:3px solid #2563EB;

}

.profile-menu > div:last-child{

    min-width:0;

}

.profile-menu strong{

    display:block;

    font-size:13px;

    margin-bottom:3px;

}

.profile-menu span{

    display:block;

    font-size:10px;

    color:#94A3B8;

}

.menu-icon{

    width:38px;

    height:38px;

    border-radius:10px;

    display:flex;

    align-items:center;

    justify-content:center;

    flex-shrink:0;

}

.menu-icon.blue{

    background:#DBEAFE;

    color:#2563EB;

}

.menu-icon.yellow{

    background:#FEF3C7;

    color:#F59E0B;

}

.menu-icon.red{

    background:#FEE2E2;

    color:#EF4444;

}

.delete-menu strong{

    color:#EF4444;

}


/* =====================================================
   MAIN
===================================================== */

.profile-main{

    display:flex;

    flex-direction:column;

    gap:25px;

}


/* =====================================================
   CARD
===================================================== */

.profile-card{

    background:white;

    border:1px solid #E2E8F0;

    border-radius:20px;

    overflow:hidden;

    box-shadow:
    0 10px 30px rgba(15,23,42,.05);

    scroll-margin-top:100px;

}

.profile-card-header{

    display:flex;

    align-items:center;

    gap:15px;

    padding:22px 25px;

    background:#FFFFFF;

    border-bottom:1px solid #E2E8F0;

}

.card-header-icon{

    width:45px;

    height:45px;

    border-radius:12px;

    display:flex;

    align-items:center;

    justify-content:center;

    flex-shrink:0;

}

.card-header-icon.blue{

    background:#DBEAFE;

    color:#2563EB;

}

.card-header-icon.yellow{

    background:#FEF3C7;

    color:#F59E0B;

}

.card-header-icon.red{

    background:#FEE2E2;

    color:#EF4444;

}

.profile-card-header h3{

    margin:0 0 3px;

    font-size:17px;

    font-weight:700;

}

.profile-card-header p{

    margin:0;

    font-size:11px;

    color:#64748B;

}

.profile-card-body{

    padding:30px;

}


/* =====================================================
   FORM
===================================================== */

.profile-card-body label{

    display:block;

    font-size:13px;

    font-weight:600;

    color:#334155;

    margin-bottom:7px;

}

.profile-card-body input{

    width:100%;

    border:1px solid #CBD5E1;

    border-radius:11px;

    padding:12px 14px;

    font-family:'Poppins',sans-serif;

    font-size:13px;

    background:white;

    outline:none;

}

.profile-card-body input:focus{

    border-color:#2563EB;

    box-shadow:
    0 0 0 3px rgba(37,99,235,.10);

}

.profile-card-body button{

    border-radius:10px;

    font-family:'Poppins',sans-serif;

    font-weight:600;

}


/* =====================================================
   STATUS
===================================================== */

.profile-status{

    margin-top:15px;

    padding:10px 14px;

    background:#DCFCE7;

    border:1px solid #BBF7D0;

    color:#15803D;

    border-radius:9px;

    font-size:12px;

}


/* =====================================================
   DELETE
===================================================== */

.delete-card{

    border-color:#FECACA;

}

.delete-warning{

    background:#FEF2F2;

    border:1px solid #FECACA;

    border-radius:11px;

    padding:15px;

    display:flex;

    align-items:flex-start;

    gap:12px;

    margin-bottom:20px;

}

.delete-warning i{

    color:#EF4444;

    font-size:18px;

    margin-top:2px;

}

.delete-warning strong{

    display:block;

    color:#DC2626;

    font-size:13px;

    margin-bottom:3px;

}

.delete-warning span{

    display:block;

    color:#B91C1C;

    font-size:11px;

}


/* =====================================================
   RESPONSIVE
===================================================== */

@media(max-width:991px){

    .profile-layout{

        grid-template-columns:1fr;

    }

    .profile-sidebar{

        position:static;

    }

    .profile-menu{

        display:inline-flex;

        width:32%;

        vertical-align:top;

    }

}

@media(max-width:768px){

    .profile-hero{

        padding:28px 22px;

    }

    .profile-hero-content{

        flex-direction:column;

        align-items:flex-start;

    }

    .profile-user-info h1{

        font-size:28px;

    }

    .profile-stats{

        flex-direction:column;

        gap:15px;

    }

    .profile-stat{

        border-right:none;

        padding:0;

    }

    .profile-menu{

        width:100%;

    }

    .profile-card-body{

        padding:22px;

    }

}

</style>


<script>

document.querySelectorAll('.profile-menu').forEach(function(menu){

    menu.addEventListener('click', function(){

        document.querySelectorAll('.profile-menu')
            .forEach(function(item){

                item.classList.remove('active');

            });

        this.classList.add('active');

    });

});

</script>

@endsection