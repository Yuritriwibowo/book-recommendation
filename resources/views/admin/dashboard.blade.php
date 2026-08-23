@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">

                Dashboard Admin

            </h2>

            <p class="text-muted">

                Monitoring Sistem Rekomendasi Buku

            </p>

        </div>

        <div>

            <a href="{{ route('admin.evaluation') }}"
               class="btn btn-primary">

                <i class="fas fa-chart-line"></i>

                Evaluasi Sistem

            </a>

        </div>
        

    </div>

    {{-- Statistik --}}
    <div class="row g-4">

        <div class="col-lg-3">

            <div class="card shadow border-0 h-100">

                <div class="card-body text-center">

                    <i class="fas fa-book fa-3x text-primary mb-3"></i>

                    <h6 class="text-muted">

                        Total Buku

                    </h6>

                    <h2 class="fw-bold text-primary">

                        {{ number_format($totalBooks) }}

                    </h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="card shadow border-0 h-100">

                <div class="card-body text-center">

                    <i class="fas fa-users fa-3x text-success mb-3"></i>

                    <h6 class="text-muted">

                        Total User

                    </h6>

                    <h2 class="fw-bold text-success">

                        {{ number_format($totalUsers) }}

                    </h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="card shadow border-0 h-100">

                <div class="card-body text-center">

                    <i class="fas fa-shopping-cart fa-3x text-warning mb-3"></i>

                    <h6 class="text-muted">

                        Total Transaksi

                    </h6>

                    <h2 class="fw-bold text-warning">

                        {{ number_format($totalTransactions) }}

                    </h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="card shadow border-0 h-100">

                <div class="card-body text-center">

                    <i class="fas fa-money-bill-wave fa-3x text-danger mb-3"></i>

                    <h6 class="text-muted">

                        Total Penjualan

                    </h6>

                    <h2 class="fw-bold text-danger">

                        Rp {{ number_format($totalSales,0,',','.') }}

                    </h2>

                </div>

            </div>

        </div>

    </div>

    {{-- Informasi Sistem --}}
    <div class="row mt-5">

        <div class="col-lg-12">

            <div class="card shadow border-0">

                <div class="card-body text-center p-5">

                    <i class="fas fa-book-reader fa-4x text-primary mb-4"></i>

                    <h3 class="fw-bold">

                        Sistem Rekomendasi Buku

                    </h3>

                    <p class="text-muted mt-3">

                        Sistem ini menggunakan algoritma
                        <strong>K-Nearest Neighbor (KNN)</strong>
                        dan
                        <strong>User-Based Collaborative Filtering</strong>
                        untuk menghasilkan
                        <strong>10 rekomendasi buku terbaik (Top-10 Recommendation)</strong>
                        berdasarkan histori penilaian (rating) pengguna.

                    </p>

                    <hr>

                    <div class="row mt-4">

                        <div class="col-md-4">

                            <i class="fas fa-database fa-2x text-primary mb-2"></i>

                            <h5>Dataset</h5>

                            <p class="text-muted">

                                Book-Crossing Dataset

                            </p>

                        </div>

                        <div class="col-md-4">

                            <i class="fas fa-brain fa-2x text-success mb-2"></i>

                            <h5>Algoritma</h5>

                            <p class="text-muted">

                                KNN + User-Based Collaborative Filtering

                            </p>

                        </div>

                        <div class="col-md-4">

                            <i class="fas fa-chart-bar fa-2x text-warning mb-2"></i>

                            <h5>Evaluasi</h5>

                            <p class="text-muted">

                               RMSE, MAE, Precision, Recall, F1-Score,
                                Precision@10, Recall@10,
                                dan Confusion Matrix

                            </p>

                        </div>

                    </div>

                    <div class="mt-4">

                        <a href="{{ route('admin.evaluation') }}"
                           class="btn btn-primary btn-lg">

                            <i class="fas fa-chart-line"></i>

                            Buka Halaman Evaluasi Sistem

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection