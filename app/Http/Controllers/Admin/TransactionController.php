<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Rating;
use Illuminate\Http\Request;


class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('user');

        // Search user
        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // Filter tanggal
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $transactions = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Statistik
        $totalTransactions = Transaction::count();

        $totalRevenue = Transaction::sum('total');

        $todayRevenue = Transaction::whereDate(
            'created_at',
            now()->toDateString()
        )->sum('total');

        return view('admin.transactions.index', compact(
            'transactions',
            'totalTransactions',
            'totalRevenue',
            'todayRevenue'
        ));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load([
            'user',
            'details.book',
            'details.book.ratings'
        ]);

        $averageRating = \App\Models\Rating::where(
            'user_id',
            $transaction->user_id
        )->avg('rating');

        return view(
            'admin.transactions.show',
            compact(
                'transaction',
                'averageRating'
            )
        );
    }
}
