<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\KegiatanMandiri;
use App\Models\AnggotaDprd;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function index()
    {
        $anggota = AnggotaDprd::where('user_id', auth()->id())->firstOrFail();
        $kegiatan = KegiatanMandiri::where('anggota_dprd_id', $anggota->id)
            ->orderByDesc('tanggal')
            ->paginate(15);

        return view('anggota.kegiatan.index', compact('kegiatan', 'anggota'));
    }

    public function create()
    {
        return view('anggota.kegiatan.create');
    }

    public function store(Request $request)
    {
        $anggota = AnggotaDprd::where('user_id', auth()->id())->firstOrFail();

        $validated = $request->validate([
            'jenis' => 'required|in:Reses,Kunjungan Lapangan,Sosialisasi Perda,Pertemuan Konstituen,Lainnya',
            'tanggal' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        KegiatanMandiri::create(array_merge($validated, [
            'anggota_dprd_id' => $anggota->id,
        ]));

        return redirect()->route('anggota.kegiatan.index')
            ->with('success', 'Kegiatan berhasil ditambahkan.');
    }
}
