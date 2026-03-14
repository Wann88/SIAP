@extends('layouts.admin')
@section('title', 'Laporan Kegiatan Mandiri per Anggota')
@section('content')
<div class="card" style="margin-bottom: 1rem;">
    <form method="GET" style="display: flex; gap: 0.75rem; align-items: end; flex-wrap: wrap;">
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Dari</label><input type="date" name="dari" value="{{ $dari }}" class="form-input"></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Sampai</label><input type="date" name="sampai" value="{{ $sampai }}" class="form-input"></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Jenis</label>
            <select name="jenis" class="form-select"><option value="">Semua</option>@foreach(['Reses','Kunjungan Lapangan','Sosialisasi Perda','Pertemuan Konstituen','Lainnya'] as $j)<option value="{{ $j }}" {{ $jenis==$j?'selected':'' }}>{{ $j }}</option>@endforeach</select>
        </div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Komisi</label><select name="komisi" class="form-select"><option value="">Semua</option>@foreach($komisiList as $k)<option value="{{ $k->id }}" {{ $komisi==$k->id?'selected':'' }}>{{ $k->nama }}</option>@endforeach</select></div>
        <button class="btn btn-primary btn-sm" style="height: 38px;">🔍 Filter</button>
        <a href="{{ route('laporan.kegiatan', array_merge(request()->all(), ['export'=>'pdf'])) }}" class="btn btn-danger btn-sm" style="height: 38px;">📄 PDF</a>
        <a href="{{ route('laporan.kegiatan', array_merge(request()->all(), ['export'=>'excel'])) }}" class="btn btn-success btn-sm" style="height: 38px;">🟢 Excel</a>
    </form>
</div>
<div class="grid-2">
    <div class="card"><h3 class="card-title">📊 Per Jenis Kegiatan</h3><div id="chartJenis" style="height: 280px;"></div></div>
    <div class="card"><h3 class="card-title">📊 Per Anggota</h3><div id="chartAnggota" style="height: 280px;"></div></div>
</div>
<div class="card" style="margin-top: 1rem;">
    <h3 class="card-title" style="margin-bottom: 0.75rem;">📋 Detail Kegiatan ({{ $data->count() }})</h3>
    <div class="table-wrapper"><table><thead><tr><th>Tanggal</th><th>Anggota</th><th>Komisi</th><th>Jenis</th><th>Lokasi</th><th>Deskripsi</th></tr></thead>
    <tbody>@foreach($data as $k)<tr>
        <td style="font-weight:600;">{{ \Carbon\Carbon::parse($k->tanggal)->format('d/m/Y') }}</td>
        <td>{{ $k->anggotaDprd->user->name ?? '-' }}</td><td>{{ $k->anggotaDprd->komisi->nama ?? '-' }}</td>
        <td><span class="badge badge-blue">{{ $k->jenis }}</span></td><td>{{ $k->lokasi }}</td>
        <td>{{ Str::limit($k->deskripsi, 40) }}</td></tr>@endforeach</tbody></table></div>
</div>
@endsection
@section('scripts')
<script>
new ApexCharts(document.querySelector("#chartJenis"), { chart: { type: 'donut', height: 280, fontFamily: 'Inter' }, series: @json($perJenis->values()), labels: @json($perJenis->keys()), colors: ['#2563eb','#22c55e','#f59e0b','#a855f7','#64748b'] }).render();
new ApexCharts(document.querySelector("#chartAnggota"), { chart: { type: 'bar', height: 280, toolbar: { show: false }, fontFamily: 'Inter' }, series: [{ name: 'Kegiatan', data: @json($perAnggota->values()) }], xaxis: { categories: @json($perAnggota->keys()) }, colors: ['#2563eb'], plotOptions: { bar: { borderRadius: 6, horizontal: true } }, dataLabels: { enabled: true } }).render();
</script>
@endsection
