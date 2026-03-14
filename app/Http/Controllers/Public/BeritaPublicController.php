<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaPublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::published()->orderByDesc('tanggal_publish');
        
        if ($request->has('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $berita = $query->paginate(9);
        $latest = Berita::published()->orderByDesc('tanggal_publish')->take(5)->get();
        
        return view('public.berita.index', compact('berita', 'latest'));
    }

    public function show($id)
    {
        $berita = Berita::published()->findOrFail($id);
        $related = Berita::published()
            ->where('id', '!=', $id)
            ->where('kategori', $berita->kategori)
            ->take(3)
            ->get();
            
        return view('public.berita.show', compact('berita', 'related'));
    }
}
