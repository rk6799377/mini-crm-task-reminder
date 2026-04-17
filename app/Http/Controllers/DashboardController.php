<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $assignLeads = Lead::whereNotNull('assigned_to')->count();
        } else {
            $assignLeads = Lead::where('assigned_to', $user->id)->count();
        }

        return view('dashboard', [
            'totalUsers' => User::count(),
            'totalLeads' => Lead::count(),
            'assignLeads' => $assignLeads,
        ]);
    }
}
