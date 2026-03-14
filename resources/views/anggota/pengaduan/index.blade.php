@extends('layouts.admin')
@section('title', 'Aspirasi Komisi')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div>
            <h3 class="card-title">Aspirasi & Pengaduan: {{ auth()->user()->anggotaDprd->komisi->nama }}</h3>
            <p style="color: #64748b; font-size: 0.9rem;">Daftar pengaduan masyarakat yang diteruskan ke komisi Anda.</p>
        </div>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Judul Pengaduan</th>
                    <th>Kategori</th>
                    <th>Pelapor</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduan as $p)
                <tr>
                    <td style="font-family: monospace; font-weight: 600;">#{{ $p->kode }}</td>
                    <td style="font-weight: 600;">{{ $p->judul }}</td>
                    <td>
                        @if($p->kategori)
                            <span class="badge badge-blue">{{ $p->kategori->nama }}</span>
                        @elseif($p->ai_kategori)
                            <span class="badge badge-blue">{{ $p->ai_kategori }} <small>(AI)</small></span>
                        @else
                            <span class="badge badge-secondary">-</span>
                        @endif
                    </td>
                    <td>{{ $p->nama_pelapor }}</td>
                    <td>
                        @php
                            $statusClass = match($p->status) {
                                'Masuk' => 'badge-blue',
                                'Diverifikasi' => 'badge-yellow',
                                'Disposisi' => 'badge-indigo',
                                'Tindak Lanjut' => 'badge-orange',
                                'Selesai' => 'badge-green',
                                'Ditolak' => 'badge-danger',
                                default => 'badge-secondary'
                            };
                        @endphp
                        <span class="badge {{ $statusClass }}">{{ $p->status }}</span>
                    </td>
                    <td>{{ $p->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('anggota.pengaduan.show', $p->id) }}" class="btn btn-primary btn-sm" style="padding: 0.25rem 0.5rem;">👁️ Lihat</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align: center; color: #94a3b8; padding: 3rem 0;">Belum ada pengaduan untuk komisi ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top: 1rem;">
        {{ $pengaduan->links() }}
    </div>
</div>
@endsection
