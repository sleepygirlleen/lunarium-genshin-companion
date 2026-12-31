<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\ArtefactController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\JokiController;
use App\Http\Controllers\TopupController;
use App\Http\Controllers\WeaponController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('characters', CharacterController::class)->only('index');
Route::resource('weapons', WeaponController::class)->only('index');
Route::resource('artefacts', ArtefactController::class)->only('index');

Route::get('topups/create', [TopupController::class, 'create'])->name('topups.create');
Route::post('topups', [TopupController::class, 'store'])->name('topups.store');
Route::get('jokis/create', [JokiController::class, 'create'])->name('jokis.create');
Route::post('jokis/store', [JokiController::class, 'store'])->name('jokis.store');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('characters', CharacterController::class)->except(['index', 'show']);
    Route::resource('weapons', WeaponController::class)->except(['index', 'show']);
    Route::resource('accounts', AccountController::class);
    Route::resource('artefacts', ArtefactController::class)->except('index');

    Route::get('topups', [TopupController::class, 'index'])->name('topups.index');
    Route::get('jokis', [JokiController::class, 'index'])->name('jokis.index');
    Route::post('payment/joki/confirm/{id}', [JokiController::class, 'confirmJokiPayment'])->name('payment.joki.confirm');
    Route::post('payment/topup/confirm/{id}', [TopupController::class, 'confirmTopUpPayment'])->name('payment.topup.confirm');
});

Route::get('characters/{character}', [CharacterController::class, 'show'])->name('characters.show');
Route::get('weapons/{weapon}', [WeaponController::class, 'show'])->name('weapons.show');
