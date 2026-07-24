<?php

namespace App\Http\Controllers;

use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard',[
            'totalUser'=>User::count(),
            'totalOps'=>0,
            'totalGakkum'=>0,
            'totalRegident'=>0,
        ]);
    }
}