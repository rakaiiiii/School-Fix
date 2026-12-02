<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('welcome');
    }

    public function workspace(): RedirectResponse
    {
        $user = auth()->user();

        if (! $user) {
            return redirect()->route('login');
        }

        return match ($user->role) {
            'admin_sistem' => redirect()->route('users.index'),
            'admin_sarpras' => redirect()->route('dashboard'),
            'pimpinan' => redirect()->route('approvals.index'),
            'petugas' => redirect()->route('tasks.index'),
            default => redirect()->route('reports.mine'),
        };
    }
}
