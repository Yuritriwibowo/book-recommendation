@extends('layouts.admin')

@section('title', 'Evaluasi Sistem')

@section('content')

<div class="container-fluid py-4">

    {{-- ========================================================= --}}
    {{-- HERO HEADER --}}
    {{-- ========================================================= --}}

    <div class="card shadow border-0 mb-4">

        <div class="card-body p-5">

            <div class="row align-items-center">

                <div class="col-lg-8">

                    <span class="badge bg-primary mb-3 px-3 py-2">
                        Dashboard Evaluasi
                    </span>

                    <h2 class="fw-bold mb-3">
                        <i class="fas fa-chart-line text-primary me-2"></i>
                        Evaluasi Sistem Rekomendasi Buku
                    </h2>

                    <p class="text-muted mb-4" style="text-align:justify; line-height:1.8;">

                        Halaman ini digunakan untuk mengevaluasi performa sistem
                        rekomendasi buku menggunakan metode
                        <strong>User-Based Collaborative Filtering</strong>
                        dengan algoritma
                        <strong>K-Nearest Neighbor (K=10)</strong>.
                        Evaluasi dilakukan menggunakan RMSE, MAE,
                        Precision, Recall, F1-Score,
                        Precision@10, Recall@10,
                        serta Confusion Matrix.

                    </p>

                    <div class="d-flex flex-wrap gap-2">

                        <form action="{{ route('admin.generateEvaluation') }}" method="POST">
                            @csrf
                            <button class="btn btn-primary">

                                <i class="fas fa-play me-2"></i>

                                Generate Evaluasi

                            </button>
                        </form>

                        <a href="{{ route('admin.exportEvaluasi') }}"
                           class="btn btn-success">

                            <i class="fas fa-file-excel me-2"></i>

                            Export Excel

                        </a>

                    </div>

                </div>

                <div class="col-lg-4 text-center">

                    <i class="fas fa-chart-pie text-primary"
                       style="font-size:120px;"></i>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- COLLAPSE : RINGKASAN EVALUASI --}}
    {{-- ========================================================= --}}

    <div class="card shadow border-0 mb-4">

        <div class="card-header bg-primary text-white">

            <div class="d-flex justify-content-between align-items-center">

                <h5 class="mb-0">

                    <i class="fas fa-chart-bar me-2"></i>

                    Ringkasan Evaluasi

                </h5>

                <button
                    class="btn btn-light btn-sm"
                    data-bs-toggle="collapse"
                    data-bs-target="#summaryCollapse">

                    <i class="fas fa-chevron-down"></i>

                </button>

            </div>

        </div>

        <div class="collapse show" id="summaryCollapse">

            <div class="card-body">

                <div class="row g-4">

                    <div class="col-lg-3 col-md-6">

                        <div class="card border-success shadow-sm">

                            <div class="card-body text-center">

                                <i class="fas fa-crosshairs fa-2x text-success mb-3"></i>

                                <h6>Precision</h6>

                                <h3 class="fw-bold text-success">

                                    {{ round($evaluation['precision']*100,2) }}%

                                </h3>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-3 col-md-6">

                        <div class="card border-primary shadow-sm">

                            <div class="card-body text-center">

                                <i class="fas fa-search fa-2x text-primary mb-3"></i>

                                <h6>Recall</h6>

                                <h3 class="fw-bold text-primary">

                                    {{ round($evaluation['recall']*100,2) }}%

                                </h3>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-3 col-md-6">

                        <div class="card border-warning shadow-sm">

                            <div class="card-body text-center">

                                <i class="fas fa-award fa-2x text-warning mb-3"></i>

                                <h6>F1-Score</h6>

                                <h3 class="fw-bold text-warning">

                                    {{ round($evaluation['f1_score']*100,2) }}%

                                </h3>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-3 col-md-6">

                        <div class="card border-danger shadow-sm">

                            <div class="card-body text-center">

                                <i class="fas fa-star fa-2x text-danger mb-3"></i>

                                <h6>Precision@10</h6>

                                <h3 class="fw-bold text-danger">

                                    {{ round($evaluation['precision_at_10']*100,2) }}%

                                </h3>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- ========================================================= --}}
{{-- COLLAPSE : VISUALISASI HASIL EVALUASI --}}
{{-- ========================================================= --}}

