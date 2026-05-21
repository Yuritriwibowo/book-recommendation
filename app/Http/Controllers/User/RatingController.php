<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN RATING
    |--------------------------------------------------------------------------
    */

    public function page($transactionId)
    {
        $transaction = Transaction::with(
            'details.book'
        )->findOrFail($transactionId);

        return view(
            'user.rating.index',
            compact('transaction')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SUBMIT RATING
    |--------------------------------------------------------------------------
    */

    public function submit(Request $request)
    {
        $ratings = $request->ratings;

        if (!$ratings) {

            return back()->with(
                'error',
                'Rating tidak ditemukan'
            );
        }

        // =====================================
        // SIMPAN RATING
        // =====================================

        foreach ($ratings as $bookId => $ratingValue) {

            Rating::updateOrCreate(

                [
                    'user_id' => Auth::id(),
                    'book_id' => $bookId
                ],

                [
                    'rating' => $ratingValue
                ]
            );
        }

        // =====================================
        // REDIRECT
        // =====================================

        return redirect()
            ->route('user.recommendation')
            ->with(
                'success',
                'Rating berhasil disimpan'
            );
    }
}
