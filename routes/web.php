<?php

use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'index']);

Route::get('/start/view/{name}/{agep}', [WelcomeController::class, 'start'])->where(['name' => '[A-Za-z]+', 'agep
' => '[0-9]^2'])
    ->name('start.persons');

Route::get('/start-{n?}', function ($n = "") {
    return "<h1>Hello {$n}, I am your first route</h1>";
});

Route::get('/start-view-{n?}', function ($n = "") {
    return view('start', ['name' => $n]);
});

// Route::get('/activities', function () {
//     return view('activities');
// });

Route::get('/user/create', [WelcomeController::class, 'create'])->name('user.create');

Route::post('/user/store', [WelcomeController::class, 'store'])->name('user.store');