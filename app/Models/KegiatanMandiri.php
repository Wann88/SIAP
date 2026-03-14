<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KegiatanMandiri extends Model
{
    use HasFactory;

    protected $table = 'kegiatan_mandiri';
    protected $fillable = ['anggota_dprd_id', 'jenis', 'tanggal', 'lokasi', 'deskripsi'];
    protected $casts = ['tanggal' => 'date'];

    public function anggotaDprd()
    {
        return $this->belongsTo(AnggotaDprd::class);
    }

    public function lampiran()
    {
        return $this->hasMany(KegiatanLampiran::class);
    }
}
