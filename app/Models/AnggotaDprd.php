<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnggotaDprd extends Model
{
    use HasFactory;

    protected $table = 'anggota_dprd';
    protected $fillable = ['user_id', 'nama', 'nik', 'foto', 'fraksi', 'komisi_id', 'no_hp', 'email'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function komisi()
    {
        return $this->belongsTo(Komisi::class);
    }

    public function kehadiran()
    {
        return $this->hasMany(KehadiranRapat::class);
    }

    public function kegiatanMandiri()
    {
        return $this->hasMany(KegiatanMandiri::class);
    }

    public function skorKinerja()
    {
        return $this->hasMany(SkorKinerja::class);
    }

    public function skorKinerjaTerbaru()
    {
        return $this->hasOne(SkorKinerja::class)->latestOfMany();
    }
}
