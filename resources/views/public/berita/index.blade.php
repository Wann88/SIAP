@extends('layouts.guest')
@section('title', 'Berita & Pengumuman - DPRD Kota Banjarmasin')

@section('content')
<section class="hero-section" style="padding: 4rem 0 3rem; background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);">
    <div class="container" style="text-align: center;">
        <h1 style="font-size: 2.5rem; color: #1e293b; margin-bottom: 1rem; font-weight: 800;">Warta & Pengumuman</h1>
        <p style="color: #64748b; font-size: 1.1rem; max-width: 700px; margin: 0 auto;">Dapatkan update terbaru mengenai kegiatan, pengumuman resmi, dan produk legislasi dari DPRD Kota Banjarmasin.</p>
    </div>
</section>

<section style="padding: 3rem 0; background: #fff;">
    <div class="container">
        <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
            <!-- Main Content -->
            <div style="flex: 1; min-width: 300px;">
                <!-- Filter -->
                <div style="display:flex; gap: 0.75rem; margin-bottom: 2rem; overflow-x: auto; padding-bottom: 0.5rem;">
                    <a href="{{ route('berita.index') }}" class="btn {{ !request('kategori') ? 'btn-primary' : 'btn-secondary' }}" style="padding: 0.5rem 1.25rem; white-space:nowrap; border:1px solid #e2e8f0;">Semua</a>
                    <a href="{{ route('berita.index', ['kategori' => 'Kegiatan']) }}" class="btn {{ request('kategori') == 'Kegiatan' ? 'btn-primary' : 'btn-secondary' }}" style="padding: 0.5rem 1.25rem; white-space:nowrap; border:1px solid #e2e8f0;">Kegiatan</a>
                    <a href="{{ route('berita.index', ['kategori' => 'Pengumuman']) }}" class="btn {{ request('kategori') == 'Pengumuman' ? 'btn-primary' : 'btn-secondary' }}" style="padding: 0.5rem 1.25rem; white-space:nowrap; border:1px solid #e2e8f0;">Pengumuman</a>
                    <a href="{{ route('berita.index', ['kategori' => 'Produk Legislasi']) }}" class="btn {{ request('kategori') == 'Produk Legislasi' ? 'btn-primary' : 'btn-secondary' }}" style="padding: 0.5rem 1.25rem; white-space:nowrap; border:1px solid #e2e8f0;">Legislasi</a>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
                    @forelse($berita as $b)
                    <div style="background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; transition: 0.3s transform, 0.3s box-shadow;" onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 10px 15px -3px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='none';this.style.boxShadow='none'">
                        @if($b->thumbnail)
                            <img src="{{ asset('storage/'.$b->thumbnail) }}" style="width: 100%; height: 200px; object-fit: cover;">
                        @else
                            <div style="width: 100%; height: 200px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #94a3b8;">
                                <span style="font-size: 2rem;">📰</span>
                            </div>
                        @endif
                        <div style="padding: 1.5rem;">
                            <div style="display:flex; justify-content:space-between; margin-bottom: 0.75rem; font-size: 0.8rem;">
                                <span style="color: #2563eb; font-weight: 600;">{{ $b->kategori }}</span>
                                <span style="color: #94a3b8;">{{ $b->tanggal_publish->format('d M Y') }}</span>
                            </div>
                            <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem; line-height: 1.3;">{{ $b->judul }}</h3>
                            <p style="color: #64748b; font-size: 0.95rem; margin-bottom: 1.5rem; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;">{{ Str::limit(strip_tags($b->isi), 120) }}</p>
                            <a href="{{ route('berita.show', $b->id) }}" style="color: #2563eb; text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
                                Selengkapnya <span>→</span>
                            </a>
                        </div>
                    </div>
                    @empty
                    <div style="grid-column: 1/-1; text-align: center; padding: 4rem 0;">
                        <span style="font-size: 3rem;">📭</span>
                        <p style="color: #64748b; margin-top: 1rem;">Belum ada berita untuk kategori ini.</p>
                    </div>
                    @endforelse
                </div>

                <div style="margin-top: 3rem;">
                    {{ $berita->links() }}
                </div>
            </div>

            <!-- Sidebar -->
            <div style="width: 320px; min-width: 300px;">
                <div style="background: #f8fafc; border-radius: 12px; padding: 1.5rem; border: 1px solid #e2e8f0; position: sticky; top: 100px;">
                    <h4 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 1.25rem; color: #1e293b; display: flex; align-items: center; gap: 0.5rem;">
                        🔥 Terbaru
                    </h4>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        @foreach($latest as $lb)
                        <a href="{{ route('berita.show', $lb->id) }}" style="display: flex; gap: 0.75rem; text-decoration: none; align-items: flex-start;">
                            <div style="width: 60px; height: 60px; border-radius: 8px; overflow: hidden; flex-shrink: 0;">
                                @if($lb->thumbnail)
                                    <img src="{{ asset('storage/'.$lb->thumbnail) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <div style="width: 100%; height: 100%; background: #e2e8f0;"></div>
                                @endif
                            </div>
                            <div>
                                <h5 style="font-size: 0.9rem; font-weight: 600; color: #1e293b; margin: 0 0 0.25rem; line-height: 1.2;">{{ Str::limit($lb->judul, 45) }}</h5>
                                <span style="font-size: 0.75rem; color: #94a3b8;">{{ $lb->tanggal_publish->format('d M Y') }}</span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
