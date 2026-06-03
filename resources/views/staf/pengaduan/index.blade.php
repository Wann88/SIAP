@extends('layouts.admin')
@section('title', 'Kelola Pengaduan')

@section('content')
<div class="card" style="margin-bottom: 1rem;">
    <form method="GET" style="display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: end;">
        <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 120px;">
            <label class="form-label">Status</label>
            <select name="status" class="form-select"><option value="">Semua</option>
                @foreach(['Diterima','Diverifikasi','Didisposisi','Diproses','Selesai','Ditolak'] as $s)
                <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 120px;">
            <label class="form-label">Urgensi</label>
            <select name="urgensi" class="form-select"><option value="">Semua</option>
                @foreach(['Normal','Perlu Perhatian','Darurat'] as $u)
                <option value="{{ $u }}" {{ request('urgensi') == $u ? 'selected' : '' }}>{{ $u }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 120px;">
            <label class="form-label">Komisi</label>
            <select name="komisi" class="form-select"><option value="">Semua</option>
                @foreach($komisiList as $k)
                <option value="{{ $k->id }}" {{ request('komisi') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm" style="height: 38px;">🔍 Filter</button>
        <a href="{{ route('staf.pengaduan.index') }}" class="btn btn-outline btn-sm" style="height: 38px;">Reset</a>
    </form>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Tiket</th><th>Pelapor</th><th>Judul</th><th>Kategori Sistem</th><th>Akurasi</th><th>Sentimen</th><th>Status</th><th>Komisi</th><th>Tanggal</th><th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduan as $p)
                <tr>
                    <td><strong style="color: #2563eb;">{{ $p->ticket_number }}</strong></td>
                    <td>{{ $p->nama_pelapor }}</td>
                    <td>{{ Str::limit($p->judul, 30) }}</td>
                    <td>{{ $p->ai_kategori ?? '-' }}</td>
                    <td>{{ $p->ai_confidence ? number_format($p->ai_confidence * 100, 1) . '%' : '-' }}</td>
                    <td><span class="badge {{ match($p->ai_urgensi) { 'Darurat' => 'badge-red', 'Perlu Perhatian' => 'badge-yellow', default => 'badge-green' } }}">{{ $p->ai_urgensi }}</span></td>
                    <td><span class="badge {{ match($p->status) { 'Diterima' => 'badge-blue', 'Diverifikasi' => 'badge-yellow', 'Didisposisi' => 'badge-purple', 'Diproses' => 'badge-orange', 'Selesai' => 'badge-green', 'Ditolak' => 'badge-red', default => 'badge-gray' } }}">{{ $p->status }}</span></td>
                    <td>{{ $p->komisi?->nama ?? '-' }}</td>
                    <td>{{ $p->created_at->format('d/m/Y') }}</td>
                    <td><a href="{{ route('staf.pengaduan.show', $p->id) }}" class="btn btn-primary btn-sm">Detail</a></td>
                </tr>
                @empty
                <tr><td colspan="10" style="text-align: center; padding: 2rem; color: #94a3b8;">Tidak ada data pengaduan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $pengaduan->withQueryString()->links() }}</div>
</div>
@endsection
