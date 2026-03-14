<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berita', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->enum('kategori', ['Kegiatan', 'Pengumuman', 'Produk Legislasi']);
            $table->longText('isi');
            $table->string('thumbnail')->nullable();
            $table->date('tanggal_publish')->nullable();
            $table->enum('status', ['Draft', 'Published'])->default('Draft');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};
