@extends('layouts.guest')
@section('title', $berita->judul . ' - Berita DPRD')

@section('content')
<article style="background: #fff; padding: 4rem 0;">
    <div class="container" style="max-width: 900px;">
        <div style="margin-bottom: 2.5rem;">
            <a href="{{ route('berita.index') }}" style="color: #2563eb; text-decoration: none; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                ← Kembali ke Berita
            </a>
            <div style="margin-top: 1.5rem; display: flex; gap: 1rem; align-items: center; margin-bottom: 1rem;">
                <span style="background: #eff6ff; color: #2563eb; padding: 0.25rem 0.75rem; border-radius: 99px; font-size: 0.8rem; font-weight: 600;">{{ $berita->kategori }}</span>
                <span style="color: #94a3b8; font-size: 0.9rem;">{{ $berita->tanggal_publish->format('d F Y') }}</span>
                <span style="color: #cbd5e1;">•</span>
                <span style="color: #94a3b8; font-size: 0.9rem;">Admin DPRD</span>
            </div>
            <h1 style="font-size: 2.5rem; font-weight: 800; color: #1e293b; line-height: 1.25; margin-bottom: 1.5rem;">{{ $berita->judul }}</h1>
        </div>

        @if($berita->thumbnail)
            <div style="margin-bottom: 2.5rem; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                <img src="{{ asset('storage/'.$berita->thumbnail) }}" style="width: 100%; display: block;">
            </div>
        @endif

        <div style="font-size: 1.15rem; color: #334155; line-height: 1.8; margin-bottom: 3rem;">
            {!! nl2br(e($berita->isi)) !!}
        </div>

        <div style="border-top: 1px solid #e2e8f0; padding-top: 3rem; margin-top: 4rem;">
            <h3 style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin-bottom: 2rem;">Berita Terkait</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.5rem;">
                @foreach($related as $rb)
                <a href="{{ route('berita.show', $rb->id) }}" style="text-decoration: none; group">
                    <div style="border-radius: 12px; overflow: hidden; margin-bottom: 1rem;">
                        @if($rb->thumbnail)
                            <img src="{{ asset('storage/'.$rb->thumbnail) }}" style="width: 100%; height: 160px; object-fit: cover;">
                        @else
                            <div style="width: 100%; height: 160px; background: #f1f5f9;"></div>
                        @endif
                    </div>
                    <h4 style="font-size: 1rem; font-weight: 700; color: #1e293b; line-height: 1.4; transition: 0.2s color;" onmouseover="this.style.color='#2563eb'" onmouseout="this.style.color='#1e293b'">{{ $rb->judul }}</h4>
                    <span style="font-size: 0.8rem; color: #94a3b8;">{{ $rb->tanggal_publish->format('d M Y') }}</span>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</article>
@endsection
