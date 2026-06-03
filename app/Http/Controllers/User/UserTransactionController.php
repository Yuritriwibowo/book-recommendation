<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Cart;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class UserTransactionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | BUY NOW (SINGLE BOOK)
    |--------------------------------------------------------------------------
    */

    public function checkout(Book $book)
    {
        session([
            'checkout_type' => 'single',
            'book_id' => $book->id
        ]);

        return redirect()
            ->route('user.payment');
    }

    /*
    |--------------------------------------------------------------------------
    | CHECKOUT CART
    |--------------------------------------------------------------------------
    */

    public function checkoutCart()
    {
        $cart = Cart::where(
            'user_id',
            Auth::id()
        )
            ->with('items.book')
            ->first();

        if (!$cart || $cart->items->count() == 0) {

            return back()->with(
                'error',
                'Cart kosong'
            );
        }

        session([
            'checkout_type' => 'cart'
        ]);

        return redirect()
            ->route('user.payment');
    }

    /*
    |--------------------------------------------------------------------------
    | HISTORY
    |--------------------------------------------------------------------------
    */

    public function history()
    {
        $transactions = Transaction::where(
            'user_id',
            Auth::id()
        )
            ->with([
                'details.book'
            ])
            ->latest()
            ->paginate(10);

        return view(
            'user.history.index',
            compact('transactions')
        );
    }
}
