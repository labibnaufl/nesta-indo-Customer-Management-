<?php

use Illuminate\Support\Facades\Route;

/*
 * Frontend React SPA: Laravel hanya menyajikan satu entry view,
 * seluruh data diambil lewat REST API (/api/*) dari React.
 * Tanpa query DB/Eloquent langsung dari sisi web.
 */

Route::get('/{any?}', function () {
    return view('app');
})->where('any', '^(customers(\\/.*)?)?$');
