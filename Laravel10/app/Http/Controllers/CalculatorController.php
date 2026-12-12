<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    // Menampilkan halaman Kalkulator & Simulasi Finansial
    public function index()
    {
        return view('calculator');
    }
}

