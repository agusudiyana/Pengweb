<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class AgusControler extends Controller
{
    public function index(): View
    {
        return view('agus');
    }
}
