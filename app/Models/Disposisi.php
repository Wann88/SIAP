<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disposisi extends Model
{
    use HasFactory;

    protected $table = 'disposisi';
    protected $fillable = ['pengaduan_id', 'komisi_asal_id', 'komisi_tujuan_id', 'alasan', 'catatan', 'user_id'];

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function komisiAsal()
    {
        return $this->belongsTo(Komisi::class, 'komisi_asal_id');
    }

    public function komisiTujuan()
    {
        return $this->belongsTo(Komisi::class, 'komisi_tujuan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
