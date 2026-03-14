@extends('layouts.guest')
@section('title', 'Profil Anggota DPRD')

@section('content')
<div class="page-hero">
    <h2>🏛️ Anggota DPRD Kota Banjarmasin</h2>
    <p>Profil lengkap anggota DPRD beserta skor kinerja</p>
</div>

<div class="container">
    {{-- Search & Filters --}}
    <div style="background: white; padding: 1.25rem; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 2rem; display: flex; gap: 1rem; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 200px;">
            <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 0.25rem;">Cari Nama</label>
            <input type="text" id="filter-nama" class="form-input" placeholder="Ketik nama anggota..." style="margin-bottom: 0;">
        </div>
        <div style="flex: 1; min-width: 200px;">
            <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 0.25rem;">Filter Fraksi</label>
            <select id="filter-fraksi" class="form-select" style="margin-bottom: 0;">
                <option value="">— Semua Fraksi —</option>
                @foreach($anggota->pluck('fraksi')->unique()->sort() as $fraksi)
                    <option value="{{ $fraksi }}">{{ $fraksi }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex: 1; min-width: 200px;">
            <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 0.25rem;">Filter Komisi</label>
            <select id="filter-komisi" class="form-select" style="margin-bottom: 0;">
                <option value="">— Semua Komisi —</option>
                @foreach($anggota->pluck('komisi.nama')->unique()->filter()->sort() as $komisi)
                    <option value="{{ $komisi }}">{{ $komisi }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.25rem;" id="anggota-grid">
        @foreach($anggota as $a)
        <a href="{{ route('profil-anggota.show', $a->id) }}" class="member-link" style="text-decoration: none; color: inherit;"
           data-nama="{{ strtolower($a->nama) }}" 
           data-fraksi="{{ $a->fraksi }}" 
           data-komisi="{{ $a->komisi?->nama ?? '' }}">
            <div class="card member-card" style="transition: all 0.2s ease-in-out; height: 100%;">
                <div class="member-avatar">{{ strtoupper(substr($a->nama, 0, 2)) }}</div>
                <div class="member-name">{{ $a->nama }}</div>
                <div class="member-detail" style="margin-top: 0.25rem;">{{ $a->fraksi }}</div>
                <div class="member-detail">{{ $a->komisi?->nama ?? '-' }}</div>
                @if($a->skorKinerjaTerbaru)
                <div class="member-score">⭐ {{ number_format($a->skorKinerjaTerbaru->skor_total, 1) }}</div>
                @endif
            </div>
        </a>
        @endforeach
    </div>
    
    <div id="no-results" style="display: none; text-align: center; padding: 3rem; color: #64748b;">
        <span style="font-size: 3rem; display: block; margin-bottom: 1rem;">🔍</span>
        Tidak ada anggota DPRD yang cocok dengan filter pencarian.
    </div>
</div>

<style>
    .member-card:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05); 
        border-color: #3b82f6;
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const iNama = document.getElementById('filter-nama');
        const sFraksi = document.getElementById('filter-fraksi');
        const sKomisi = document.getElementById('filter-komisi');
        const cards = document.querySelectorAll('.member-link');
        const noResults = document.getElementById('no-results');

        function filterCards() {
            const nama = iNama.value.toLowerCase();
            const fraksi = sFraksi.value;
            const komisi = sKomisi.value;
            let visibleCount = 0;

            cards.forEach(card => {
                const cNama = card.getAttribute('data-nama');
                const cFraksi = card.getAttribute('data-fraksi');
                const cKomisi = card.getAttribute('data-komisi');

                const matchNama = cNama.includes(nama);
                const matchFraksi = fraksi === "" || cFraksi === fraksi;
                const matchKomisi = komisi === "" || cKomisi === komisi;

                if (matchNama && matchFraksi && matchKomisi) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            noResults.style.display = visibleCount === 0 ? 'block' : 'none';
        }

        iNama.addEventListener('input', filterCards);
        sFraksi.addEventListener('change', filterCards);
        sKomisi.addEventListener('change', filterCards);
    });
</script>
@endsection
