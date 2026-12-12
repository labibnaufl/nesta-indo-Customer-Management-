<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

/**
 * Controller web hanya mengembalikan view (Blade).
 * Seluruh data diambil/dikirim lewat REST API Bagian 1
 * menggunakan fetch() dari browser — tanpa query DB/Eloquent
 * langsung dari sisi web.
 */
class CustomerWebController extends Controller
{
    public function index()
    {
        return view('customers.index');
    }

    public function create()
    {
        return view('customers.create');
    }

    public function show(string $id)
    {
        return view('customers.show', ['id' => $id]);
    }

    public function edit(string $id)
    {
        return view('customers.edit', ['id' => $id]);
    }
}