<div class="card shadow border-0 mb-4">

    <div class="card-header bg-success text-white">

        <div class="d-flex justify-content-between align-items-center">

            <h5 class="mb-0">

                <i class="fas fa-chart-column me-2"></i>

                Visualisasi Hasil Evaluasi

            </h5>

            <button
                class="btn btn-light btn-sm"
                data-bs-toggle="collapse"
                data-bs-target="#visualCollapse">

                <i class="fas fa-chevron-down"></i>

            </button>

        </div>

    </div>

    <div class="collapse" id="visualCollapse">

        <div class="card-body">

            <p class="text-muted mb-4" style="text-align:justify; line-height:1.8;">

                Visualisasi berikut digunakan untuk memperlihatkan hasil evaluasi
                sistem rekomendasi buku menggunakan metode
                <strong>User-Based Collaborative Filtering</strong>
                dengan algoritma
                <strong>K-Nearest Neighbor (K=10)</strong>.
                Grafik disajikan agar proses analisis performa sistem lebih mudah
                dipahami.

            </p>

            <div class="row">

                {{-- RMSE & MAE --}}
                <div class="col-lg-6 mb-4">

                    <div class="card border-danger shadow-sm h-100">

                        <div class="card-header bg-danger text-white">

                            <strong>
                                <i class="fas fa-bullseye me-2"></i>
                                Prediction Error
                            </strong>

                        </div>

                        <div class="card-body">

                            <div class="chart-container">

                                <canvas id="errorChart"></canvas>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Precision Recall F1 --}}
                <div class="col-lg-6 mb-4">

                    <div class="card border-primary shadow-sm h-100">

                        <div class="card-header bg-primary text-white">

                            <strong>

                                <i class="fas fa-chart-bar me-2"></i>

                                Classification Metrics

                            </strong>

                        </div>

                        <div class="card-body">

                            <div class="chart-container">

                                <canvas id="metricChart"></canvas>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="row">

                {{-- Precision@10 Recall@10 --}}
                <div class="col-lg-12">

                    <div class="card border-success shadow-sm">

                        <div class="card-header bg-success text-white">

                            <strong>

                                <i class="fas fa-ranking-star me-2"></i>

                                Top-10 Recommendation

                            </strong>

                        </div>

                        <div class="card-body">

                            <div class="chart-container-large">

                                <canvas id="topChart"></canvas>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="alert alert-info mt-4">

                <strong>

                    Keterangan

                </strong>

                <hr>

                <ul class="mb-0">

                    <li>
                        <strong>Prediction Error</strong>
                        memperlihatkan nilai RMSE dan MAE.
                        Semakin kecil nilainya maka semakin baik hasil prediksi.
                    </li>

                    <li>
                        <strong>Classification Metrics</strong>
                        menampilkan Precision, Recall, dan F1-Score.
                    </li>

                    <li>
                        <strong>Top-10 Recommendation</strong>
                        menunjukkan kualitas rekomendasi pada 10 buku terbaik.
                    </li>

                </ul>

            </div>

        </div>

    </div>

</div>

{{-- ========================================================= --}}
{{-- COLLAPSE : CONFUSION MATRIX --}}
{{-- ========================================================= --}}

