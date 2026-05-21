<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalTransactions = Transaction::count();
        $totalSales = Transaction::sum('total');

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalUsers',
            'totalTransactions',
            'totalSales'
        ));
    }
}