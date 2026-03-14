@extends('laporan.layouts.pdf', ['title' => 'Laporan Status & Tindak Lanjut Pengaduan', 'dari' => $dari, 'sampai' => $sampai])

@section('pdf_content')
<h3>Rekap Status</h3>
<table>
    <thead>
        <tr>
            @foreach($perStatus as $status => $count)
            <th>{{ $status }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        <tr>
            @foreach($perStatus as $status => $count)
            <td class="text-center">{{ $count }}</td>
            @endforeach
        </tr>
    </tbody>
</table>

<h3 style="margin-top: 30px;">Riwayat Tindak Lanjut</h3>
<table>
    <thead>
        <tr>
            <th width="30">No</th>
            <th>Tiket</th>
            <th>Status</th>
            <th>Komisi</th>
            <th>Catatan Tindak Lanjut Terakhir</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $idx => $p)
        <tr>
            <td class="text-center">{{ $idx + 1 }}</td>
            <td>{{ $p->ticket_number }}</td>
            <td>{{ $p->status }}</td>
            <td>{{ $p->komisi->nama ?? '-' }}</td>
            <td>{{ $p->tindakLanjut->last()->catatan ?? 'Belum ada tindak lanjut' }}</td>
            <td>{{ $p->created_at->format('d/m/Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
