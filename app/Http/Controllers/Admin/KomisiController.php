<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Komisi;
use Illuminate\Http\Request;

class KomisiController extends Controller
{
    public function index()
    {
        $komisi = Komisi::withCount('anggota')->get();
        return view('admin.komisi.index', compact('komisi'));
    }

    public function create()
    {
        return view('admin.komisi.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|string|max:255', 'deskripsi' => 'nullable|string']);
        Komisi::create($request->only('nama', 'deskripsi'));
        return redirect()->route('admin.komisi.index')->with('success', 'Komisi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $komisi = Komisi::findOrFail($id);
        return view('admin.komisi.edit', compact('komisi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama' => 'required|string|max:255', 'deskripsi' => 'nullable|string']);
        Komisi::findOrFail($id)->update($request->only('nama', 'deskripsi'));
        return redirect()->route('admin.komisi.index')->with('success', 'Komisi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Komisi::findOrFail($id)->delete();
        return redirect()->route('admin.komisi.index')->with('success', 'Komisi berhasil dihapus.');
    }
}
