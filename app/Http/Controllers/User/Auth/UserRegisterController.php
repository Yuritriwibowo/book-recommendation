<?php

namespace App\Http\Controllers\User\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserRegisterController extends Controller
{
    public function create()
    {
        return view('user.auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([

            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users'
            ],

            'location' => [
                'required',
                'string',
                'max:255'
            ],

            'age' => [
                'required',
                'integer',
                'min:1',
                'max:100'
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults()
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | GENERATE MANUAL ID
        |--------------------------------------------------------------------------
        */

        $newId = User::max('id') + 1;

        /*
        |--------------------------------------------------------------------------
        | CREATE USER
        |--------------------------------------------------------------------------
        */

        $user = User::create([

            'id' => $newId,

            'name' => $request->name,

            'email' => $request->email,

            'location' => $request->location,

            'age' => $request->age,

            'role' => 'user',

            'password' => Hash::make($request->password),

        ]);

        /*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

        Auth::loginUsingId($user->id);

        /*
|--------------------------------------------------------------------------
| REGENERATE SESSION
|--------------------------------------------------------------------------
*/

        $request->session()->regenerate();

        /*
|--------------------------------------------------------------------------
| REDIRECT USER
|--------------------------------------------------------------------------
*/

        return redirect()->route('user.dashboard');
    }
}
