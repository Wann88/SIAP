<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan_mandiri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_dprd_id')->constrained('anggota_dprd')->onDelete('cascade');
            $table->enum('jenis', ['Reses', 'Kunjungan Lapangan', 'Sosialisasi Perda', 'Pertemuan Konstituen', 'Lainnya']);
            $table->date('tanggal');
            $table->string('lokasi');
            $table->text('deskripsi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan_mandiri');
    }
};
