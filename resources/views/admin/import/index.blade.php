@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- ========================================================= --}}
    {{-- HERO DASHBOARD --}}
    {{-- ========================================================= --}}

    <div class="card border-0 shadow-lg mb-4 overflow-hidden">

        <div class="card-body p-5 text-white"
            style="background: linear-gradient(135deg,#0d6efd,#4f46e5);">

            <div class="row align-items-center">

                <div class="col-lg-8">

                    <h1 class="fw-bold mb-3">
                        <i class="fas fa-database me-2"></i>
                        Dataset Management
                    </h1>

                    <p class="lead mb-0">
                        Halaman ini digunakan untuk mengelola dan mengimpor dataset
                        yang digunakan oleh sistem rekomendasi buku. Informasi jumlah
                        data akan diperbarui secara otomatis sesuai isi database.
                    </p>

                </div>

                <div class="col-lg-4 text-center">

                    <i class="fas fa-server"
                        style="font-size:90px;opacity:.25;"></i>

                </div>

            </div>

        </div>

    </div>

    {{-- ========================================================= --}}
    {{-- SUCCESS --}}
    {{-- ========================================================= --}}

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show shadow-sm">

            <i class="fas fa-check-circle me-2"></i>

            {{ session('success') }}

            <button class="btn-close"
                data-bs-dismiss="alert"></button>

        </div>

    @endif

    {{-- ========================================================= --}}
    {{-- ERROR --}}
    {{-- ========================================================= --}}

    @if($errors->any())

        <div class="alert alert-danger alert-dismissible fade show shadow-sm">

            <strong>

                <i class="fas fa-exclamation-circle me-2"></i>

                Terjadi Kesalahan

            </strong>

            <hr>

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

            <button class="btn-close"
                data-bs-dismiss="alert"></button>

        </div>

    @endif

    {{-- ========================================================= --}}
    {{-- SUMMARY CARD --}}
    {{-- ========================================================= --}}

    <div class="row g-4 mb-5">

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-lg h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">

                                Total Books

                            </small>

                            <h2 class="fw-bold text-primary mt-2">

                                {{ number_format($totalBooks) }}

                            </h2>

                        </div>

                        <div>

                            <i class="fas fa-book text-primary"
                                style="font-size:45px;"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-lg h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">

                                Total Users

                            </small>

                            <h2 class="fw-bold text-success mt-2">

                                {{ number_format($totalUsers) }}

                            </h2>

                        </div>

                        <div>

                            <i class="fas fa-users text-success"
                                style="font-size:45px;"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-lg h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">

                                Total Ratings

                            </small>

                            <h2 class="fw-bold text-warning mt-2">

                                {{ number_format($totalRatings) }}

                            </h2>

                        </div>

                        <div>

                            <i class="fas fa-star text-warning"
                                style="font-size:45px;"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-lg h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">

                                Total Dataset

                            </small>

                            <h2 class="fw-bold text-danger mt-2">

                                {{ number_format($totalDataset) }}

                            </h2>

                        </div>

                        <div>

                            <i class="fas fa-layer-group text-danger"
                                style="font-size:45px;"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- ========================================================= --}}
    {{-- DATABASE INFORMATION --}}
    {{-- ========================================================= --}}

    

    {{-- BAGIAN 2 DIMULAI DARI SINI --}}

    {{-- ========================================================= --}}
{{-- IMPORT DATASET --}}
{{-- ========================================================= --}}

