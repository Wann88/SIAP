<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pengaduan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::where('is_active', true)->count();
        $totalPengaduan = Pengaduan::count();
        $recentUsers = User::orderByDesc('created_at')->limit(5)->get();
        $recentPengaduan = Pengaduan::orderByDesc('created_at')->limit(5)->get();

        return view('admin.dashboard', compact('totalUsers', 'totalPengaduan', 'recentUsers', 'recentPengaduan'));
    }
}
