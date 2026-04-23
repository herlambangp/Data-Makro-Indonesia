<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman utama dashboard BPS.
     */
    public function index()
    {
        return view('dashboard.index');
    }
}
