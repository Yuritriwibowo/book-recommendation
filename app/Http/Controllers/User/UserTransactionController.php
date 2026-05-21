<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\Auth;

class UserTransactionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CHECKOUT SINGLE BOOK
    |--------------------------------------------------------------------------
    */

    public function checkout(Book $book)
    {
        // =========================================
        // CREATE TRANSACTION
        // =========================================

        $transaction = Transaction::create([

            'user_id' => Auth::id(),

            'total' => $book->price
        ]);

        // =========================================
        // CREATE TRANSACTION DETAIL
        // =========================================

        TransactionDetail::create([

            'transaction_id' => $transaction->id,

            'book_id' => $book->id,

            'qty' => 1,

            'subtotal' => $book->price
        ]);

        // =========================================
        // REDIRECT TO RATING PAGE
        // =========================================

        return redirect()->route(

            'user.rating.page',

            $transaction->id
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CHECKOUT CART
    |--------------------------------------------------------------------------
    */

    public function checkoutCart()
    {
        // =========================================
        // GET CART
        // =========================================

        $cart = Cart::where(

            'user_id',

            Auth::id()

        )->with('items.book')->first();

        // =========================================
        // VALIDATION
        // =========================================

        if (!$cart || $cart->items->count() == 0) {

            return back()->with(

                'error',

                'Cart kosong'
            );
        }

        // =========================================
        // TOTAL PRICE
        // =========================================

        $total = 0;

        foreach ($cart->items as $item) {

            $total +=
                $item->book->price * $item->qty;
        }

        // =========================================
        // CREATE TRANSACTION
        // =========================================

        $transaction = Transaction::create([

            'user_id' => Auth::id(),

            'total' => $total
        ]);

        // =========================================
        // CREATE TRANSACTION DETAILS
        // =========================================

        foreach ($cart->items as $item) {

            TransactionDetail::create([

                'transaction_id' => $transaction->id,

                'book_id' => $item->book_id,

                'qty' => $item->qty,

                'subtotal' =>
                $item->book->price * $item->qty
            ]);
        }

        // =========================================
        // CLEAR CART
        // =========================================

        CartItem::where(

            'cart_id',

            $cart->id

        )->delete();

        // =========================================
        // REDIRECT TO RATING PAGE
        // =========================================

        return redirect()->route(

            'user.rating.page',

            $transaction->id

        )->with(

            'success',

            'Checkout berhasil'
        );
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
            ->with('details.book')
            ->latest()
            ->paginate(10);

        return view(

            'user.history.index',

            compact('transactions')
        );
    }
}
