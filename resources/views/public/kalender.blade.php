@extends('layouts.guest')
@section('title', 'Kalender Rapat DPRD')

@section('content')
<section style="padding: 3rem 0;">
    <div class="container">
        <h2 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 0.5rem;">📅 Kalender Rapat DPRD</h2>
        <p style="color: #64748b; margin-bottom: 2rem;">Jadwal rapat dan kegiatan DPRD Kota Banjarmasin yang bersifat terbuka untuk publik.</p>

        @if($upcoming->count() > 0)
        <h3 style="font-weight: 700; margin-bottom: 1rem;">🔜 Rapat Mendatang</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1rem; margin-bottom: 2.5rem;">
            @foreach($upcoming as $j)
            <div class="card" style="border-left: 4px solid #2563eb;">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div>
                        <h4 style="font-weight: 700; font-size: 1rem;">{{ $j->nama_rapat }}</h4>
                        <p style="font-size: 0.85rem; color: #64748b; margin-top: 0.25rem;">{{ $j->komisi->nama }}</p>
                    </div>
                    <span class="badge badge-blue">{{ \Carbon\Carbon::parse($j->tanggal)->format('d M') }}</span>
                </div>
                <div style="margin-top: 0.75rem; display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; font-size: 0.85rem;">
                    <div><span style="color: #94a3b8;">📍</span> {{ $j->lokasi }}</div>
                    <div><span style="color: #94a3b8;">🕐</span> {{ $j->waktu_mulai }}{{ $j->waktu_selesai ? ' - '.$j->waktu_selesai : '' }}</div>
                </div>
                <div style="margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid #f1f5f9;">
                    <p style="font-size: 0.8rem; color: #64748b;">{{ Str::limit($j->agenda, 120) }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <h3 style="font-weight: 700; margin-bottom: 1rem;">📋 Semua Jadwal Rapat</h3>
        <div class="card">
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>Tanggal</th><th>Nama Rapat</th><th>Komisi</th><th>Waktu</th><th>Lokasi</th><th>Agenda</th></tr></thead>
                    <tbody>
                        @forelse($jadwal as $j)
                        <tr style="{{ \Carbon\Carbon::parse($j->tanggal)->isFuture() ? 'background: #eff6ff;' : '' }}">
                            <td style="font-weight: 600;">{{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }}</td>
                            <td>{{ $j->nama_rapat }}</td>
                            <td><span class="badge badge-blue">{{ $j->komisi->nama }}</span></td>
                            <td>{{ $j->waktu_mulai }}</td>
                            <td>{{ $j->lokasi }}</td>
                            <td>{{ Str::limit($j->agenda, 50) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" style="text-align: center; padding: 2rem; color: #94a3b8;">Belum ada jadwal rapat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
