<?php

use App\Http\Controllers\Web\CustomerWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('customers.index');
});

Route::get('/customers', [CustomerWebController::class, 'index'])->name('customers.index');
Route::get('/customers/create', [CustomerWebController::class, 'create'])->name('customers.create');
Route::get('/customers/{id}', [CustomerWebController::class, 'show'])->name('customers.show');
Route::get('/customers/{id}/edit', [CustomerWebController::class, 'edit'])->name('customers.edit');
