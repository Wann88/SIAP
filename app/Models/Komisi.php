<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komisi extends Model
{
    use HasFactory;

    protected $table = 'komisi';
    protected $fillable = ['nama', 'deskripsi'];

    public function anggota()
    {
        return $this->hasMany(AnggotaDprd::class);
    }

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class);
    }

    public function jadwalRapat()
    {
        return $this->hasMany(JadwalRapat::class);
    }

    public function disposisiMasuk()
    {
        return $this->hasMany(Disposisi::class, 'komisi_tujuan_id');
    }

    public function disposisiKeluar()
    {
        return $this->hasMany(Disposisi::class, 'komisi_asal_id');
    }
}
