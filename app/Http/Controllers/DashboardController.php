<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return view('dashboard.admin');
        }

        if ($user->hasRole('chef')) {
            return view('dashboard.chef');
        }

        if ($user->hasRole('delivery')) {
            return view('dashboard.delivery');
        }
        if ($user->hasRole('accountant')) {
            return view('dashboard.accountant');
        }

        return redirect()->route('home');
    }
}
