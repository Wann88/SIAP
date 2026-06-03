@extends('layouts.guest')
@section('title', 'Tracking Pengaduan')

@section('content')
<style>
    /* ===== STEPPER CSS ===== */
    .stepper-container { display: flex; justify-content: space-between; position: relative; margin: 2rem 0 3rem; padding: 0 1rem; }
    .stepper-container::before { content: ''; position: absolute; top: 1.25rem; left: 10%; right: 10%; height: 4px; background: #e2e8f0; z-index: 1; border-radius: 4px; }
    .step-item { position: relative; z-index: 2; text-align: center; flex: 1; }
    .step-dot { width: 40px; height: 40px; background: white; border: 4px solid #e2e8f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.75rem; font-weight: 800; color: #94a3b8; transition: all 0.3s; box-shadow: 0 0 0 4px white; }
    .step-item.active .step-dot { border-color: #3b82f6; color: #3b82f6; transform: scale(1.1); box-shadow: 0 0 20px rgba(59, 130, 246, 0.4), 0 0 0 4px white; }
    .step-item.completed .step-dot { background: #3b82f6; border-color: #3b82f6; color: white; }
    .step-label { font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; transition: all 0.3s; }
    .step-item.active .step-label { color: #1e293b; font-size: 0.8rem; }
    .step-item.completed .step-label { color: #3b82f6; }

    @media (max-width: 600px) {
        .step-label { display: none; }
        .step-item.active .step-label { display: block; position: absolute; width: 100px; left: 50%; transform: translateX(-50%); margin-top: 0.5rem; }
    }
</style>

<div class="page-hero">
    <h2>🔍 Tracking Pengaduan</h2>
    <p>Cek status pengaduan Anda menggunakan Nomor Tiket atau NIK</p>
</div>

<div class="container" style="max-width: 800px;">
    <div class="card shadow-sm">
        <form action="{{ route('pengaduan.track-result') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Masukkan Nomor Tiket atau NIK</label>
                <div style="display: flex; gap: 0.75rem;">
                    <input type="text" name="search" class="form-input" placeholder="Contoh: SIAP-20260314-0001 atau NIK 16 digit" value="{{ $pengaduan->ticket_number ?? old('search') }}" required>
                    <button type="submit" class="btn btn-primary" style="white-space: nowrap;">🔍 Cari Laporan</button>
                </div>
            </div>
        </form>
    </div>

    @if(isset($pengaduan))
    {{-- VISUAL STEPPER --}}
    @php
        $statuses = ['Diterima', 'Diverifikasi', 'Didisposisi', 'Diproses', 'Selesai'];
        $icons = ['📩', '⚖️', '📋', '⚙️', '✅'];
        $currentIndex = array_search($pengaduan->status, $statuses);
        
        // Handle 'Ditolak' or unknown status
        if ($currentIndex === false && $pengaduan->status !== 'Ditolak') $currentIndex = 0;
    @endphp

    @if($pengaduan->status !== 'Ditolak')
    <div class="stepper-container">
        @foreach($statuses as $index => $status)
        <div class="step-item {{ $index < $currentIndex ? 'completed' : ($index === $currentIndex ? 'active' : '') }}">
            <div class="step-dot">{{ $index < $currentIndex ? '✓' : $icons[$index] }}</div>
            <div class="step-label">{{ $status }}</div>
        </div>
        @endforeach
    </div>
    @else
    <div class="alert alert-error" style="margin: 2rem 0; border-radius: 16px; padding: 1.5rem;">
        <div style="font-size: 2rem;">🚫</div>
        <div>
            <strong style="display: block; font-size: 1.1rem;">Pengaduan Ditolak</strong>
            <p style="opacity: 0.9;">Mohon maaf, pengaduan Anda tidak dapat kami proses karena alasan tertentu. Silakan hubungi admin untuk informasi lebih lanjut.</p>
        </div>
    </div>
    @endif

    <div class="card" style="margin-top: 1rem; border-top: 4px solid #3b82f6;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
            <h3 style="font-size: 1.25rem; font-weight: 800; color: #1e293b;">📋 Detail Pengaduan</h3>
            <span class="badge {{ match($pengaduan->status) { 'Diterima' => 'badge-blue', 'Diverifikasi' => 'badge-yellow', 'Didisposisi' => 'badge-purple', 'Diproses' => 'badge-orange', 'Selesai' => 'badge-green', 'Ditolak' => 'badge-red', default => 'badge-gray' } }}" style="padding: 0.5rem 1rem; font-size: 0.85rem;">{{ $pengaduan->status }}</span>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            <div>
                <p style="font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin-bottom: 0.25rem;">Nomor Tiket</p>
                <p style="font-weight: 800; color: #2563eb; font-size: 1.1rem;">{{ $pengaduan->ticket_number }}</p>
            </div>
            <div>
                <p style="font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin-bottom: 0.25rem;">Tanggal Masuk</p>
                <p style="font-weight: 600;">{{ $pengaduan->created_at->format('d M Y, H:i') }}</p>
            </div>
            <div>
                <p style="font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin-bottom: 0.25rem;">Kategori Laporan</p>
                <p style="font-weight: 600;">{{ $pengaduan->ai_kategori ?? $pengaduan->kategori?->nama ?? '-' }}</p>
            </div>
            <div>
                <p style="font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin-bottom: 0.25rem;">Tingkat Urgensi</p>
                <span class="badge {{ match($pengaduan->ai_urgensi) { 'Darurat' => 'badge-red', 'Perlu Perhatian' => 'badge-yellow', default => 'badge-green' } }}">{{ $pengaduan->ai_urgensi }}</span>
            </div>
        </div>

        <div style="background: #f8fafc; padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; border-left: 4px solid #e2e8f0;">
            <p style="font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin-bottom: 0.5rem;">Isi Laporan</p>
            <p style="font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">{{ $pengaduan->judul }}</p>
            <p style="color: #475569; font-size: 0.95rem; line-height: 1.6;">{{ $pengaduan->isi }}</p>
        </div>

        @php
            $timelineItems = collect();

            foreach($pengaduan->tindakLanjut as $tl) {
                $timelineItems->push([
                    'title' => $tl->status,
                    'color' => '#2563eb',
                    'catatan' => $tl->catatan,
                    'user' => $tl->user?->name ?? 'Sistem',
                    'created_at' => $tl->created_at,
                ]);
            }

            foreach($pengaduan->disposisi as $disp) {
                // Sembunyikan catatan untuk disposisi otomatis agar tidak duplikat dengan catatan verifikasi
                $catatan = $disp->komisi_asal_id ? $disp->alasan : null;

                $timelineItems->push([
                    'title' => 'Didisposisi ke ' . ($disp->komisiTujuan->nama ?? 'Komisi'),
                    'color' => '#7c3aed',
                    'catatan' => $catatan,
                    'user' => $disp->user?->name ?? 'Sistem',
                    'created_at' => $disp->created_at,
                ]);
            }

            $getWeight = function($title) {
                if (str_starts_with($title, 'Didisposisi')) return 2;
                if ($title === 'Diverifikasi') return 1;
                if ($title === 'Diproses') return 3;
                if ($title === 'Selesai') return 4;
                if ($title === 'Ditolak') return -1;
                return 0;
            };

            $timelineItems = $timelineItems->sort(function($a, $b) use ($getWeight) {
                $timeA = $a['created_at']->timestamp;
                $timeB = $b['created_at']->timestamp;
                if ($timeA !== $timeB) {
                    return $timeB <=> $timeA;
                }
                return $getWeight($b['title']) <=> $getWeight($a['title']);
            });
        @endphp

        <div class="timeline">
            @foreach($timelineItems as $item)
            <div class="timeline-item">
                <div class="timeline-dot active"></div>
                <div class="timeline-content">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <h4 style="color: {{ $item['color'] }};">{{ $item['title'] }}</h4>
                        <span style="font-size: 0.75rem; color: #94a3b8;">{{ $item['created_at']->format('d M Y, H:i') }}</span>
                    </div>
                    @if($item['catatan'])
                        <p style="margin-top: 0.5rem; color: #475569; font-size: 0.95rem;">{{ $item['catatan'] }}</p>
                    @endif
                    <p style="font-size: 0.75rem; font-weight: 600; color: #64748b; margin-top: 0.5rem;">Petugas: {{ $item['user'] }}</p>
                </div>
            </div>
            @endforeach
            <div class="timeline-item">
                <div class="timeline-dot completed"></div>
                <div class="timeline-content">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <h4 style="color: #64748b;">Laporan Diterima</h4>
                        <span style="font-size: 0.75rem; color: #94a3b8;">{{ $pengaduan->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <p style="margin-top: 0.5rem; color: #475569; font-size: 0.95rem;">Pengaduan berhasil masuk ke sistem SIAP-DPRD.</p>
                </div>
            </div>
        </div>

        @if($pengaduan->status === 'Selesai' && !$pengaduan->rating)
        <div style="margin-top: 2rem; padding: 2rem; background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-radius: 16px; text-align: center; border: 1px solid #bfdbfe;">
            <p style="font-size: 1.1rem; font-weight: 700; color: #1e40af; margin-bottom: 0.75rem;">Laporan Selesai Ditangani!</p>
            <p style="font-size: 0.9rem; color: #1e40af; opacity: 0.8; margin-bottom: 1.5rem;">Bagaimana kualitas pelayanan kami? Berikan rating Anda untuk membantu kami menjadi lebih baik.</p>
            <a href="{{ route('pengaduan.rating') }}?search={{ $pengaduan->ticket_number }}" class="btn btn-primary" style="padding: 0.75rem 2rem;">⭐ Beri Penilaian Sekarang</a>
        </div>
        @endif
    </div>
    @endif
</div>
@endsection
