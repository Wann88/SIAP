<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index()
    {
        $berita = Berita::orderByDesc('created_at')->paginate(10);
        return view('staf.berita.index', compact('berita'));
    }

    public function create()
    {
        return view('staf.berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'kategori' => 'required',
            'isi' => 'required',
            'thumbnail' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required',
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();
        $data['tanggal_publish'] = $request->status === 'Published' ? now() : null;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('berita', 'public');
        }

        Berita::create($data);

        return redirect()->route('staf.berita.index')->with('success', 'Berita berhasil ditambahkan');
    }

    public function edit(Berita $berita)
    {
        return view('staf.berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'kategori' => 'required',
            'isi' => 'required',
            'thumbnail' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required',
        ]);

        $data = $request->all();
        if ($request->status === 'Published' && !$berita->tanggal_publish) {
            $data['tanggal_publish'] = now();
        }

        if ($request->hasFile('thumbnail')) {
            if ($berita->thumbnail) Storage::disk('public')->delete($berita->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('berita', 'public');
        }

        $berita->update($data);

        return redirect()->route('staf.berita.index')->with('success', 'Berita berhasil diperbarui');
    }

    public function destroy(Berita $berita)
    {
        if ($berita->thumbnail) Storage::disk('public')->delete($berita->thumbnail);
        $berita->delete();
        return redirect()->route('staf.berita.index')->with('success', 'Berita berhasil dihapus');
    }
}
