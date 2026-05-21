@extends('layouts.admin')

@section('content')

<h2 class="mb-4">Dashboard Admin</h2>

<div class="row">

    <div class="col-md-3">
        <div class="card card-dashboard bg-primary text-white p-3">
            <h5>Total Books</h5>
            <h2>{{ $totalBooks }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-dashboard bg-success text-white p-3">
            <h5>Total Users</h5>
            <h2>{{ $totalUsers }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-dashboard bg-warning text-white p-3">
            <h5>Transactions</h5>
            <h2>{{ $totalTransactions }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-dashboard bg-danger text-white p-3">
            <h5>Total Sales</h5>
            <h2>Rp {{ number_format($totalSales) }}</h2>
        </div>
    </div>

</div>

@endsection