<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Komisi;
use App\Models\TindakLanjut;
use App\Models\Disposisi;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengaduan::with(['kategori', 'komisi']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('kategori')) {
            $query->where('ai_kategori', $request->kategori);
        }
        if ($request->filled('komisi')) {
            $query->where('komisi_id', $request->komisi);
        }
        if ($request->filled('urgensi')) {
            $query->where('ai_urgensi', $request->urgensi);
        }
        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }
        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereBetween('created_at', [$request->dari, $request->sampai . ' 23:59:59']);
        }

        $pengaduan = $query->orderByDesc('created_at')->paginate(15);
        $komisiList = Komisi::all();

        return view('staf.pengaduan.index', compact('pengaduan', 'komisiList'));
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::with([
            'kategori', 'komisi', 'lampiran',
            'tindakLanjut.user', 'disposisi.komisiTujuan', 'disposisi.user'
        ])->findOrFail($id);

        $komisiList = Komisi::all();

        return view('staf.pengaduan.show', compact('pengaduan', 'komisiList'));
    }

    public function tindakLanjut(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $request->validate([
            'status' => 'required|in:Diverifikasi,Diproses,Selesai,Ditolak',
            'catatan' => 'required|string',
        ]);

        TindakLanjut::create([
            'pengaduan_id' => $pengaduan->id,
            'user_id' => auth()->id(),
            'status' => $request->status,
            'catatan' => $request->catatan,
            'tanggal' => now(),
        ]);

        $pengaduan->update(['status' => $request->status]);

        return back()->with('success', 'Tindak lanjut berhasil disimpan.');
    }

    public function disposisi(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $request->validate([
            'komisi_tujuan_id' => 'required|exists:komisi,id',
            'alasan' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        Disposisi::create([
            'pengaduan_id' => $pengaduan->id,
            'komisi_asal_id' => $pengaduan->komisi_id,
            'komisi_tujuan_id' => $request->komisi_tujuan_id,
            'alasan' => $request->alasan,
            'catatan' => $request->catatan,
            'user_id' => auth()->id(),
        ]);

        $pengaduan->update([
            'status' => 'Didisposisi',
            'komisi_id' => $request->komisi_tujuan_id,
        ]);

        return back()->with('success', 'Pengaduan berhasil didisposisi.');
    }
}
