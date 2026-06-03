<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Transaction;

class UserDashboardController extends Controller
{
    public function index()
    {
        $books = Book::withCount('ratings')
            ->withAvg('ratings', 'rating')
            ->latest()
            ->take(8)
            ->get();

        $transactions = Transaction::where('user_id', auth()->id())
            ->count();

        return view('user.dashboard', compact(
            'books',
            'transactions'
        ));
    }
}
