<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Pengaduan::whereDate('created_at', today())->count();
        $thisWeek = Pengaduan::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $thisMonth = Pengaduan::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();

        $perStatus = Pengaduan::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $darurat = Pengaduan::where('ai_urgensi', 'Darurat')
            ->whereNotIn('status', ['Selesai', 'Ditolak'])
            ->count();

        $terbaru = Pengaduan::with('kategori')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $trenMingguan = Pengaduan::selectRaw('WEEK(created_at) as minggu, COUNT(*) as total')
            ->where('created_at', '>=', now()->subWeeks(8))
            ->groupByRaw('WEEK(created_at)')
            ->orderByRaw('WEEK(created_at)')
            ->get();

        return view('staf.dashboard', compact(
            'today', 'thisWeek', 'thisMonth', 'perStatus', 'darurat', 'terbaru', 'trenMingguan'
        ));
    }
}
