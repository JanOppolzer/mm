<?php

use App\Http\Controllers\LocalLoginController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'welcome')->name('welcome')->middleware('guest');

Route::middleware('auth')->group(function (): void {
    Route::livewire('home', 'home')->name('home');

    Route::livewire('users', 'users.index')->name('users.index');
    Route::livewire('users/{user}', 'users.show')->name('users.show')->withTrashed();
    Route::livewire('users/{user}/federations', 'users.federations')->name('users.federations')->withTrashed();
    Route::livewire('users/{user}/entities', 'users.entities')->name('users.entities')->withTrashed();
});

if (App::environment('local')) {
    Route::post('local-login', [LocalLoginController::class, 'login'])->name('local-login');
    Route::get('local-logout', [LocalLoginController::class, 'logout'])->name('local-logout');
}
