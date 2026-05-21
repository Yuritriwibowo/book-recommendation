@extends('layouts.admin')

@section('content')

<h2 class="mb-4">
    Transactions
</h2>

<div class="card shadow-sm">

    <div class="card-body">

        <table class="table table-bordered table-striped">

            <thead class="table-dark">

                <tr>

                    <th>No</th>
                    <th>User</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($transactions as $transaction)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $transaction->user->name }}</td>

                    <td>
                        Rp {{ number_format($transaction->total) }}
                    </td>

                    <td>
                        {{ $transaction->created_at }}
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

    </div>

</div>

@endsection