<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class BayuController extends Controller
{
    public function index(): View
    {
        return view('bayu');
    }
}
