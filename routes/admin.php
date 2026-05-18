<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])

    ->group(function () {
        Route::view('dashboard', 'dashboard')->name('dashboard');
    });


Route::middleware(['auth', 'verified'])
    ->prefix('admin')
    ->group(function () {

    });