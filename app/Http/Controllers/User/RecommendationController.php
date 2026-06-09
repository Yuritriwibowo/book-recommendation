<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RecommendationController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $pythonPath = "python";
        $scriptPath = base_path('main.py');

        $output = [];
        $returnCode = 0;

        exec(
            "$pythonPath \"$scriptPath\" $userId",
            $output,
            $returnCode
        );

        $json = implode("", $output);

        $data = json_decode($json, true);

        $books = $data['recommendations'] ?? [];
        $neighbors = $data['neighbors'] ?? [];
        $contributions = $data['contributions'] ?? [];
        $predictions = $data['predictions'] ?? [];

        return view(
            'user.recommendations.index',
            compact(
                'books',
                'neighbors',
                'contributions',
                'predictions'
            )
        );
    }
}