<div class="card shadow border-0 mb-4">

    <div class="card-header bg-warning">

        <div class="d-flex justify-content-between align-items-center">

            <h5 class="mb-0 text-dark">

                <i class="fas fa-table me-2"></i>

                Confusion Matrix

            </h5>

            <button
                class="btn btn-light btn-sm"
                data-bs-toggle="collapse"
                data-bs-target="#matrixCollapse">

                <i class="fas fa-chevron-down"></i>

            </button>

        </div>

    </div>

    <div class="collapse" id="matrixCollapse">

        <div class="card-body">

            <p class="text-muted mb-4" style="text-align:justify; line-height:1.8;">

                Confusion Matrix digunakan untuk mengevaluasi kemampuan sistem
                dalam membedakan rekomendasi yang relevan dan tidak relevan.
                Dari matriks ini dihitung nilai Precision, Recall, dan F1-Score.

            </p>

            {{-- SUMMARY --}}
            <div class="row g-4 mb-4">

                <div class="col-lg-3 col-md-6">

                    <div class="card border-success shadow-sm h-100">

                        <div class="card-body text-center">

                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>

                            <h6>True Positive</h6>

                            <h2 class="fw-bold text-success">

                                {{ number_format($evaluation['tp']) }}

                            </h2>

                            <span class="badge bg-success">TP</span>

                        </div>

                    </div>

                </div>

                <div class="col-lg-3 col-md-6">

                    <div class="card border-danger shadow-sm h-100">

                        <div class="card-body text-center">

                            <i class="fas fa-times-circle fa-3x text-danger mb-3"></i>

                            <h6>False Positive</h6>

                            <h2 class="fw-bold text-danger">

                                {{ number_format($evaluation['fp']) }}

                            </h2>

                            <span class="badge bg-danger">FP</span>

                        </div>

                    </div>

                </div>

                <div class="col-lg-3 col-md-6">

                    <div class="card border-warning shadow-sm h-100">

                        <div class="card-body text-center">

                            <i class="fas fa-exclamation-circle fa-3x text-warning mb-3"></i>

                            <h6>False Negative</h6>

                            <h2 class="fw-bold text-warning">

                                {{ number_format($evaluation['fn']) }}

                            </h2>

                            <span class="badge bg-warning text-dark">FN</span>

                        </div>

                    </div>

                </div>

                <div class="col-lg-3 col-md-6">

                    <div class="card border-primary shadow-sm h-100">

                        <div class="card-body text-center">

                            <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>

                            <h6>True Negative</h6>

                            <h2 class="fw-bold text-primary">

                                {{ number_format($evaluation['tn']) }}

                            </h2>

                            <span class="badge bg-primary">TN</span>

                        </div>

                    </div>

                </div>

            </div>

            {{-- MATRIX --}}
            <div class="table-responsive mb-4">

                <table class="table table-bordered text-center align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th width="25%">Actual \\ Prediction</th>
                            <th class="bg-success">Positive</th>
                            <th class="bg-danger">Negative</th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <th class="table-success">

                                Actual Positive

                            </th>

                            <td class="table-success">

                                <h3 class="fw-bold">

                                    {{ number_format($evaluation['tp']) }}

                                </h3>

                                <small>True Positive</small>

                            </td>

                            <td class="table-warning">

                                <h3 class="fw-bold">

                                    {{ number_format($evaluation['fn']) }}

                                </h3>

                                <small>False Negative</small>

                            </td>

                        </tr>

                        <tr>

                            <th class="table-danger">

                                Actual Negative

                            </th>

                            <td class="table-danger">

                                <h3 class="fw-bold">

                                    {{ number_format($evaluation['fp']) }}

                                </h3>

                                <small>False Positive</small>

                            </td>

                            <td class="table-primary">

                                <h3 class="fw-bold">

                                    {{ number_format($evaluation['tn']) }}

                                </h3>

                                <small>True Negative</small>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

            {{-- INTERPRETASI --}}
            <div class="alert alert-light border">

                <h5 class="fw-bold mb-3">

                    <i class="fas fa-lightbulb text-warning me-2"></i>

                    Interpretasi Singkat

                </h5>

                <ul class="mb-0">

                    <li>
                        <strong>TP</strong> menunjukkan jumlah buku relevan
                        yang berhasil direkomendasikan sistem.
                    </li>

                    <li>
                        <strong>FP</strong> menunjukkan buku yang direkomendasikan
                        tetapi sebenarnya tidak relevan.
                    </li>

                    <li>
                        <strong>FN</strong> menunjukkan buku yang relevan
                        tetapi tidak berhasil direkomendasikan.
                    </li>

                    <li>
                        <strong>TN</strong> menunjukkan buku yang tidak relevan
                        dan berhasil tidak direkomendasikan oleh sistem.
                    </li>

                </ul>

            </div>

        </div>

    </div>

</div>

{{-- ========================================================= --}}
{{-- COLLAPSE : INTERPRETASI & KESIMPULAN --}}
{{-- ========================================================= --}}

