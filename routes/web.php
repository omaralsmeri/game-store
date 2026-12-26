<?php
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

Route::view('/offers', 'offers')->name('offers');

Route::resource('games', GameController::class)->only(['index', 'show']);
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [GameController::class, 'dashboard'])
        ->name('dashboard');

});

Route::fallback(function () {
    return response()->view('not-found', [], 404);
});