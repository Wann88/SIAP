<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotifikasiLog extends Model
{
    use HasFactory;

    protected $table = 'notifikasi_log';
    protected $fillable = ['pengaduan_id', 'tipe', 'tujuan', 'status', 'pesan'];

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }
}
