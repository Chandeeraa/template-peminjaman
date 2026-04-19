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
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alat_id')
              ->constrained('alats')
              ->onDelete('cascade');

        $table->foreignId('guru_id')
              ->nullable()
              ->constrained('gurus')
              ->onDelete('cascade');

        $table->foreignId('siswa_id')
              ->nullable()
              ->constrained('siswas')
              ->onDelete('cascade');

        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali')->nullable();
        $table->string('status')->default('dipinjam');

        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
