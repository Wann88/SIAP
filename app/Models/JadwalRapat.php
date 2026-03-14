<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalRapat extends Model
{
    use HasFactory;

    protected $table = 'jadwal_rapat';
    protected $fillable = ['nama', 'komisi_id', 'tanggal', 'waktu', 'lokasi', 'agenda', 'keterangan'];
    protected $casts = ['tanggal' => 'date', 'waktu' => 'datetime:H:i'];

    public function komisi()
    {
        return $this->belongsTo(Komisi::class);
    }

    public function kehadiran()
    {
        return $this->hasMany(KehadiranRapat::class);
    }
}
