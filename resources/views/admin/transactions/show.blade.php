@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Transaction Detail</h2>

    <a href="{{ route('admin.transactions.index') }}"
        class="btn btn-secondary">

        Back

    </a>

</div>

<div class="card shadow-sm mb-4">

    <div class="card-body">

        <div class="row">

            <div class="col-md-6">

                <h5>User Information</h5>

                <table class="table">

                    <tr>
                        <th>Name</th>
                        <td>{{ $transaction->user->name }}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{ $transaction->user->email }}</td>
                    </tr>

                    <tr>
                        <th>Date</th>
                        <td>{{ $transaction->created_at }}</td>
                    </tr>

                </table>

            </div>

            <div class="col-md-6">

                <h5>Transaction Summary</h5>

                <table class="table">

                    <tr>
                        <th>Total</th>
                        <td>
                            Rp {{ number_format($transaction->total) }}
                        </td>
                    </tr>

                    <tr>
                        <th>Total Item</th>
                        <td>
                            {{ $transaction->details->count() }}
                        </td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>

<div class="card shadow-sm">

    <div class="card-body">

        <h5 class="mb-3">
            Book Items
        </h5>

        <table class="table table-bordered table-striped">

            <thead class="table-dark">

                <tr>

                    <th>No</th>
                    <th>Book</th>
                    <th>Qty</th>
                    <th>Subtotal</th>

                </tr>

            </thead>

            <tbody>

                @forelse($transaction->details as $detail)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>

                        {{ $detail->book->title }}

                        <br>

                        <small class="text-muted">

                            {{ $detail->book->author }}

                        </small>

                    </td>

                    <td>{{ $detail->qty }}</td>

                    <td>

                        Rp {{ number_format($detail->subtotal) }}

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="4" class="text-center">

                        No transaction items

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection