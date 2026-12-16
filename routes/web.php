<?php

use App\Http\Controllers\LocalLoginController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'welcome')->name('welcome')->middleware('guest');

Route::middleware('auth')->group(function (): void {
    Route::livewire('home', 'home')->name('home');
});

if (App::environment('local')) {
    Route::post('local-login', [LocalLoginController::class, 'login'])->name('local-login');
    Route::get('local-logout', [LocalLoginController::class, 'logout'])->name('local-logout');
}
