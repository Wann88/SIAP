<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalRapat extends Model
{
    use HasFactory;

    protected $table = 'jadwal_rapat';
    protected $fillable = ['nama', 'komisi_id', 'tanggal', 'waktu', 'waktu_selesai', 'lokasi', 'agenda', 'keterangan', 'nama_rapat', 'waktu_mulai', 'catatan'];
    protected $casts = [
        'tanggal' => 'date',
        'waktu' => 'datetime:H:i',
        'waktu_selesai' => 'datetime:H:i'
    ];

    // Accessors & Mutators for backward compatibility with form input names
    public function getNamaRapatAttribute()
    {
        return $this->nama;
    }

    public function setNamaRapatAttribute($value)
    {
        $this->attributes['nama'] = $value;
    }

    public function getWaktuMulaiAttribute()
    {
        if ($this->waktu) {
            return $this->waktu instanceof \Carbon\Carbon ? $this->waktu->format('H:i') : substr($this->waktu, 0, 5);
        }
        return null;
    }

    public function setWaktuMulaiAttribute($value)
    {
        $this->attributes['waktu'] = $value;
    }

    public function getCatatanAttribute()
    {
        return $this->keterangan;
    }

    public function setCatatanAttribute($value)
    {
        $this->attributes['keterangan'] = $value;
    }

    public function komisi()
    {
        return $this->belongsTo(Komisi::class);
    }

    public function kehadiran()
    {
        return $this->hasMany(KehadiranRapat::class);
    }
}
