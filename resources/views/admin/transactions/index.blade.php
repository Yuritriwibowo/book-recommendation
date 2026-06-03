@extends('layouts.admin')

@section('content')
    <h2 class="mb-4">
        Transactions
    </h2>

    {{-- Statistik --}}
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card border-primary shadow-sm">
                <div class="card-body">
                    <h6>Total Transactions</h6>
                    <h3>{{ $totalTransactions }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-success shadow-sm">
                <div class="card-body">
                    <h6>Total Revenue</h6>
                    <h3>
                        Rp {{ number_format($totalRevenue) }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-warning shadow-sm">
                <div class="card-body">
                    <h6>Today's Revenue</h6>
                    <h3>
                        Rp {{ number_format($todayRevenue) }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Filter --}}
    <div class="card mb-4 shadow-sm">

        <div class="card-body">

            <form method="GET">

                <div class="row">

                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Search User..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                    </div>

                    <div class="col-md-3">
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                    </div>

                    <div class="col-md-2">

                        <button class="btn btn-primary w-100">
                            Filter
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- Table --}}
    <div class="card shadow-sm">

        <div class="card-body">

            <table class="table-bordered table-striped table">

                <thead class="table-dark">

                    <tr>
                        <th>No</th>
                        <th>User</th>
                        <th>Total</th>
                        <th>Date</th>
                        <th width="120">Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($transactions as $transaction)
                        <tr>

                            <td>
                                {{ $transactions->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $transaction->user->name }}
                            </td>

                            <td>
                                Rp {{ number_format($transaction->total) }}
                            </td>

                            <td>
                                {{ $transaction->created_at->format('d M Y H:i') }}
                            </td>

                            <td>

                                <a href="{{ route('admin.transactions.show', $transaction->id) }}"
                                    class="btn btn-primary btn-sm">

                                    Detail

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="text-center">
                                No transaction found
                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

            <div class="mt-3">
                {{ $transactions->links() }}
            </div>

        </div>

    </div>
@endsection
