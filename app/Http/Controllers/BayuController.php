<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class BayuController extends Controller
{
    /**
     * Tampilkan halaman selamat datang Bayu.
     */
    public function index(): View
    {
        return view('bayu');
    }
}
