<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RecommendationController extends Controller
{
    public function index()
    {
        // =====================================
        // NO CACHE
        // =====================================

        header(
            "Cache-Control: no-cache, no-store, must-revalidate"
        );

        header("Pragma: no-cache");

        header("Expires: 0");

        // =====================================
        // LOGIN USER
        // =====================================

        $userId = Auth::id();

        // =====================================
        // PYTHON
        // =====================================

        $pythonPath = "python";

        $scriptPath = base_path(
            'main.py'
        );

        // =====================================
        // EXEC PYTHON
        // =====================================

        $output = [];

        $returnCode = 0;

        exec(
            "$pythonPath $scriptPath $userId",
            $output,
            $returnCode
        );

        // =====================================
        // DEFAULT BOOKS
        // =====================================

        $books = [];

        // =====================================
        // OUTPUT TO JSON
        // =====================================

        $json = implode(
            "",
            $output
        );

        $decoded = json_decode(
            $json,
            true
        );

        // =====================================
        // VALID JSON
        // =====================================

        if (
            is_array($decoded)
        ) {

            $books = $decoded;
        }

        // =====================================
        // VIEW
        // =====================================

        return view(
            'user.recommendations.index',
            compact('books')
        );
    }
}