<div class="card shadow border-0 mb-4">

    <div class="card-header bg-info text-white">

        <div class="d-flex justify-content-between align-items-center">

            <h5 class="mb-0">

                <i class="fas fa-book-open me-2"></i>

                Interpretasi & Kesimpulan Evaluasi

            </h5>

            <button
                class="btn btn-light btn-sm"
                data-bs-toggle="collapse"
                data-bs-target="#interpretasiCollapse">

                <i class="fas fa-chevron-down"></i>

            </button>

        </div>

    </div>

    <div class="collapse" id="interpretasiCollapse">

        <div class="card-body">

            <h4 class="fw-bold mb-4">

                <i class="fas fa-chart-line text-primary me-2"></i>

                Interpretasi Metrik Evaluasi

            </h4>

            <div class="table-responsive mb-5">

                <table class="table table-hover table-bordered align-middle">

                    <thead class="table-primary text-center">

                        <tr>

                            <th width="18%">Metrik</th>
                            <th width="15%">Nilai</th>
                            <th>Interpretasi</th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>
                            <td><strong>RMSE</strong></td>
                            <td>{{ number_format($evaluation['rmse'],4) }}</td>
                            <td>Semakin kecil nilai RMSE maka semakin kecil tingkat kesalahan prediksi rating yang dihasilkan sistem.</td>
                        </tr>

                        <tr>
                            <td><strong>MAE</strong></td>
                            <td>{{ number_format($evaluation['mae'],4) }}</td>
                            <td>Menunjukkan rata-rata selisih absolut antara rating aktual dan rating prediksi. Nilai yang lebih kecil menunjukkan prediksi lebih akurat.</td>
                        </tr>

                        <tr>
                            <td><strong>Precision</strong></td>
                            <td>{{ round($evaluation['precision']*100,2) }}%</td>
                            <td>Menunjukkan persentase buku yang direkomendasikan dan benar-benar relevan bagi pengguna.</td>
                        </tr>

                        <tr>
                            <td><strong>Recall</strong></td>
                            <td>{{ round($evaluation['recall']*100,2) }}%</td>
                            <td>Menunjukkan kemampuan sistem menemukan seluruh buku relevan yang seharusnya direkomendasikan.</td>
                        </tr>

                        <tr>
                            <td><strong>F1-Score</strong></td>
                            <td>{{ round($evaluation['f1_score']*100,2) }}%</td>
                            <td>Merupakan keseimbangan antara Precision dan Recall sehingga menggambarkan performa sistem secara keseluruhan.</td>
                        </tr>

                        <tr>
                            <td><strong>Precision@10</strong></td>
                            <td>{{ round($evaluation['precision_at_10']*100,2) }}%</td>
                            <td>Mengukur ketepatan rekomendasi pada 10 buku teratas yang diberikan sistem.</td>
                        </tr>

                        <tr>
                            <td><strong>Recall@10</strong></td>
                            <td>{{ round($evaluation['recall_at_10']*100,2) }}%</td>
                            <td>Mengukur kemampuan sistem menemukan buku relevan dalam daftar Top-10 Recommendation.</td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <div class="alert alert-success border-0 shadow-sm">

                <h4 class="fw-bold mb-3">

                    <i class="fas fa-circle-check me-2"></i>

                    Kesimpulan Evaluasi Sistem

                </h4>

                <p style="text-align:justify; line-height:1.9;">

                    Berdasarkan hasil evaluasi yang diperoleh,
                    sistem rekomendasi buku menggunakan metode
                    <strong>User-Based Collaborative Filtering</strong>
                    dengan algoritma
                    <strong>K-Nearest Neighbor (K = 10)</strong>
                    mampu menghasilkan rekomendasi yang sesuai
                    dengan preferensi pengguna.

                </p>

                <p style="text-align:justify; line-height:1.9;">

                    Nilai RMSE dan MAE digunakan untuk mengukur
                    tingkat kesalahan prediksi rating,
                    sedangkan Precision, Recall,
                    F1-Score, Precision@10,
                    dan Recall@10 menunjukkan kualitas
                    rekomendasi yang diberikan kepada pengguna.

                </p>

                <hr>

                <div class="row text-center">

                    <div class="col-md-3">

                        <h6 class="text-muted">

                            RMSE

                        </h6>

                        <h4 class="fw-bold text-danger">

                            {{ number_format($evaluation['rmse'],4) }}

                        </h4>

                    </div>

                    <div class="col-md-3">

                        <h6 class="text-muted">

                            MAE

                        </h6>

                        <h4 class="fw-bold text-warning">

                            {{ number_format($evaluation['mae'],4) }}

                        </h4>

                    </div>

                    <div class="col-md-3">

                        <h6 class="text-muted">

                            F1-Score

                        </h6>

                        <h4 class="fw-bold text-primary">

                            {{ round($evaluation['f1_score']*100,2) }}%

                        </h4>

                    </div>

                    <div class="col-md-3">

                        <h6 class="text-muted">

                            Total Rating

                        </h6>

                        <h4 class="fw-bold text-success">

                            {{ number_format($evaluation['ratings']) }}

                        </h4>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</div>
{{-- End Container --}}

