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

    $totalUsers = User::where(
        'role',
        'user'
    )->count();

    $totalTransactions = Transaction::count();

    $totalSales = Transaction::sum('total');

    return view(
        'admin.dashboard',
        compact(
            'totalBooks',
            'totalUsers',
            'totalTransactions',
            'totalSales'
        )
    );
}

   public function evaluation()
{
    $evaluation = [

        'rmse' => 0,
        'mae' => 0,

        'precision' => 0,
        'recall' => 0,
        'f1_score' => 0,

        'precision_at_10' => 0,
        'recall_at_10' => 0,

        'users' => 0,
        'books' => 0,
        'ratings' => 0,

        'tp' => 0,
        'fp' => 0,
        'tn' => 0,
        'fn' => 0

    ];

    $jsonPath = storage_path(
        'app/evaluation/hasil_evaluasi.json'
    );

    if (file_exists($jsonPath)) {

        $json = file_get_contents($jsonPath);

        $result = json_decode($json, true);

        if (
            json_last_error() === JSON_ERROR_NONE &&
            is_array($result)
        ) {

            $evaluation = array_merge(
                $evaluation,
                $result
            );

        }

    }

    return view(
        'admin.evaluation',
        [
            'evaluation' => $evaluation
        ]
    );
}

    
    public function generateEvaluation()
{
    set_time_limit(0);

    $python = "python";

    $script = base_path(
        'evaluasiGlobal.py'
    );

    shell_exec(
        $python .
        ' "' .
        $script .
        '"'
    );

    return redirect()
        ->route('admin.evaluation')
        ->with(
            'success',
            'Evaluasi sistem berhasil dihitung.'
        );
}


    public function exportEvaluasi()
{
    try {

        // ==========================================
        // CARI FILE HASIL EVALUASI TERBARU
        // ==========================================

        $files = glob(
            public_path('VALIDASI_GLOBAL_*.xlsx')
        );


        // ==========================================
        // JIKA FILE BELUM ADA
        // ==========================================

        if (empty($files)) {

            return back()->with(
                'error',
                'File Excel evaluasi belum tersedia. Silakan jalankan evaluasi terlebih dahulu.'
            );

        }


        // ==========================================
        // URUTKAN BERDASARKAN FILE TERBARU
        // ==========================================

        usort(
            $files,
            function ($a, $b) {

                return filemtime($b) <=> filemtime($a);

            }
        );


        // ==========================================
        // AMBIL FILE PALING BARU
        // ==========================================

        $file = $files[0];


        // ==========================================
        // CEK FILE
        // ==========================================

        if (!file_exists($file)) {

            return back()->with(
                'error',
                'File Excel evaluasi tidak ditemukan.'
            );

        }


        // ==========================================
        // DOWNLOAD EXCEL
        // ==========================================

        return response()->download(
            $file,
            basename($file),
            [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            ]
        );


    } catch (\Exception $e) {

        return back()->with(
            'error',
            'Gagal mengunduh file evaluasi: ' .
            $e->getMessage()
        );

    }
}

}
