<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        // Pastikan ini me-load view yang benar
        return view('dashboard_view');
    }
}