@extends('layouts.admin')
@section('title', 'Informasi Komisi')

@section('content')
<div class="card" style="margin-bottom: 1.5rem;">
    <h3 style="font-size: 1.2rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">🏛️ Daftar Bidang Tugas Komisi</h3>
    <p style="color: #64748b; font-size: 0.9rem; line-height: 1.5;">Halaman ini menampilkan informasi pembagian komisi beserta bidang tugas masing-masing. Informasi ini digunakan oleh sistem sebagai dasar pendisposisian pengaduan masyarakat secara otomatis.</p>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th width="150">Nama Komisi</th>
                    <th>Bidang & Ruang Lingkup Tugas</th>
                    <th style="text-align: center;" width="150">Jumlah Anggota</th>
                </tr>
            </thead>
            <tbody>
                @foreach($komisiList as $k)
                <tr>
                    <td style="font-weight: 700; color: #2563eb; font-size: 1rem;">{{ $k->nama }}</td>
                    <td style="line-height: 1.6; font-weight: 500;">
                        {{ $k->deskripsi ?? '-' }}
                    </td>
                    <td style="text-align: center; font-weight: 600; font-size: 1rem;">
                        <span style="background: #eff6ff; color: #2563eb; padding: 0.25rem 0.75rem; border-radius: 9999px;">
                            {{ $k->anggota_count }} Anggota
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
