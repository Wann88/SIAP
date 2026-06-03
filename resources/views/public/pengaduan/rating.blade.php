@extends('layouts.guest')
@section('title', 'Rating Pengaduan')

@section('content')
<div class="page-hero">
    <h2>⭐ Rating Tindak Lanjut</h2>
    <p>Berikan penilaian terhadap penanganan pengaduan Anda</p>
</div>

<div class="container" style="max-width: 600px;">
    <div class="card">
        <form action="{{ route('pengaduan.rating.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nomor Tiket atau NIK *</label>
                <input type="text" name="search" class="form-input" value="{{ request('search', old('search')) }}" {{ request('search') ? 'readonly' : '' }} required>
            </div>
            <div class="form-group">
                <label class="form-label">Penilaian *</label>
                <div style="display: flex; gap: 0.5rem; font-size: 2rem; cursor: pointer;" id="starRating">
                    @for($i = 1; $i <= 5; $i++)
                    <span data-value="{{ $i }}" onclick="setRating({{ $i }})" style="opacity: 0.3; transition: all 0.2s;">⭐</span>
                    @endfor
                </div>
                <input type="hidden" name="rating" id="ratingInput" value="{{ old('rating', '') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Komentar (opsional)</label>
                <textarea name="komentar_rating" class="form-textarea" rows="3" placeholder="Berikan komentar Anda...">{{ old('komentar_rating') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">Kirim Rating</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function setRating(val) {
    document.getElementById('ratingInput').value = val;
    document.querySelectorAll('#starRating span').forEach((star, idx) => {
        star.style.opacity = idx < val ? '1' : '0.3';
        star.style.transform = idx < val ? 'scale(1.2)' : 'scale(1)';
    });
}
@if(old('rating'))
    setRating({{ old('rating') }});
@endif
</script>
@endsection
