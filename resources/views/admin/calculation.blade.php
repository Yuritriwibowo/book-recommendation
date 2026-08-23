@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h4 class="mb-0">

                Perhitungan KNN + Collaborative Filtering

            </h4>

        </div>

        <div class="card-body">

            <form method="POST"
                  action="{{ route('admin.calculation.calculate') }}">

                @csrf

                <div class="row">

                    <div class="col-md-8">

                        <label class="fw-bold">

                            Pilih User

                        </label>

                       <select
                            id="userSelect"
                            name="user_id"
                            class="form-select"
                            required>

                            <option value="">
                                Cari User 
                            </option>

                            @foreach($users as $user)

                                <option
                                    value="{{ $user->id }}"
                                    @selected(isset($selectedUser) && $selectedUser==$user->id)>

                                    {{ $user->id }} - {{ $user->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-4 d-flex align-items-end">

                        <button
                            class="btn btn-primary w-100">

                            <i class="fas fa-calculator"></i>

                            Hitung

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    @if($result)

{{-- ========================================= --}}
{{-- INFORMASI USER --}}
{{-- ========================================= --}}

<div class="card shadow mt-4">

    <div class="card-header bg-primary text-white">

        <i class="fas fa-user"></i>

        Informasi Perhitungan

    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-lg-12">

                <table class="table table-borderless">

                    <tbody>

                        <tr>

                            <th width="280">

                                User ID

                            </th>

                            <td width="20">

                                :

                            </td>

                            <td>

                                <span class="badge bg-primary fs-6">

                                    {{ $selectedUser }}

                                </span>

                            </td>

                        </tr>

                        

                        <tr>

                            <th>

                                Nilai K

                            </th>

                            <td>

                                :

                            </td>

                            <td>

                                {{ count($result['neighbors']) }}

                                Neighbor

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Metode

                            </th>

                            <td>

                                :

                            </td>

                            <td>

                                <span class="badge bg-success">

                                    User-Based Collaborative Filtering

                                </span>

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Similarity

                            </th>

                            <td>

                                :

                            </td>

                            <td>

                                <span class="badge bg-info text-dark">

                                    Cosine Similarity

                                </span>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


{{-- ========================================= --}}
{{-- KNN --}}
{{-- ========================================= --}}

<div class="card shadow mt-4 border-0">

    <div class="card-header bg-success text-white">

        <h5 class="mb-0">

            <i class="fas fa-users me-2"></i>

            Tahap 1 
            Pencarian K-Nearest Neighbor Menggunakan Cosine Similarity

        </h5>

    </div>

    <div class="card-body">

        {{-- PENJELASAN --}}

        <div class="card border-0 bg-light mb-4">

            <div class="card-body">

                <h6 class="fw-bold text-success">

                    Tujuan Tahap 1

                </h6>

                <p class="mb-2">

                    Pada tahap ini sistem mencari pengguna (<strong>neighbor</strong>)
                    yang memiliki pola pemberian rating paling mirip dengan
                    <strong>User {{ $selectedUser }}</strong>
                    menggunakan metode
                    <strong>Cosine Similarity</strong>.

                </p>

                <p class="mb-2">

                    Sebanyak
                    <span class="badge bg-success">

                        {{ count($result['neighbors']) }} Neighbor

                    </span>

                    dengan nilai similarity tertinggi dipilih sebagai dasar
                    dalam proses prediksi rating pada tahap berikutnya.

                </p>

                <div class="border-start border-4 border-success ps-3 mt-3">

                    <small class="text-muted">

                        Semakin besar nilai <strong>Cosine Similarity</strong>,
                        semakin tinggi tingkat kemiripan preferensi antara user
                        aktif dengan neighbor sehingga kontribusinya terhadap
                        prediksi rating menjadi lebih besar.

                    </small>

                </div>

            </div>

        </div>


        {{-- TABEL --}}

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-success text-center">

                    <tr>

                        <th width="70">

                            No

                        </th>

                        <th>

                            User Neighbor

                        </th>

                        <th>

                            Cosine Similarity

                        </th>

                        <th>

                            Rating yang Sama

                        </th>

                        <th width="140">

                            Status

                        </th>

                    </tr>

                </thead>

                <tbody>

                @foreach($result['neighbors'] as $i=>$n)

                    <tr>

                        <td class="text-center">

                            {{ $i+1 }}

                        </td>

                        <td>

                            <strong>

                                {{ $n['user_id'] }}

                            </strong>

                        </td>

                        <td>

                            <strong>

                                {{ number_format($n['similarity'],6) }}

                            </strong>

                            <br>

                            <small class="text-muted">

                                ({{ number_format($n['similarity']*100,2) }}%)

                            </small>

                        </td>

                        <td>

                            <span class="badge bg-secondary">

                                {{ $n['common_books'] }}

                                Rating Sama

                            </span>

                        </td>

                        <td class="text-center">

                            @if($n['passed'])

                                <span class="badge bg-success px-3 py-2">

                                    <i class="fas fa-check-circle"></i>

                                    Digunakan

                                </span>

                            @else

                                <span class="badge bg-secondary px-3 py-2">

                                    Tidak Digunakan

                                </span>

                            @endif

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

{{-- ========================================================= --}}
{{-- TAHAP 2 - CONTRIBUTION --}}
{{-- ========================================================= --}}

@if(isset($result['contributions']) && count($result['contributions']) > 0)

<div class="card shadow mt-5 border-0">

    <div class="card-header bg-primary text-white">

        <h5 class="mb-0">

            <i class="fas fa-calculator me-2"></i>

            Tahap 2 - Perhitungan Contribution

        </h5>

    </div>

    <div class="card-body">

        {{-- PENJELASAN --}}

        <div class="card bg-light border-0 mb-4">

            <div class="card-body">

                <h6 class="fw-bold text-primary">

                    Tujuan Tahap 2

                </h6>

                <p class="mb-2">

                    Setelah memperoleh neighbor dengan tingkat kemiripan
                    tertinggi, sistem menghitung kontribusi masing-masing
                    neighbor terhadap buku yang belum pernah diberi rating
                    oleh user aktif.

                </p>

                <p class="mb-2">

                    Contribution diperoleh dari hasil perkalian antara

                    <strong>

                        Cosine Similarity

                    </strong>

                    dengan

                    <strong>

                        Normalized Rating

                    </strong>

                    (rating neighbor dikurangi rata-rata rating neighbor).

                </p>

                <div class="alert alert-primary mt-3 mb-0">

                    <strong>

                        Rumus Contribution

                    </strong>

                    <br><br>

                    <h5 class="text-center">

                        Contribution =
                        Similarity ×
                        (Rating − Mean Rating)

                    </h5>

                </div>

            </div>

        </div>


        {{-- TABEL --}}

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-primary text-center">

                <tr>

                    <th>No</th>

                    <th>Neighbor</th>

                    <th>Book</th>

                    <th>Similarity</th>

                    <th>Rating</th>

                    <th>Mean Rating</th>

                    <th>Normalized Rating</th>

                    <th>Contribution</th>

                </tr>

                </thead>

                <tbody>

                @foreach(array_slice($result['contributions'],0,20) as $i=>$c)

                <tr>

                    <td class="text-center">

                        {{ $i+1 }}

                    </td>

                    <td>

                        {{ $c['neighbor'] }}

                    </td>

                    <td>

                        {{ $c['book_id'] }}

                    </td>

                    <td>

                        <strong>

                            {{ number_format($c['similarity'],6) }}

                        </strong>

                        <br>

                        <small class="text-muted">

                            ({{ number_format($c['similarity']*100,2) }}%)

                        </small>

                    </td>

                    <td>

                        {{ $c['rating'] }}

                    </td>

                    <td>

                        {{ number_format($c['mean'],2) }}

                    </td>

                    <td>

                        @if($c['normalized'] >= 0)

                            <span class="badge bg-success">

                                {{ number_format($c['normalized'],2) }}

                            </span>

                        @else

                            <span class="badge bg-danger">

                                {{ number_format($c['normalized'],2) }}

                            </span>

                        @endif

                    </td>

                    <td>

                        @if($c['contribution'] >= 0)

                            <span class="badge bg-primary">

                                + {{ number_format($c['contribution'],6) }}

                            </span>

                        @else

                            <span class="badge bg-danger">

                                {{ number_format($c['contribution'],6) }}

                            </span>

                        @endif

                    </td>

                </tr>

                @endforeach

                </tbody>

            </table>

        </div>


        {{-- KETERANGAN --}}

        <div class="alert alert-secondary mt-3">

            <i class="fas fa-info-circle"></i>

            Menampilkan

            <strong>

                {{ min(20,count($result['contributions'])) }}

            </strong>

            data pertama dari total

            <strong>

                {{ count($result['contributions']) }}

            </strong>

            proses perhitungan Contribution.

        </div>


        {{-- RINGKASAN --}}

        <div class="row mt-4">

            <div class="col-md-4">

                <div class="card border-success shadow-sm">

                    <div class="card-body text-center">

                        <h6 class="text-success">

                            Contribution Positif

                        </h6>

                        <h3>

                            {{ collect($result['contributions'])->where('contribution','>',0)->count() }}

                        </h3>

                        <small>

                            Meningkatkan Prediksi Rating

                        </small>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-danger shadow-sm">

                    <div class="card-body text-center">

                        <h6 class="text-danger">

                            Contribution Negatif

                        </h6>

                        <h3>

                            {{ collect($result['contributions'])->where('contribution','<',0)->count() }}

                        </h3>

                        <small>

                            Menurunkan Prediksi Rating

                        </small>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-primary shadow-sm">

                    <div class="card-body text-center">

                        <h6 class="text-primary">

                            Total Contribution

                        </h6>

                        <h3>

                            {{ count($result['contributions']) }}

                        </h3>

                        <small>

                            Seluruh Perhitungan

                        </small>

                    </div>

                </div>

            </div>

        </div>


        {{-- KESIMPULAN --}}

        <div class="alert alert-success mt-4 border-start border-5 border-success">

            <h5 class="fw-bold">

                Kesimpulan Tahap 2

            </h5>

            <p class="mb-0">

                Setiap neighbor memberikan pengaruh yang berbeda terhadap
                prediksi rating buku. Nilai Contribution positif akan
                meningkatkan prediksi rating, sedangkan Contribution
                negatif akan menurunkan prediksi rating.
                Seluruh nilai Contribution kemudian dijumlahkan
                menjadi Recommendation Score pada tahap berikutnya.

            </p>

        </div>

    </div>

</div>

@endif

{{-- ========================================================= --}}
{{-- TAHAP 3 - PREDICTED RATING --}}
{{-- ========================================================= --}}

<div class="card shadow mt-4">

    <div class="card-header bg-warning text-dark">

        <i class="fas fa-calculator"></i>

        Tahap 3 - Recommendation Score & Predicted Rating

    </div>

    <div class="card-body">

        {{-- ============================= --}}
        {{-- PENJELASAN --}}
        {{-- ============================= --}}

        <div class="p-3 rounded mb-4"
             style="background:#fff8e6;border-left:5px solid #f39c12;">

            <h6 class="fw-bold text-warning">

                Tujuan Tahap 3

            </h6>

            <p class="mb-2">

                Pada tahap ini seluruh nilai
                <strong>Contribution</strong>
                yang diperoleh dari setiap neighbor
                dijumlahkan sehingga menghasilkan
                <strong>Recommendation Score</strong>.

            </p>

            <p class="mb-2">

                Selanjutnya Recommendation Score dibagi
                dengan total Similarity sehingga diperoleh
                <strong>Weighted Average</strong>.

            </p>

            <p class="mb-0">

                Nilai tersebut kemudian ditambahkan
                dengan rata-rata rating user aktif
                sehingga menghasilkan
                <strong>Predicted Rating</strong>
                untuk setiap buku.

            </p>

        </div>


        {{-- ============================= --}}
        {{-- RUMUS --}}
        {{-- ============================= --}}

        <div class="row mb-4">

            <div class="col-md-4">

                <div class="border rounded p-3 text-center h-100">

                    <h6 class="fw-bold text-primary">

                        Recommendation Score

                    </h6>

                    <h5>

                        Σ(Similarity × Normalized Rating)

                    </h5>

                </div>

            </div>

            <div class="col-md-4">

                <div class="border rounded p-3 text-center h-100">

                    <h6 class="fw-bold text-success">

                        Weighted Average

                    </h6>

                    <h5>

                        Score ÷ Σ Similarity

                    </h5>

                </div>

            </div>

            <div class="col-md-4">

                <div class="border rounded p-3 text-center h-100">

                    <h6 class="fw-bold text-danger">

                        Predicted Rating

                    </h6>

                    <h5>

                        Mean User + Weighted Average

                    </h5>

                </div>

            </div>

        </div>


        {{-- ============================= --}}
        {{-- TABEL --}}
        {{-- ============================= --}}

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-warning">

                <tr>

                    <th width="5%">No</th>

                    <th>Book ID</th>

                    <th>Recommendation Score</th>

                    <th>Total Similarity</th>

                    <th>Weighted Average</th>

                    <th>Predicted Rating</th>

                </tr>

                </thead>

                <tbody>

                @foreach(array_slice($result['predictions'],0,20) as $i=>$row)

                <tr>

                    <td>

                        {{ $i+1 }}

                    </td>

                    <td>

                        <strong>

                            {{ $row['book_id'] }}

                        </strong>

                    </td>

                    <td>

                        {{ number_format($row['score_sum'],6) }}

                    </td>

                    <td>

                        {{ number_format($row['similarity_sum'],6) }}

                    </td>

                    <td>

                        {{ number_format($row['weighted_average'],6) }}

                    </td>

                    <td>

                        <span class="badge bg-success fs-6">

                            {{ number_format($row['predicted_rating'],2) }}

                        </span>

                    </td>

                </tr>

                @endforeach

                </tbody>

            </table>

        </div>


        {{-- ============================= --}}
        {{-- INFO --}}
        {{-- ============================= --}}

        <div class="alert alert-secondary mt-3">

            <i class="fas fa-info-circle"></i>

            Menampilkan
            <strong>

                {{ min(20,count($result['predictions'])) }}

            </strong>

            data pertama dari

            <strong>

                {{ count($result['predictions']) }}

            </strong>

            hasil perhitungan Predicted Rating.

        </div>


        {{-- ============================= --}}
        {{-- RINGKASAN --}}
        {{-- ============================= --}}

        <div class="row text-center mb-4">

            <div class="col-md-4">

                <div class="card border-primary">

                    <div class="card-body">

                        <h6 class="text-primary">

                            Total Buku

                        </h6>

                        <h2>

                            {{ count($result['predictions']) }}

                        </h2>

                        <small>

                            Berhasil Diprediksi

                        </small>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-success">

                    <div class="card-body">

                        <h6 class="text-success">

                            Prediksi Tertinggi

                        </h6>

                        <h2>

                        @if(count($result['predictions']) > 0)

                            {{ number_format(max(array_column($result['predictions'], 'predicted_rating')), 2) }}

                        @else

                            -

                        @endif

                        </h2>

                        <small>

                            Rating Prediksi Maksimum

                        </small>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-danger">

                    <div class="card-body">

                        <h6 class="text-danger">

                            Prediksi Terendah

                        </h6>

                        <h2>

                        @if(count($result['predictions']) > 0)

                            {{ number_format(min(array_column($result['predictions'], 'predicted_rating')), 2) }}

                        @else

                            -

                        @endif

                        </h2>

                        <small>

                            Rating Prediksi Minimum

                        </small>

                    </div>

                </div>

            </div>

        </div>


        {{-- ============================= --}}
        {{-- KESIMPULAN --}}
        {{-- ============================= --}}

        <div class="p-4 rounded"
             style="background:#eefaf2;border-left:5px solid #198754;">

            <h5 class="fw-bold text-success">

                Kesimpulan Tahap 3

            </h5>

            <p class="mb-2">

                Berdasarkan hasil perhitungan Recommendation Score,
                sistem berhasil memperoleh
                <strong>Weighted Average</strong>
                untuk setiap buku yang belum pernah diberi rating
                oleh user aktif.

            </p>

            <p class="mb-0">

                Nilai tersebut kemudian ditambahkan
                dengan rata-rata rating user sehingga menghasilkan
                <strong>Predicted Rating</strong>.
                Semakin tinggi Predicted Rating maka semakin besar
                peluang buku tersebut direkomendasikan kepada pengguna
                pada proses Top-N Recommendation.

            </p>

        </div>

    </div>

</div>

{{-- ========================================================= --}}
{{-- TAHAP 4 - PROSES PEMILIHAN TOP-N RECOMMENDATION --}}
{{-- ========================================================= --}}

<div class="card shadow mt-4">

    <div class="card-header bg-info text-white">

        <i class="fas fa-sort-amount-down me-2"></i>

        Tahap 4 - Proses Pemilihan Top-N Recommendation

    </div>

    <div class="card-body">

        {{-- PENJELASAN --}}

        <div class="alert alert-info">

            <h5 class="fw-bold">

                Tujuan Tahap 4

            </h5>

            <p class="mb-2">

                Setelah seluruh nilai <strong>Predicted Rating</strong> diperoleh,
                sistem melakukan proses <strong>sorting</strong> secara
                <strong>descending</strong> (dari nilai terbesar ke terkecil).

            </p>

            <p class="mb-0">

                Selanjutnya sistem memilih sejumlah buku dengan nilai
                Predicted Rating tertinggi sebagai
                <strong>Top-N Recommendation</strong>.
                Pada implementasi sistem ini digunakan
                <strong>TOP-N = 10</strong> buku rekomendasi.

            </p>

        </div>

        {{-- VISUAL PROSES --}}

        <div class="border rounded p-4 mb-4 bg-light">

            <h5 class="text-center fw-bold mb-4">

                Alur Pemilihan Rekomendasi

            </h5>

            <div class="row text-center">

                <div class="col-md-3">

                    <div class="border rounded p-3 h-100">

                        <i class="fas fa-calculator fa-2x text-primary mb-2"></i>

                        <h6 class="fw-bold">

                            Predicted Rating

                        </h6>

                        <small>

                            Hasil Tahap 3

                        </small>

                    </div>

                </div>

                <div class="col-md-1 d-flex align-items-center justify-content-center">

                    <i class="fas fa-arrow-right fa-2x text-secondary"></i>

                </div>

                <div class="col-md-3">

                    <div class="border rounded p-3 h-100">

                        <i class="fas fa-sort-amount-down fa-2x text-warning mb-2"></i>

                        <h6 class="fw-bold">

                            Sorting

                        </h6>

                        <small>

                            Descending

                        </small>

                    </div>

                </div>

                <div class="col-md-1 d-flex align-items-center justify-content-center">

                    <i class="fas fa-arrow-right fa-2x text-secondary"></i>

                </div>

                <div class="col-md-4">

                    <div class="border rounded p-3 h-100 bg-success text-white">

                        <i class="fas fa-trophy fa-2x mb-2"></i>

                        <h6 class="fw-bold">

                            Top-N Recommendation

                        </h6>

                        <small>

                            10 Buku Terbaik

                        </small>

                    </div>

                </div>

            </div>

        </div>

        {{-- TABEL RANKING --}}

        <h5 class="fw-bold mb-3">

            Ranking Predicted Rating

        </h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-info">

                <tr>

                    <th width="7%">Rank</th>

                    <th>Book ID</th>

                    <th width="25%">Predicted Rating</th>

                    <th width="25%">Status</th>

                </tr>

                </thead>

                <tbody>

                @foreach($result['predictions'] as $i => $row)

                    <tr>

                        <td class="text-center">

                            @if($i==0)

                                🥇

                            @elseif($i==1)

                                🥈

                            @elseif($i==2)

                                🥉

                            @else

                                {{ $i+1 }}

                            @endif

                        </td>

                        <td>

                            <strong>

                                {{ $row['book_id'] }}

                            </strong>

                        </td>

                        <td>

                            <span class="badge bg-success fs-6">

                                {{ number_format($row['predicted_rating'],2) }}

                            </span>

                        </td>

                        <td>

                            @if($i<10)

                                <span class="badge bg-primary">

                                    TOP Recommendation

                                </span>

                            @else

                                <span class="badge bg-secondary">

                                    Candidate

                                </span>

                            @endif

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

        {{-- INFORMASI --}}

        <div class="alert alert-secondary mt-4">

            <i class="fas fa-info-circle me-2"></i>

            Sistem telah mengurutkan

            <strong>

                {{ count($result['predictions']) }}

            </strong>

            buku berdasarkan nilai Predicted Rating.

            Sepuluh buku dengan nilai Predicted Rating tertinggi dipilih sebagai

            <strong>

                Top-N Recommendation

            </strong>

            yang akan ditampilkan pada tahap berikutnya.

        </div>

        {{-- RINGKASAN --}}

        <div class="row mt-4">

            <div class="col-md-4">

                <div class="card border-primary">

                    <div class="card-body text-center">

                        <h6 class="text-primary">

                            Total Prediksi

                        </h6>

                        <h2>

                            {{ count($result['predictions']) }}

                        </h2>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-success">

                    <div class="card-body text-center">

                        <h6 class="text-success">

                            Top-N

                        </h6>

                        <h2>

                            10

                        </h2>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-warning">

                    <div class="card-body text-center">

                        <h6 class="text-warning">

                            Metode Sorting

                        </h6>

                        <h5>

                            Descending

                        </h5>

                    </div>

                </div>

            </div>

        </div>

        {{-- KESIMPULAN --}}

        <div class="card border-success shadow-sm mt-4">

            <div class="card-header bg-success text-white">

                <h5 class="mb-0">

                    <i class="fas fa-check-circle me-2"></i>

                    Kesimpulan Tahap 4

                </h5>

            </div>

            <div class="card-body">

                <p class="mb-2">

                    Berdasarkan hasil Predicted Rating yang diperoleh pada tahap sebelumnya,
                    sistem berhasil mengurutkan seluruh kandidat buku menggunakan proses
                    <strong>sorting secara descending</strong>.

                </p>

                <p class="mb-2">

                    Buku dengan nilai Predicted Rating tertinggi dianggap memiliki tingkat
                    kesesuaian paling tinggi terhadap preferensi pengguna.

                </p>

                <p class="mb-0">

                    Sepuluh buku dengan nilai Predicted Rating tertinggi dipilih sebagai
                    <strong>Top-N Recommendation</strong>dan akan ditampilkan sebagai
                    hasil akhir rekomendasi pada Tahap 5.

                </p>

            </div>

        </div>

    </div>

</div>

{{-- ========================================================= --}}
{{-- TAHAP 5 - FINAL RECOMMENDATION --}}
{{-- ========================================================= --}}

<div class="card shadow mt-4">

    <div class="card-header bg-success text-white">

        <h4 class="mb-0">

            <i class="fas fa-book-open me-2"></i>

            Tahap 5 - Final Recommendation

        </h4>

    </div>

    <div class="card-body">

        {{-- PENJELASAN --}}

        <div class="alert alert-success">

            <h5 class="fw-bold">

                Hasil Akhir Sistem Rekomendasi

            </h5>

            <p class="mb-2">

                Tahap ini merupakan hasil akhir dari proses
                <strong>User-Based Collaborative Filtering</strong>.
                Setelah seluruh proses perhitungan selesai dilakukan,
                sistem menampilkan buku dengan nilai
                <strong>Predicted Rating</strong>
                tertinggi.

            </p>

            <p class="mb-0">

                Buku-buku berikut merupakan rekomendasi terbaik
                yang dihasilkan sistem berdasarkan kemiripan
                pengguna (User Similarity), Contribution,
                Recommendation Score,
                Weighted Average,
                dan Predicted Rating.

            </p>

        </div>

        {{-- HASIL REKOMENDASI --}}

        <div class="row">

            @forelse($result['recommendations'] as $i => $book)

                <div class="col-lg-3 col-md-6 mb-4">

                    <div class="card border-0 shadow-sm h-100">

                        {{-- BADGE RANK --}}

                        <div class="position-absolute m-2">

                            @if($i==0)

                                <span class="badge bg-warning text-dark fs-6">

                                    🥇 Rank 1

                                </span>

                            @elseif($i==1)

                                <span class="badge bg-secondary fs-6">

                                    🥈 Rank 2

                                </span>

                            @elseif($i==2)

                                <span class="badge bg-danger fs-6">

                                    🥉 Rank 3

                                </span>

                            @else

                                <span class="badge bg-primary">

                                    Rank {{ $i+1 }}

                                </span>

                            @endif

                        </div>

                        {{-- GAMBAR BUKU --}}

                        <img

                            src="{{ $book['image'] }}"

                            class="card-img-top"

                            alt="{{ $book['title'] }}"

                            style="

                                width:100%;

                                height:300px;

                                object-fit:cover;

                            "

                            onerror="this.onerror=null;this.src='https://placehold.co/300x420?text=No+Cover';"

                        >

                        {{-- BODY --}}

                        <div class="card-body">

                            <h5 class="fw-bold">

                                {{ $book['title'] }}

                            </h5>

                            <p class="text-muted mb-2">

                                <i class="fas fa-user-edit me-1"></i>

                                {{ $book['author'] }}

                            </p>

                            <hr>

                            <div class="d-flex justify-content-between">

                                <span>

                                    Harga

                                </span>

                                <strong class="text-success">

                                    Rp {{ number_format($book['price'],0,',','.') }}

                                </strong>

                            </div>

                            <div class="d-flex justify-content-between mt-2">

                                <span>

                                    Predicted Rating

                                </span>

                                <span class="badge bg-success fs-6">

                                    {{ number_format($book['score'],2) }}

                                </span>

                            </div>

                        </div>

                        {{-- FOOTER --}}

                        <div class="card-footer bg-white border-0">

                            @if($i==0)

                                <div class="alert alert-warning mb-0 text-center">

                                    ⭐ Rekomendasi Terbaik

                                </div>

                            @else

                                <div class="alert alert-light mb-0 text-center">

                                    Recommended Book

                                </div>

                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="alert alert-warning">

                        <h5>

                            Tidak ada rekomendasi buku.

                        </h5>

                        <p class="mb-0">

                            Sistem belum menemukan buku yang memenuhi
                            syarat rekomendasi.

                        </p>

                    </div>

                </div>

            @endforelse

        </div>

                {{-- ========================================================= --}}
        {{-- STATISTIK REKOMENDASI --}}
        {{-- ========================================================= --}}

        <hr class="my-4">

        <div class="row">

            {{-- Total Rekomendasi --}}
            <div class="col-md-4 mb-3">

                <div class="card border-primary shadow-sm h-100">

                    <div class="card-body text-center">

                        <i class="fas fa-book fa-3x text-primary mb-3"></i>

                        <h6 class="text-muted">

                            Total Buku Rekomendasi

                        </h6>

                        <h2 class="fw-bold text-primary">

                            {{ count($result['recommendations']) }}

                        </h2>

                    </div>

                </div>

            </div>

            {{-- Rekomendasi Terbaik --}}
            <div class="col-md-4 mb-3">

                <div class="card border-success shadow-sm h-100">

                    <div class="card-body text-center">

                        <i class="fas fa-trophy fa-3x text-success mb-3"></i>

                        <h6 class="text-muted">

                            Rekomendasi Utama

                        </h6>

                        <h5 class="fw-bold">

                            @if(count($result['recommendations'])>0)

                                {{ $result['recommendations'][0]['title'] }}

                            @else

                                -

                            @endif

                        </h5>

                    </div>

                </div>

            </div>

            {{-- Metode --}}
            <div class="col-md-4 mb-3">

                <div class="card border-warning shadow-sm h-100">

                    <div class="card-body text-center">

                        <i class="fas fa-brain fa-3x text-warning mb-3"></i>

                        <h6 class="text-muted">

                            Metode

                        </h6>

                        <h5 class="fw-bold">

                            User-Based CF

                        </h5>

                    </div>

                </div>

            </div>

        </div>

        {{-- ========================================================= --}}
        {{-- INFORMASI --}}
        {{-- ========================================================= --}}

        <div class="alert alert-info mt-4">

            <h5 class="fw-bold">

                <i class="fas fa-info-circle me-2"></i>

                Informasi Hasil Rekomendasi

            </h5>

            <p class="mb-2">

                Sistem telah menyelesaikan seluruh proses
                User-Based Collaborative Filtering mulai dari:

            </p>

            <ul class="mb-2">

                <li>Pencarian Neighbor menggunakan K-Nearest Neighbor.</li>

                <li>Perhitungan Contribution dari setiap Neighbor.</li>

                <li>Perhitungan Recommendation Score.</li>

                <li>Perhitungan Weighted Average.</li>

                <li>Perhitungan Predicted Rating.</li>

                <li>Sorting secara Descending.</li>

                <li>Pemilihan Top-N Recommendation.</li>

            </ul>

            <p class="mb-0">

                Buku dengan nilai Predicted Rating tertinggi dipilih
                sebagai hasil akhir rekomendasi.

            </p>

        </div>

        {{-- ========================================================= --}}
        {{-- TABEL RINGKASAN --}}
        {{-- ========================================================= --}}

        <div class="card shadow-sm mt-4">

            <div class="card-header bg-light">

                <h5 class="mb-0">

                    Ringkasan Hasil Rekomendasi

                </h5>

            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-hover mb-0">

                    <thead class="table-success">

                        <tr>

                            <th width="8%">Rank</th>

                            <th>Judul Buku</th>

                            <th>Penulis</th>

                            <th width="18%">Predicted Rating</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($result['recommendations'] as $i=>$book)

                        <tr>

                            <td class="text-center">

                                {{ $i+1 }}

                            </td>

                            <td>

                                {{ $book['title'] }}

                            </td>

                            <td>

                                {{ $book['author'] }}

                            </td>

                            <td>

                                <span class="badge bg-success fs-6">

                                    {{ number_format($book['score'],2) }}

                                </span>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        {{-- ========================================================= --}}
        {{-- KESIMPULAN --}}
        {{-- ========================================================= --}}

        <div class="card border-success shadow mt-4">

            <div class="card-header bg-success text-white">

                <h5 class="mb-0">

                    <i class="fas fa-check-circle me-2"></i>

                    Kesimpulan Tahap 5

                </h5>

            </div>

            <div class="card-body">

                <p class="mb-3">

                    Tahap ini merupakan tahap akhir dari implementasi
                    metode <strong>User-Based Collaborative Filtering</strong>
                    pada sistem rekomendasi buku.

                </p>

                <p class="mb-3">

                    Berdasarkan seluruh proses perhitungan mulai dari
                    pencarian Neighbor, Contribution,
                    Recommendation Score,
                    Weighted Average,
                    Predicted Rating,
                    hingga proses Sorting,
                    sistem berhasil menentukan buku-buku yang memiliki
                    tingkat kesesuaian tertinggi terhadap preferensi pengguna.

                </p>

                <p class="mb-3">

                    Buku dengan nilai Predicted Rating terbesar dipilih
                    sebagai rekomendasi utama dan ditampilkan kepada pengguna
                    sebagai hasil akhir sistem rekomendasi.

                </p>

                <div class="alert alert-success mb-0">

                    <strong>

                        ✔ Proses User-Based Collaborative Filtering selesai.

                    </strong>

                    Sistem berhasil menghasilkan
                    <strong>

                        {{ count($result['recommendations']) }}

                    </strong>

                    buku rekomendasi berdasarkan nilai Predicted Rating tertinggi.

                </div>

            </div>

        </div>

    </div>

</div>



</div>

@endif

</div>

<script>

document.addEventListener("DOMContentLoaded", function () {

    new TomSelect("#userSelect", {

        maxItems: 1,          

        create: false,        

        persist: false,

        allowEmptyOption: true,

        closeAfterSelect: true,

        hideSelected: true,

        searchField: ['text'],

        placeholder: "Ketik User ID atau Nama User..."

    });

});

</script>

@endsection