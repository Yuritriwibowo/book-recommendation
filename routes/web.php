<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Auth\AdminLoginController;


use App\Http\Controllers\ShopController;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\UserBookController;
use App\Http\Controllers\User\UserTransactionController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\User\RatingController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\RecommendationController;
use App\Http\Controllers\Admin\CalculationController;

use App\Http\Controllers\User\Auth\UserLoginController;
use App\Http\Controllers\User\Auth\UserRegisterController;


/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('password.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    if (Auth::check()) {

        if (Auth::user()->role == 'admin') {

            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('user.dashboard');
    }

    return app(App\Http\Controllers\ShopController::class)->index();
});


/*
|--------------------------------------------------------------------------
| PUBLIC BOOK STORE
|--------------------------------------------------------------------------
*/

// ==========================
// HOME
// ==========================

Route::get('/', [ShopController::class, 'index'])->name('home');

// ==========================
// BOOKS
// ==========================

Route::get(
    '/books',
    [ShopController::class, 'index']
)->name('books.index');

// ==========================
// BOOK DETAIL
// ==========================

Route::get(
    '/books/{book}',
    [ShopController::class, 'show']
)->name('books.show');

/*
|--------------------------------------------------------------------------
| USER AUTH
|--------------------------------------------------------------------------
*/

Route::prefix('user')
    ->name('user.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | LOGIN
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/login',
            [UserLoginController::class, 'create']
        )->name('login');

        Route::post(
            '/login',
            [UserLoginController::class, 'store']
        )->name('login.store');

        /*
        |--------------------------------------------------------------------------
        | REGISTER
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/register',
            function () {

                return view('user.auth.register');
            }
        )->name('register');

        Route::post(
            '/register',
            [UserRegisterController::class, 'store']
        )->name('register.store');

        /*
        |--------------------------------------------------------------------------
        | LOGOUT
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/logout',
            [UserLoginController::class, 'destroy']
        )->name('logout');
    });


/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | LOGIN
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/login',
            [AdminLoginController::class, 'create']
        )->name('login');

        Route::post(
            '/login',
            [AdminLoginController::class, 'store']
        )->name('login.store');

        /*
        |--------------------------------------------------------------------------
        | LOGOUT
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/logout',
            [AdminLoginController::class, 'destroy']
        )->name('logout');

    });

/*
|--------------------------------------------------------------------------
| ADMIN ROUTE
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {




        /*
        |--------------------------------------------------------------------------
        | CALCULATION
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/calculation',
            [CalculationController::class, 'index']
        )->name('calculation');

        Route::post(
            '/calculation',
            [CalculationController::class,'calculate']
        )->name('calculation.calculate');

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard',
            [DashboardController::class, 'index']
        )->name('dashboard');
        
        /*
        |--------------------------------------------------------------------------
        | EVALUATION
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/evaluation',
            [DashboardController::class,'evaluation']
        )->name('evaluation');

        Route::post(
            '/evaluation/generate',
            [DashboardController::class,'generateEvaluation']
        )->name('generateEvaluation');

        Route::get(
            '/export-evaluasi',
            [DashboardController::class,'exportEvaluasi']
        )->name('exportEvaluasi');

        /*
        |--------------------------------------------------------------------------
        | BOOK CRUD
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'books',
            BookController::class
        );

        /*
        |--------------------------------------------------------------------------
        | USERS
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/users',
            [UserController::class, 'index']
        )->name('users.index');

        /*
        |--------------------------------------------------------------------------
        | TRANSACTIONS
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/transactions',
            [TransactionController::class, 'index']
        )->name('transactions.index');

        Route::get(
            '/transactions/{transaction}',
            [TransactionController::class, 'show']
        )->name('transactions.show');

        /*
        |--------------------------------------------------------------------------
        | IMPORT DATASET
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/import',
            [ImportController::class, 'index']
        )->name('import.index');

        Route::post(
            '/import/books',
            [ImportController::class, 'importBooks']
        )->name('import.books');

        Route::post(
            '/import/ratings',
            [ImportController::class, 'importRatings']
        )->name('import.ratings');

        Route::post(
            '/import/users',
            [ImportController::class, 'importUsers']
        )->name('import.users');
    });

/*
|--------------------------------------------------------------------------
| USER ROUTE
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard',
            [UserDashboardController::class, 'index']
        )->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | BOOKS
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/books',
            [UserBookController::class, 'index']
        )->name('books.index');

        Route::get(
            '/books/{book}',
            [UserBookController::class, 'show']
        )->name('books.show');

        /*
        |--------------------------------------------------------------------------
        | CART
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/cart',
            [CartController::class, 'index']
        )->name('cart.index');

        Route::post(
            '/cart/add/{book}',
            [CartController::class, 'add']
        )->name('cart.add');

        Route::delete(
            '/cart/remove/{id}',
            [CartController::class, 'remove']
        )->name('cart.remove');

        /*
        |--------------------------------------------------------------------------
        | CHECKOUT CART
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/checkout/cart',
            [UserTransactionController::class, 'checkoutCart']
        )->name('checkout.cart');

        /*
        |--------------------------------------------------------------------------
        | CHECKOUT SINGLE BOOK
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/checkout/{book}',
            [UserTransactionController::class, 'checkout']
        )->name('checkout');

        /*
        |--------------------------------------------------------------------------
        | RATING PAGE
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/rating/{transactionId}',
            [RatingController::class, 'page']
        )->name('rating.page');


        /*
|--------------------------------------------------------------------------
| PAYMENT
|--------------------------------------------------------------------------
*/

        Route::get(
            '/payment',
            [PaymentController::class, 'index']
        )->name('payment');

        Route::post(
            '/payment/process',
            [PaymentController::class, 'process']
        )->name('payment.process');

        Route::get(
            '/payment/success/{transaction}',
            [PaymentController::class, 'success']
        )->name('payment.success');
        /*
        |--------------------------------------------------------------------------
        | SUBMIT RATING
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/rating/submit',
            [RatingController::class, 'submit']
        )->name('rating.submit');

        /*
        |--------------------------------------------------------------------------
        | HISTORY
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/history',
            [UserTransactionController::class, 'history']
        )->name('history');

        /*
        |--------------------------------------------------------------------------
        | RECOMMENDATION
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/recommendation',
            [RecommendationController::class, 'index']
        )->name('recommendation');
    });

/*
|--------------------------------------------------------------------------
| DEFAULT AUTH
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
