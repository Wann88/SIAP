@extends('layouts.admin')
@section('title', 'Laporan Status & Tindak Lanjut')
@section('content')
<div class="card" style="margin-bottom: 1rem;">
    <form method="GET" style="display: flex; gap: 0.75rem; align-items: end; flex-wrap: wrap;">
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Dari</label><input type="date" name="dari" value="{{ $dari }}" class="form-input"></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Sampai</label><input type="date" name="sampai" value="{{ $sampai }}" class="form-input"></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Status</label>
            <select name="status" class="form-select"><option value="">Semua</option>@foreach(['Diterima','Diverifikasi','Didisposisi','Diproses','Selesai','Ditolak'] as $s)<option value="{{ $s }}" {{ $status==$s?'selected':'' }}>{{ $s }}</option>@endforeach</select>
        </div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Komisi</label>
            <select name="komisi" class="form-select"><option value="">Semua</option>@foreach($komisiList as $k)<option value="{{ $k->id }}" {{ $komisi==$k->id?'selected':'' }}>{{ $k->nama }}</option>@endforeach</select>
        </div>
        <button class="btn btn-primary btn-sm" style="height: 38px;">🔍 Filter</button>
        <a href="{{ route('laporan.status-tindak-lanjut', array_merge(request()->all(), ['export'=>'pdf'])) }}" class="btn btn-danger btn-sm" style="height: 38px;">📄 PDF</a>
        <a href="{{ route('laporan.status-tindak-lanjut', array_merge(request()->all(), ['export'=>'excel'])) }}" class="btn btn-success btn-sm" style="height: 38px;">🟢 Excel</a>
    </form>
</div>
<div class="stats-grid">
    @foreach($perStatus as $sts => $cnt)
    <div class="stat-card"><div class="stat-icon {{ $sts==='Selesai'?'green':($sts==='Diterima'?'yellow':'blue') }}">📋</div><div class="stat-info"><h3>{{ $cnt }}</h3><p>{{ $sts }}</p></div></div>
    @endforeach
    <div class="stat-card"><div class="stat-icon purple">⏱️</div><div class="stat-info"><h3>{{ $avgWaktuRespon ? round($avgWaktuRespon, 1) : '-' }}</h3><p>Rata-rata Hari Respon</p></div></div>
</div>
<div class="card"><h3 class="card-title">📊 Distribusi Status</h3><div id="chartStatus" style="height: 280px;"></div></div>
<div class="card" style="margin-top: 1rem;">
    <h3 class="card-title" style="margin-bottom: 0.75rem;">📋 Detail ({{ $data->count() }})</h3>
    <div class="table-wrapper"><table><thead><tr><th>Tiket</th><th>Judul</th><th>Status</th><th>Komisi</th><th>Tindak Lanjut Terakhir</th><th>Tanggal</th></tr></thead>
    <tbody>@foreach($data as $p)<tr>
        <td style="font-weight:600;">{{ $p->ticket_number }}</td><td>{{ Str::limit($p->judul, 35) }}</td>
        <td><span class="badge {{ $p->status==='Selesai'?'badge-green':($p->status==='Diterima'?'badge-yellow':'badge-blue') }}">{{ $p->status }}</span></td>
        <td>{{ $p->komisi->nama ?? '-' }}</td>
        <td>{{ $p->tindakLanjut->last()->catatan ?? '-' }}</td>
        <td>{{ $p->created_at->format('d/m/Y') }}</td></tr>@endforeach</tbody></table></div>
</div>
@endsection
@section('scripts')
<script>
new ApexCharts(document.querySelector("#chartStatus"), { chart: { type: 'bar', height: 280, toolbar: { show: false }, fontFamily: 'Inter' }, series: [{ name: 'Jumlah', data: @json(collect($perStatus)->values()) }], xaxis: { categories: @json(collect($perStatus)->keys()) }, colors: ['#2563eb'], plotOptions: { bar: { borderRadius: 6, columnWidth: '50%' }}, dataLabels: { enabled: true } }).render();
</script>
@endsection
