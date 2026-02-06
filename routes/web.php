<?php

use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::controller(PublicPageController::class)
    ->group(function () {
        Route::get('/', 'home')->name('home');
    });
