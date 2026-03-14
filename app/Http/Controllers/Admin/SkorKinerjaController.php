<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SkorKinerja;
use App\Models\AnggotaDprd;
use App\Services\SkorKinerjaService;
use Illuminate\Http\Request;

class SkorKinerjaController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->input('periode', now()->format('Y-m'));

        $skorList = SkorKinerja::with('anggotaDprd.komisi')
            ->where('periode', $periode)
            ->orderByDesc('skor_total')
            ->get();

        // Get distinct periods for dropdown
        $periodes = SkorKinerja::selectRaw('DISTINCT periode')
            ->orderByDesc('periode')
            ->pluck('periode');

        return view('admin.skor-kinerja.index', compact('skorList', 'periode', 'periodes'));
    }

    public function recalculate(Request $request)
    {
        $periode = $request->input('periode', now()->format('Y-m'));

        $results = SkorKinerjaService::hitungSemua($periode);

        return redirect()->route('admin.skor-kinerja.index', ['periode' => $periode])
            ->with('success', 'Skor kinerja berhasil dihitung ulang untuk ' . count($results) . ' anggota.');
    }
}
