@extends('laporan.layouts.pdf', ['title' => 'Laporan Kegiatan Mandiri per Anggota', 'dari' => $dari, 'sampai' => $sampai])

@section('pdf_content')
<table>
    <thead>
        <tr>
            <th width="30">No</th>
            <th>Tanggal</th>
            <th>Nama Anggota</th>
            <th>Komisi</th>
            <th>Jenis Kegiatan</th>
            <th>Lokasi</th>
            <th>Deskripsi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $idx => $k)
        <tr>
            <td class="text-center">{{ $idx + 1 }}</td>
            <td>{{ Carbon\Carbon::parse($k->tanggal)->format('d/m/Y') }}</td>
            <td>{{ $k->anggotaDprd->user->name ?? '-' }}</td>
            <td>{{ $k->anggotaDprd->komisi->nama ?? '-' }}</td>
            <td>{{ $k->jenis }}</td>
            <td>{{ $k->lokasi }}</td>
            <td>{{ $k->deskripsi }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
