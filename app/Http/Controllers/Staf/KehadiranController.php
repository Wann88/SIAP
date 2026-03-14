<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\JadwalRapat;
use App\Models\KehadiranRapat;
use App\Models\AnggotaDprd;
use Illuminate\Http\Request;

class KehadiranController extends Controller
{
    public function show($jadwalId)
    {
        $jadwal = JadwalRapat::with(['komisi', 'kehadiran.anggotaDprd'])->findOrFail($jadwalId);
        $allAnggota = AnggotaDprd::all();

        // Get existing attendance
        $existing = $jadwal->kehadiran->pluck('status', 'anggota_dprd_id')->toArray();

        return view('staf.kehadiran.show', compact('jadwal', 'allAnggota', 'existing'));
    }

    public function store(Request $request, $jadwalId)
    {
        $jadwal = JadwalRapat::findOrFail($jadwalId);

        $validated = $request->validate([
            'kehadiran' => 'required|array',
            'kehadiran.*.anggota_id' => 'required|exists:anggota_dprd,id',
            'kehadiran.*.status' => 'required|in:Hadir,Tidak Hadir,Izin',
            'kehadiran.*.keterangan' => 'nullable|string',
        ]);

        foreach ($validated['kehadiran'] as $item) {
            KehadiranRapat::updateOrCreate(
                [
                    'jadwal_rapat_id' => $jadwal->id,
                    'anggota_dprd_id' => $item['anggota_id'],
                ],
                [
                    'status' => $item['status'],
                    'keterangan' => $item['keterangan'] ?? null,
                ]
            );
        }

        return redirect()->route('staf.kehadiran.show', $jadwal->id)
            ->with('success', 'Kehadiran berhasil disimpan.');
    }
}
