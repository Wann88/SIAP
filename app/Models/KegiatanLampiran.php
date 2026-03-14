<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KegiatanLampiran extends Model
{
    use HasFactory;

    protected $table = 'kegiatan_lampiran';
    protected $fillable = ['kegiatan_mandiri_id', 'file_path', 'file_name'];

    public function kegiatanMandiri()
    {
        return $this->belongsTo(KegiatanMandiri::class);
    }
}
