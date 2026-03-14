<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skor_kinerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_dprd_id')->constrained('anggota_dprd')->onDelete('cascade');
            $table->string('periode'); // e.g. "2024-01", "2024-02"
            $table->decimal('kehadiran_persen', 5, 2)->default(0);
            $table->integer('kegiatan_count')->default(0);
            $table->decimal('respons_rate', 5, 2)->default(0);
            $table->decimal('skor_total', 5, 2)->default(0);
            $table->timestamps();

            $table->unique(['anggota_dprd_id', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skor_kinerja');
    }
};
