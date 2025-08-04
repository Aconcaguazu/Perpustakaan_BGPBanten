<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('histori_peminjaman_buku', function (Blueprint $table) {
            $table->id();
            $table->foreignId('histori_id')->constrained('histori')->onDelete('cascade'); // Sesuaikan dengan nama tabel yang benar
            $table->foreignId('buku_id')->constrained('buku')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('histori_peminjaman_buku');
    }
};
