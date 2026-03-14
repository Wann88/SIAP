<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\JadwalRapat;
use App\Models\Komisi;
use Illuminate\Http\Request;

class JadwalRapatController extends Controller
{
    public function index(Request $request)
    {
        $query = JadwalRapat::with('komisi');

        if ($request->filled('komisi')) {
            $query->where('komisi_id', $request->komisi);
        }
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        $jadwal = $query->orderByDesc('tanggal')->paginate(15);
        $komisiList = Komisi::all();

        return view('staf.jadwal.index', compact('jadwal', 'komisiList'));
    }

    public function create()
    {
        $komisi = Komisi::all();
        return view('staf.jadwal.create', compact('komisi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_rapat' => 'required|string|max:255',
            'komisi_id' => 'required|exists:komisi,id',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'nullable',
            'lokasi' => 'required|string|max:255',
            'agenda' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        JadwalRapat::create($validated);

        return redirect()->route('staf.jadwal.index')->with('success', 'Jadwal rapat berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $jadwal = JadwalRapat::findOrFail($id);
        $komisi = Komisi::all();
        return view('staf.jadwal.edit', compact('jadwal', 'komisi'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_rapat' => 'required|string|max:255',
            'komisi_id' => 'required|exists:komisi,id',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'nullable',
            'lokasi' => 'required|string|max:255',
            'agenda' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        JadwalRapat::findOrFail($id)->update($validated);

        return redirect()->route('staf.jadwal.index')->with('success', 'Jadwal rapat berhasil diperbarui.');
    }

    public function destroy($id)
    {
        JadwalRapat::findOrFail($id)->delete();
        return redirect()->route('staf.jadwal.index')->with('success', 'Jadwal rapat berhasil dihapus.');
    }
}
