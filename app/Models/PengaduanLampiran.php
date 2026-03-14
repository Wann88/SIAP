<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengaduanLampiran extends Model
{
    use HasFactory;

    protected $table = 'pengaduan_lampiran';
    protected $fillable = ['pengaduan_id', 'file_path', 'file_name', 'file_type', 'file_size'];

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }
}
