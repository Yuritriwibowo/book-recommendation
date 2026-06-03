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
        /*
        |--------------------------------------------------------------------------
        | Statistik Sistem
        |--------------------------------------------------------------------------
        */

        $totalBooks = Book::count();

        $totalUsers = User::where(
            'role',
            'user'
        )->count();

        $totalTransactions = Transaction::count();

        $totalSales = Transaction::sum('total');

        /*
        |--------------------------------------------------------------------------
        | Evaluasi Sistem Rekomendasi
        |--------------------------------------------------------------------------
        */

        $evaluation = [
            'rmse' => 0,
            'mae' => 0,
            'precision' => 0,
            'users' => 0,
            'books' => 0,
            'ratings' => 0
        ];

        try {

            $pythonPath = "python";

            $scriptPath = base_path(
                'evaluasiGlobal.py'
            );

            $command =
                $pythonPath .
                " \"" .
                $scriptPath .
                "\"";

            $output = shell_exec($command);

            if ($output) {

                $json = json_decode(
                    trim($output),
                    true
                );

                if ($json) {

                    $evaluation = $json;
                }
            }
        } catch (\Exception $e) {

            logger()->error(
                $e->getMessage()
            );
        }

        return view(
            'admin.dashboard',
            compact(
                'totalBooks',
                'totalUsers',
                'totalTransactions',
                'totalSales',
                'evaluation'
            )
        );
    }
    public function exportEvaluasi()
    {
        try {

            $pythonPath = "python";

            $scriptPath = base_path(
                'evaluasiGlobal.py'
            );

            $command =
                $pythonPath .
                ' "' .
                $scriptPath .
                '" export';

            $output = shell_exec($command);

            $json = json_decode(
                trim($output),
                true
            );

            if (
                !$json ||
                !isset($json['filename'])
            ) {

                return back()->with(
                    'error',
                    'Gagal membuat file evaluasi.'
                );
            }

            $file = public_path(
                $json['filename']
            );

            if (!file_exists($file)) {

                return back()->with(
                    'error',
                    'File Excel tidak ditemukan.'
                );
            }

            return response()->download(
                $file
            )->deleteFileAfterSend(true);
        } catch (\Exception $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }
}
