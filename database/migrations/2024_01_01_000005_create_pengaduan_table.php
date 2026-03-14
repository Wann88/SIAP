<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 20)->unique();
            $table->string('nama_pelapor');
            $table->string('nik', 16);
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('no_hp');
            $table->string('email')->nullable();
            $table->string('kecamatan');
            $table->string('kelurahan');
            $table->string('judul');
            $table->text('isi');
            $table->foreignId('kategori_id')->nullable()->constrained('kategori_pengaduan')->nullOnDelete();
            $table->string('ai_kategori')->nullable();
            $table->decimal('ai_confidence', 5, 4)->nullable();
            $table->string('ai_sentimen')->nullable();
            $table->enum('ai_urgensi', ['Normal', 'Perlu Perhatian', 'Darurat'])->default('Normal');
            $table->enum('status', ['Diterima', 'Diverifikasi', 'Didisposisi', 'Diproses', 'Selesai', 'Ditolak'])->default('Diterima');
            $table->foreignId('komisi_id')->nullable()->constrained('komisi')->nullOnDelete();
            $table->unsignedTinyInteger('rating')->nullable();
            $table->text('komentar_rating')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
