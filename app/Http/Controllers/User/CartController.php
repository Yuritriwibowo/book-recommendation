<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SHOW CART
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $cart = Cart::where(
            'user_id',
            Auth::id()
        )
            ->with('items.book')
            ->first();

        return view(
            'user.cart.index',
            compact('cart')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ADD TO CART
    |--------------------------------------------------------------------------
    */

    public function add(Book $book)
    {
        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id()
        ]);

        $item = CartItem::where(
            'cart_id',
            $cart->id
        )
            ->where(
                'book_id',
                $book->id
            )
            ->first();

        if ($item) {

            $item->increment('qty');
        } else {

            CartItem::create([
                'cart_id' => $cart->id,
                'book_id' => $book->id,
                'qty' => 1
            ]);
        }

        return back()->with(
            'success',
            'Book berhasil ditambahkan ke cart'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | REMOVE ITEM
    |--------------------------------------------------------------------------
    */

    public function remove($id)
    {
        CartItem::findOrFail($id)->delete();

        return back()->with(
            'success',
            'Item berhasil dihapus'
        );
    }
}
