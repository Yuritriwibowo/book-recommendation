<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PAYMENT PAGE
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $total = 0;

        if (session('checkout_type') == 'single') {

            $book = Book::findOrFail(
                session('book_id')
            );

            $total = $book->price;
        } else {

            $cart = Cart::where(
                'user_id',
                Auth::id()
            )
                ->with('items.book')
                ->first();

            foreach ($cart->items as $item) {

                $total +=
                    $item->book->price *
                    $item->qty;
            }
        }

        return view(
            'user.payment.index',
            compact('total')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PROCESS PAYMENT
    |--------------------------------------------------------------------------
    */

    public function process(Request $request)
    {
        $request->validate([
            'payment_method' => 'required'
        ]);

        $transaction = null;

        if (session('checkout_type') == 'single') {

            $book = Book::findOrFail(
                session('book_id')
            );

            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'total' => $book->price,
                'invoice_number' =>
                'INV-' . date('Ymd') . '-' . rand(10000, 99999),
                'payment_method' =>
                $request->payment_method,
                'payment_status' => 'paid'
            ]);

            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'book_id' => $book->id,
                'qty' => 1,
                'subtotal' => $book->price
            ]);
        } else {

            $cart = Cart::where(
                'user_id',
                Auth::id()
            )
                ->with('items.book')
                ->first();

            $total = 0;

            foreach ($cart->items as $item) {

                $total +=
                    $item->book->price *
                    $item->qty;
            }

            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'total' => $total,
                'invoice_number' =>
                'INV-' . date('Ymd') . '-' . rand(10000, 99999),
                'payment_method' =>
                $request->payment_method,
                'payment_status' => 'paid'
            ]);

            foreach ($cart->items as $item) {

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'book_id' => $item->book_id,
                    'qty' => $item->qty,
                    'subtotal' =>
                    $item->book->price *
                        $item->qty
                ]);
            }

            CartItem::where(
                'cart_id',
                $cart->id
            )->delete();
        }

        session()->forget([
            'checkout_type',
            'book_id'
        ]);

        return redirect()->route(
            'user.payment.success',
            $transaction->id
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SUCCESS PAGE
    |--------------------------------------------------------------------------
    */

    public function success(Transaction $transaction)
    {
        return view(
            'user.payment.success',
            compact('transaction')
        );
    }
}
