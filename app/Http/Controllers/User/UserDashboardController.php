<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Transaction;
use App\Models\Rating;
use App\Models\UserRecommendation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserDashboardController extends Controller
{
    public function index()
    {
        // =====================================================
        // USER YANG SEDANG LOGIN
        // =====================================================

        $userId = Auth::id();


        // =====================================================
        // NEW ARRIVAL
        // =====================================================

        $newBooks = Book::withCount('ratings')
            ->withAvg('ratings', 'rating')
            ->latest()
            ->take(8)
            ->get();


        // =====================================================
        // TOP RATED
        // =====================================================

        $topRatedBooks = Book::withCount('ratings')
            ->withAvg('ratings', 'rating')
            ->orderByDesc('ratings_avg_rating')
            ->take(8)
            ->get();


        // =====================================================
        // CEK JUMLAH RATING USER
        // =====================================================

        $ratingVersion = Rating::where(
            'user_id',
            $userId
        )->count();


        $hasRating = $ratingVersion > 0;


        // =====================================================
        // DEFAULT
        // =====================================================

        $recommendedBooks = collect();


        // =====================================================
        // JIKA USER SUDAH MEMBERIKAN RATING
        // =====================================================

        if ($hasRating) {

            // =================================================
            // CEK APAKAH REKOMENDASI SUDAH ADA DI DATABASE
            // DAN MASIH SESUAI DENGAN JUMLAH RATING USER
            // =================================================

            $cachedRecommendations = UserRecommendation::where(
                'user_id',
                $userId
            )
                ->where(
                    'rating_version',
                    $ratingVersion
                )
                ->orderBy('rank')
                ->take(10)
                ->get();


            // =================================================
            // JIKA CACHE SUDAH ADA
            // TIDAK PERLU MENJALANKAN PYTHON
            // =================================================

            if ($cachedRecommendations->count() > 0) {

                $bookIds = $cachedRecommendations
                    ->pluck('book_id')
                    ->toArray();


                $books = Book::withCount('ratings')
                    ->withAvg('ratings', 'rating')
                    ->whereIn('id', $bookIds)
                    ->get()
                    ->keyBy('id');


                // Pertahankan urutan rank dari Python
                $recommendedBooks = collect($bookIds)
                    ->map(function ($bookId) use ($books) {

                        return $books->get($bookId);

                    })
                    ->filter()
                    ->values()
                    ->take(8);
            }


            // =================================================
            // JIKA BELUM ADA CACHE / RATING SUDAH BERUBAH
            // JALANKAN PYTHON
            // =================================================

            else {

                $pythonPath = 'python';

                $scriptPath = base_path('main.py');


                $output = [];

                $returnCode = 0;


                // Jalankan Python berdasarkan user yang login
                $command =
                    $pythonPath .
                    ' "' .
                    $scriptPath .
                    '" "' .
                    $userId .
                    '"';


                exec(
                    $command,
                    $output,
                    $returnCode
                );


                // Gabungkan output Python
                $json = implode(
                    '',
                    $output
                );


                $data = json_decode(
                    $json,
                    true
                );


                // =================================================
                // CEK HASIL PYTHON
                // =================================================

                if (
                    $returnCode === 0 &&
                    is_array($data) &&
                    isset($data['recommendations']) &&
                    is_array($data['recommendations'])
                ) {

                    $recommendations = array_slice(
                        $data['recommendations'],
                        0,
                        10
                    );


                    // =================================================
                    // SIMPAN HASIL KE DATABASE
                    // =================================================

                    DB::transaction(function () use (
                        $userId,
                        $ratingVersion,
                        $recommendations
                    ) {

                        // Hapus rekomendasi lama
                        UserRecommendation::where(
                            'user_id',
                            $userId
                        )->delete();


                        // Simpan rekomendasi baru
                        foreach (
                            $recommendations as $index => $recommendation
                        ) {

                            if (
                                !isset($recommendation['id'])
                            ) {
                                continue;
                            }


                            UserRecommendation::create([
                                'user_id' => $userId,

                                'book_id' => $recommendation['id'],

                                'score' => $recommendation['score'] ?? null,

                                'rank' => $index + 1,

                                'rating_version' => $ratingVersion,
                            ]);
                        }
                    });


                    // =================================================
                    // AMBIL KEMBALI HASIL DARI DATABASE
                    // =================================================

                    $cachedRecommendations =
                        UserRecommendation::where(
                            'user_id',
                            $userId
                        )
                            ->where(
                                'rating_version',
                                $ratingVersion
                            )
                            ->orderBy('rank')
                            ->take(10)
                            ->get();


                    $bookIds = $cachedRecommendations
                        ->pluck('book_id')
                        ->toArray();


                    if (!empty($bookIds)) {

                        $books = Book::withCount('ratings')
                            ->withAvg('ratings', 'rating')
                            ->whereIn('id', $bookIds)
                            ->get()
                            ->keyBy('id');


                        // Pertahankan urutan rekomendasi
                        $recommendedBooks = collect($bookIds)
                            ->map(function ($bookId) use ($books) {

                                return $books->get($bookId);

                            })
                            ->filter()
                            ->values()
                            ->take(8);
                    }
                }
            }
        }


        // =====================================================
        // TOTAL TRANSAKSI USER
        // =====================================================

        $transactions = Transaction::where(
            'user_id',
            $userId
        )->count();


        // =====================================================
        // KIRIM KE DASHBOARD
        // =====================================================

        return view(
            'user.dashboard',
            compact(
                'recommendedBooks',
                'topRatedBooks',
                'newBooks',
                'transactions',
                'hasRating'
            )
        );
    }
}