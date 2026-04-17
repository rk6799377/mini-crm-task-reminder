<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUsers'  => User::count(),
            'adminCount'  => User::where('role', 'admin')->count(),
            'userCount'   => User::where('role', 'user')->count(),
            'recentUsers' => User::latest()->take(5)->get(),
        ]);
    }
}