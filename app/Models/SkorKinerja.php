<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkorKinerja extends Model
{
    use HasFactory;

    protected $table = 'skor_kinerja';
    protected $fillable = ['anggota_dprd_id', 'periode', 'kehadiran_persen', 'kegiatan_count', 'respons_rate', 'skor_total'];
    protected $casts = [
        'kehadiran_persen' => 'decimal:2',
        'respons_rate' => 'decimal:2',
        'skor_total' => 'decimal:2',
    ];

    public function anggotaDprd()
    {
        return $this->belongsTo(AnggotaDprd::class);
    }
}
