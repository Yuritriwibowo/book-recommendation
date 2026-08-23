<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class CalculationController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'user')
                    ->orderBy('id')
                    ->get();

        return view(
            'admin.calculation',
            [
                'users' => $users,
                'result' => null
            ]
        );
    }

    public function calculate()
    {
        $userId = request('user_id');

        $users = User::where('role','user')
                    ->orderBy('id')
                    ->get();

        $python = "python";

        $script = base_path('main.py');

        $command = $python .
                   ' "' .
                   $script .
                   '" ' .
                   $userId;

        $output = shell_exec($command);

        $result = json_decode($output, true);
        $ratingCount = 0;
        $averageRating = 0;

        if (isset($result['contributions'])) {

            $ratingCount = count($result['contributions']);

            if ($ratingCount > 0) {

                $means = array_column(
                    $result['contributions'],
                    'mean'
                );

                $averageRating = round(
                    array_sum($means) / count($means),
                    2
                );

            }

        }

        return view(
            'admin.calculation',
            [
                'users'=>$users,
                'result'=>$result,
                'selectedUser'=>$userId,
                'ratingCount'=>$ratingCount,
                'averageRating'=>$averageRating

            ]
        );
    }
}