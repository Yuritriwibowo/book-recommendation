@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold">

                    Dashboard Admin

                </h2>

                <p class="text-muted">

                    Monitoring Sistem Rekomendasi Buku

                </p>

            </div>

        </div>

        {{-- STATISTIK UTAMA --}}
        <div class="row g-4 mb-4">

            <div class="col-lg-3">

                <div class="card h-100 border-0 shadow">

                    <div class="card-body">

                        <h6 class="text-muted">

                            Total Books

                        </h6>

                        <h2 class="fw-bold text-primary">

                            {{ number_format($totalBooks) }}

                        </h2>

                    </div>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="card h-100 border-0 shadow">

                    <div class="card-body">

                        <h6 class="text-muted">

                            Total Users

                        </h6>

                        <h2 class="fw-bold text-success">

                            {{ number_format($totalUsers) }}

                        </h2>

                    </div>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="card h-100 border-0 shadow">

                    <div class="card-body">

                        <h6 class="text-muted">

                            Transactions

                        </h6>

                        <h2 class="fw-bold text-warning">

                            {{ number_format($totalTransactions) }}

                        </h2>

                    </div>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="card h-100 border-0 shadow">

                    <div class="card-body">

                        <h6 class="text-muted">

                            Total Sales

                        </h6>

                        <h2 class="fw-bold text-danger">

                            Rp {{ number_format($totalSales, 0, ',', '.') }}

                        </h2>

                    </div>

                </div>

            </div>

        </div>

        {{-- EVALUASI SISTEM --}}
        <h4 class="fw-bold mb-3">Evaluasi Sistem Rekomendasi (Global)</h4>
        <div class="mb-3">
            <a href="{{ route('admin.exportEvaluasi') }}" class="btn btn-success">
                <i class="fas fa-file-excel"></i> Export Hasil Evaluasi
            </a>
        </div>

        {{-- PREDICTION ACCURACY METRICS --}}
        <div class="row g-4 mb-4">

            <div class="col-lg-3">
                <div class="card border-success shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="text-muted">RMSE</h6>
                        <h2 class="text-success fw-bold">{{ $evaluation['rmse'] ?? 0 }}</h2>
                        <small>Semakin kecil semakin baik</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="card border-primary shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="text-muted">MAE</h6>
                        <h2 class="text-primary fw-bold">{{ $evaluation['mae'] ?? 0 }}</h2>
                        <small>Error rata-rata</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="card border-info shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="text-muted">F1 Score</h6>
                        <h2 class="text-info fw-bold">{{ round(($evaluation['f1_score'] ?? 0) * 100, 2) }}%</h2>
                        <small>Harmonic mean precision & recall</small>
                    </div>
                </div>
            </div>

        </div>

        {{-- CLASSIFICATION METRICS --}}
        <div class="row g-4 mb-4">

            <div class="col-lg-3">
                <div class="card border-warning shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="text-muted">Precision</h6>
                        <h2 class="text-warning fw-bold">{{ round(($evaluation['precision'] ?? 0) * 100, 2) }}%</h2>
                        <small>Books relevant dari rekomendasi</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="card border-danger shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="text-muted">Recall</h6>
                        <h2 class="text-danger fw-bold">{{ round(($evaluation['recall'] ?? 0) * 100, 2) }}%</h2>
                        <small>Books relevant yang ditemukan</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="card border-warning shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="text-muted">Precision@10</h6>
                        <h2 class="text-warning fw-bold">{{ round(($evaluation['precision_at_10'] ?? 0) * 100, 2) }}%</h2>
                        <small>Precision dalam top-10</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="card border-danger shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="text-muted">Recall@10</h6>
                        <h2 class="text-danger fw-bold">{{ round(($evaluation['recall_at_10'] ?? 0) * 100, 2) }}%</h2>
                        <small>Recall dalam top-10</small>
                    </div>
                </div>
            </div>

        </div>

        {{-- DATASET INFO --}}
        <div class="card border-0 shadow">

            <div class="card-header bg-dark text-white">

                Informasi Dataset & Evaluasi

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-4">

                        <h6>Total User Rating</h6>

                        <h3>

                            {{ number_format($evaluation['ratings'] ?? 0) }}

                        </h3>

                    </div>

                    <div class="col-md-4">

                        <h6>User Aktif</h6>

                        <h3>

                            {{ number_format($evaluation['users'] ?? 0) }}

                        </h3>

                    </div>

                    <div class="col-md-4">

                        <h6>Buku Dalam Dataset</h6>

                        <h3>

                            {{ number_format($evaluation['books'] ?? 0) }}

                        </h3>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
