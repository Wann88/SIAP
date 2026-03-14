<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kehadiran_rapat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_rapat_id')->constrained('jadwal_rapat')->onDelete('cascade');
            $table->foreignId('anggota_dprd_id')->constrained('anggota_dprd')->onDelete('cascade');
            $table->enum('status', ['Hadir', 'Tidak Hadir', 'Izin']);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['jadwal_rapat_id', 'anggota_dprd_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kehadiran_rapat');
    }
};
