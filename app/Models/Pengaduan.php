<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduan';
    protected $fillable = [
        'ticket_number', 'nama_pelapor', 'nik', 'jenis_kelamin', 'no_hp', 'email',
        'kecamatan', 'kelurahan', 'judul', 'isi', 'kategori_id',
        'ai_kategori', 'ai_confidence', 'ai_sentimen', 'ai_urgensi',
        'status', 'komisi_id', 'rating', 'komentar_rating',
    ];

    protected $casts = [
        'ai_confidence' => 'decimal:4',
        'rating' => 'integer',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriPengaduan::class, 'kategori_id');
    }

    public function komisi()
    {
        return $this->belongsTo(Komisi::class);
    }

    public function lampiran()
    {
        return $this->hasMany(PengaduanLampiran::class);
    }

    public function tindakLanjut()
    {
        return $this->hasMany(TindakLanjut::class)->orderBy('created_at', 'desc');
    }

    public function disposisi()
    {
        return $this->hasMany(Disposisi::class)->orderBy('created_at', 'desc');
    }

    public function notifikasiLog()
    {
        return $this->hasMany(NotifikasiLog::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'Diterima' => 'bg-blue-100 text-blue-800',
            'Diverifikasi' => 'bg-yellow-100 text-yellow-800',
            'Didisposisi' => 'bg-purple-100 text-purple-800',
            'Diproses' => 'bg-orange-100 text-orange-800',
            'Selesai' => 'bg-green-100 text-green-800',
            'Ditolak' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getUrgensiColorAttribute(): string
    {
        return match($this->ai_urgensi) {
            'Darurat' => 'text-red-600 bg-red-50',
            'Perlu Perhatian' => 'text-yellow-600 bg-yellow-50',
            default => 'text-green-600 bg-green-50',
        };
    }
}
