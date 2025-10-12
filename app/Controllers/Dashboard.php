<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function __construct()
    {
        // Check if user is logged in
        if (!session()->get('logged_in')) {
            header('Location: ' . base_url('auth'));
            exit();
        }
    }

    public function index()
    {
        // Load dashboard view
        return view('dashboard/index');
    }
}