<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KehadiranRapat extends Model
{
    use HasFactory;

    protected $table = 'kehadiran_rapat';
    protected $fillable = ['jadwal_rapat_id', 'anggota_dprd_id', 'status', 'catatan'];

    public function jadwalRapat()
    {
        return $this->belongsTo(JadwalRapat::class);
    }

    public function anggotaDprd()
    {
        return $this->belongsTo(AnggotaDprd::class);
    }
}