<div class="row g-4 mb-5">

    {{-- ================= BOOKS ================= --}}

    <div class="col-lg-4">

        <div class="card border-0 shadow-lg h-100">

            <div class="card-body p-4">

                <div class="text-center mb-4">

                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center"
                        style="width:90px;height:90px;">

                        <i class="fas fa-book text-primary"
                            style="font-size:40px;"></i>

                    </div>

                </div>

                <h4 class="fw-bold text-center text-primary">

                    Books Dataset

                </h4>

                <p class="text-center text-muted mb-3">

                    Total Dataset Buku

                </p>

                <h2 class="text-center fw-bold text-primary mb-4">

                    {{ number_format($totalBooks) }}

                </h2>

                <form action="{{ route('admin.import.books') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <div class="mb-3">

                        <input type="file"
                            class="form-control"
                            name="file"
                            accept=".csv"
                            required>

                    </div>

                    <button class="btn btn-primary w-100">

                        <i class="fas fa-upload me-2"></i>

                        Import Books

                    </button>

                </form>

            </div>

        </div>

    </div>

    {{-- ================= USERS ================= --}}

    <div class="col-lg-4">

        <div class="card border-0 shadow-lg h-100">

            <div class="card-body p-4">

                <div class="text-center mb-4">

                    <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center"
                        style="width:90px;height:90px;">

                        <i class="fas fa-users text-success"
                            style="font-size:40px;"></i>

                    </div>

                </div>

                <h4 class="fw-bold text-center text-success">

                    Users Dataset

                </h4>

                <p class="text-center text-muted mb-3">

                    Total Dataset Pengguna

                </p>

                <h2 class="text-center fw-bold text-success mb-4">

                    {{ number_format($totalUsers) }}

                </h2>

                <form action="{{ route('admin.import.users') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <div class="mb-3">

                        <input type="file"
                            class="form-control"
                            name="file"
                            accept=".csv"
                            required>

                    </div>

                    <button class="btn btn-success w-100">

                        <i class="fas fa-upload me-2"></i>

                        Import Users

                    </button>

                </form>

            </div>

        </div>

    </div>

    {{-- ================= RATINGS ================= --}}

    <div class="col-lg-4">

        <div class="card border-0 shadow-lg h-100">

            <div class="card-body p-4">

                <div class="text-center mb-4">

                    <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex align-items-center justify-content-center"
                        style="width:90px;height:90px;">

                        <i class="fas fa-star text-warning"
                            style="font-size:40px;"></i>

                    </div>

                </div>

                <h4 class="fw-bold text-center text-warning">

                    Ratings Dataset

                </h4>

                <p class="text-center text-muted mb-3">

                    Total Dataset Rating

                </p>

                <h2 class="text-center fw-bold text-warning mb-4">

                    {{ number_format($totalRatings) }}

                </h2>

                <form action="{{ route('admin.import.ratings') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <div class="mb-3">

                        <input type="file"
                            class="form-control"
                            name="file"
                            accept=".csv"
                            required>

                    </div>

                    <button class="btn btn-warning w-100 text-white">

                        <i class="fas fa-upload me-2"></i>

                        Import Ratings

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

{{-- BAGIAN 3 DIMULAI DARI SINI --}}

{{-- ========================================================= --}}
{{-- DATASET STATUS --}}
{{-- ========================================================= --}}

<div class="card border-0 shadow-lg mb-5">

    <div class="card-header bg-success text-white">

        <h4 class="mb-0">

            <i class="fas fa-check-circle me-2"></i>

            Dataset Status

        </h4>

    </div>

    <div class="card-body">

        <div class="row text-center">

            <div class="col-md-4">

                <div class="p-3">

                    <i class="fas fa-book fa-3x text-primary mb-3"></i>

                    <h5>Books Dataset</h5>

                    @if($totalBooks > 0)

                        <span class="badge bg-success px-4 py-2">

                            Ready

                        </span>

                    @else

                        <span class="badge bg-danger px-4 py-2">

                            Empty

                        </span>

                    @endif

                </div>

            </div>

            <div class="col-md-4">

                <div class="p-3">

                    <i class="fas fa-users fa-3x text-success mb-3"></i>

                    <h5>Users Dataset</h5>

                    @if($totalUsers > 0)

                        <span class="badge bg-success px-4 py-2">

                            Ready

                        </span>

                    @else

                        <span class="badge bg-danger px-4 py-2">

                            Empty

                        </span>

                    @endif

                </div>

            </div>

            <div class="col-md-4">

                <div class="p-3">

                    <i class="fas fa-star fa-3x text-warning mb-3"></i>

                    <h5>Ratings Dataset</h5>

                    @if($totalRatings > 0)

                        <span class="badge bg-success px-4 py-2">

                            Ready

                        </span>

                    @else

                        <span class="badge bg-danger px-4 py-2">

                            Empty

                        </span>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

{{-- ========================================================= --}}
{{-- DATABASE SUMMARY --}}
{{-- ========================================================= --}}

<div class="card border-0 shadow-lg mb-5">

    <div class="card-header bg-dark text-white">

        <h4 class="mb-0">

            <i class="fas fa-database me-2"></i>

            Database Summary

        </h4>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <thead class="table-light">

                    <tr>

                        <th width="45%">Informasi</th>

                        <th>Nilai</th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td>Total Books</td>

                        <td>{{ number_format($totalBooks) }}</td>

                    </tr>

                    <tr>

                        <td>Total Users</td>

                        <td>{{ number_format($totalUsers) }}</td>

                    </tr>

                    <tr>

                        <td>Total Ratings</td>

                        <td>{{ number_format($totalRatings) }}</td>

                    </tr>

                    <tr>

                        <td>Total Dataset</td>

                        <td>

                            <strong>

                                {{ number_format($totalDataset) }}

                            </strong>

                        </td>

                    </tr>

                    <tr>

                        <td>Status Database</td>

                        <td>

                            <span class="badge bg-success">

                                Active

                            </span>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

<style>

.card{

    border-radius:18px;

    transition:.3s;

}

.card:hover{

    transform:translateY(-6px);

    box-shadow:0 15px 35px rgba(0,0,0,.15)!important;

}

.card-header{

    border-radius:18px 18px 0 0!important;

}

.badge{

    font-size:14px;

}

</style>