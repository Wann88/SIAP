<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaduan_id')->nullable()->constrained('pengaduan')->nullOnDelete();
            $table->enum('tipe', ['email', 'whatsapp']);
            $table->string('tujuan');
            $table->enum('status', ['pending', 'sent', 'failed'])->default('pending');
            $table->text('pesan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi_log');
    }
};
