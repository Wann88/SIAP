<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanKomisiController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if (!$user->anggotaDprd) {
            return redirect()->route('anggota.dashboard')->with('error', 'Profil Anggota DPRD tidak ditemukan.');
        }

        $komisiId = $user->anggotaDprd->komisi_id;
        $pengaduan = Pengaduan::where('komisi_id', $komisiId)
            ->with(['kategori', 'komisi'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('anggota.pengaduan.index', compact('pengaduan'));
    }

    public function show($id)
    {
        $user = auth()->user();
        $komisiId = $user->anggotaDprd->komisi_id;
        
        $pengaduan = Pengaduan::where('komisi_id', $komisiId)
            ->with(['tindakLanjut.user', 'disposisi.komisiAsal', 'disposisi.komisiTujuan'])
            ->findOrFail($id);
            
        return view('anggota.pengaduan.show', compact('pengaduan'));
    }
}