{{-- ========================================================= --}}
{{-- CSS --}}
{{-- ========================================================= --}}

<style>

.card{
    border-radius:15px;
}

.card-header{
    font-weight:600;
}

.table th{
    text-align:center;
    vertical-align:middle;
}

.table td{
    vertical-align:middle;
}

.chart-container{
    position:relative;
    height:320px;
}

.chart-container-large{
    position:relative;
    height:300px;
}

canvas{
    width:100% !important;
}

.btn-collapse{
    transition:.3s;
}

.rotate{
    transform:rotate(180deg);
}

</style>

{{-- ========================================================= --}}
{{-- CHART JS --}}
{{-- ========================================================= --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

document.addEventListener('DOMContentLoaded',function(){

    /* ============================================
       RMSE vs MAE
    ============================================ */

    new Chart(document.getElementById('errorChart'),{

        type:'bar',

        data:{

            labels:['RMSE','MAE'],

            datasets:[{

                label:'Prediction Error',

                data:[
                    {{ $evaluation['rmse'] }},
                    {{ $evaluation['mae'] }}
                ]

            }]

        },

        options:{

            indexAxis:'y',

            responsive:true,

            maintainAspectRatio:false

        }

    });

    /* ============================================
       Precision Recall F1
    ============================================ */

    new Chart(document.getElementById('metricChart'),{

        type:'bar',

        data:{

            labels:[
                'Precision',
                'Recall',
                'F1 Score'
            ],

            datasets:[{

                label:'Performance',

                data:[
                    {{ $evaluation['precision']*100 }},
                    {{ $evaluation['recall']*100 }},
                    {{ $evaluation['f1_score']*100 }}
                ]

            }]

        },

        options:{

            responsive:true,

            maintainAspectRatio:false,

            scales:{
                y:{
                    beginAtZero:true,
                    max:100
                }
            }

        }

    });

    /* ============================================
       TOP 10
    ============================================ */

    new Chart(document.getElementById('topChart'),{

        type:'bar',

        data:{

            labels:[
                'Precision@10',
                'Recall@10'
            ],

            datasets:[{

                label:'Top Recommendation',

                data:[
                    {{ $evaluation['precision_at_10']*100 }},
                    {{ $evaluation['recall_at_10']*100 }}
                ]

            }]

        },

        options:{

            responsive:true,

            maintainAspectRatio:false,

            scales:{
                y:{
                    beginAtZero:true,
                    max:100
                }
            }

        }

    });

});
</script>

{{-- ========================================================= --}}
{{-- ICON ANIMATION --}}
{{-- ========================================================= --}}

<script>

document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(btn=>{

    btn.addEventListener('click',function(){

        this.querySelector("i")?.classList.toggle("rotate");

    });

});

</script>

{{-- ========================================================= --}}
{{-- UI ENHANCEMENT --}}
{{-- ========================================================= --}}

<style>

body{
    background:#f8fafc;
}

/* Card */
.card{
    border:none;
    border-radius:18px;
    overflow:hidden;
    transition:.25s;
}

.card:hover{
    transform:translateY(-3px);
    box-shadow:0 .75rem 1.5rem rgba(0,0,0,.08)!important;
}

/* Header Collapse */
.card-header{
    padding:16px 22px;
}

.card-header button{
    transition:.3s;
}

.card-header button:hover{
    transform:scale(1.05);
}

/* Summary Card */
.card .card-body h3{
    font-weight:700;
}

/* Table */
.table thead th{
    text-align:center;
    vertical-align:middle;
}

.table tbody td{
    vertical-align:middle;
}

/* Badge */
.badge{
    border-radius:30px;
    padding:8px 15px;
}

/* Alert */
.alert{
    border-radius:15px;
}

/* Chart */
.chart-container{
    position:relative;
    height:320px;
}

.chart-container-large{
    position:relative;
    height:300px;
}

/* Scrollbar */
::-webkit-scrollbar{
    width:8px;
}

::-webkit-scrollbar-thumb{
    background:#b8c2cc;
    border-radius:10px;
}

::-webkit-scrollbar-thumb:hover{
    background:#8d99a6;
}

</style>

<script>

document.addEventListener('DOMContentLoaded', function(){

    /* ===========================
       ROTATE ICON COLLAPSE
    =========================== */

    document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(function(btn){

        const icon = btn.querySelector('i');

        if(!icon) return;

        btn.addEventListener('click',function(){

            setTimeout(function(){

                const target=document.querySelector(btn.dataset.bsTarget);

                if(target.classList.contains('show')){

                    icon.style.transform='rotate(180deg)';

                }else{

                    icon.style.transform='rotate(0deg)';

                }

            },200);

        });

    });

});
</script>

{{-- ========================================================= --}}
{{-- COLLAPSE : INFORMASI EVALUASI --}}
{{-- ========================================================= --}}

<div class="card shadow border-0 mb-4">

    <div class="card-header bg-dark text-white">

        <div class="d-flex justify-content-between align-items-center">

            <h5 class="mb-0">

                <i class="fas fa-circle-info me-2"></i>

                Informasi Evaluasi Sistem

            </h5>

            <button
                class="btn btn-light btn-sm btn-collapse"
                data-bs-toggle="collapse"
                data-bs-target="#infoCollapse">

                <i class="fas fa-chevron-down"></i>

            </button>

        </div>

    </div>

    <div class="collapse" id="infoCollapse">

        <div class="card-body">

            <div class="row">

                <div class="col-lg-6">

                    <table class="table table-bordered">

                        <tr>

                            <th width="45%">Metode</th>

                            <td>User-Based Collaborative Filtering</td>

                        </tr>

                        <tr>

                            <th>Algoritma</th>

                            <td>K-Nearest Neighbor (KNN)</td>

                        </tr>

                        <tr>

                            <th>Nilai K</th>

                            <td>10</td>

                        </tr>

                        <tr>

                            <th>Top Recommendation</th>

                            <td>10 Buku</td>

                        </tr>

                    </table>

                </div>

                <div class="col-lg-6">

                    <table class="table table-bordered">

                        <tr>

                            <th width="45%">Total Rating</th>

                            <td>{{ number_format($evaluation['ratings']) }}</td>

                        </tr>

                        <tr>

                            <th>RMSE</th>

                            <td>{{ number_format($evaluation['rmse'],4) }}</td>

                        </tr>

                        <tr>

                            <th>MAE</th>

                            <td>{{ number_format($evaluation['mae'],4) }}</td>

                        </tr>

                        <tr>

                            <th>F1 Score</th>

                            <td>{{ round($evaluation['f1_score']*100,2) }}%</td>

                        </tr>

                    </table>

                </div>

            </div>

            <div class="alert alert-secondary mt-3">

                <strong>Keterangan</strong>

                <hr>

                Halaman evaluasi ini digunakan untuk mengukur performa
                sistem rekomendasi buku menggunakan metode
                <strong>User-Based Collaborative Filtering</strong>
                dengan algoritma
                <strong>K-Nearest Neighbor (K=10)</strong>.
                Hasil evaluasi disajikan menggunakan metrik
                RMSE, MAE, Precision, Recall, F1-Score,
                Precision@10, Recall@10,
                serta Confusion Matrix.

            </div>

        </div>

    </div>

</div>

@endsection