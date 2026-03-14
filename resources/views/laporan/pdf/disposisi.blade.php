@extends('laporan.layouts.pdf', ['title' => 'Laporan Disposisi Pengaduan per Komisi', 'dari' => $dari, 'sampai' => $sampai])

@section('pdf_content')
<h3>Rekap Disposisi per Tujuan</h3>
<table>
    <thead>
        <tr>
            <th>Komisi Tujuan</th>
            <th class="text-center">Jumlah Disposisi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($perKomisiTujuan as $nama => $count)
        <tr>
            <td>{{ $nama }}</td>
            <td class="text-center">{{ $count }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h3 style="margin-top: 30px;">Detail Disposisi</h3>
<table>
    <thead>
        <tr>
            <th width="30">No</th>
            <th>Tiket</th>
            <th>Komisi Asal</th>
            <th>Komisi Tujuan</th>
            <th>Alasan</th>
            <th>Oleh</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $idx => $d)
        <tr>
            <td class="text-center">{{ $idx + 1 }}</td>
            <td>{{ $d->pengaduan->ticket_number ?? '-' }}</td>
            <td>{{ $d->komisiAsal->nama ?? '-' }}</td>
            <td>{{ $d->komisiTujuan->nama ?? '-' }}</td>
            <td>{{ $d->alasan }}</td>
            <td>{{ $d->user->name ?? '-' }}</td>
            <td>{{ $d->created_at->format('d/m/Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
