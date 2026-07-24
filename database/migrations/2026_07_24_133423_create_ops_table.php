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
    Schema::create('ops', function (Blueprint $table) {
        $table->id();

        $table->string('nama_operasi');
        $table->date('tanggal_mulai');
        $table->date('tanggal_selesai');
        $table->string('penanggung_jawab');
        $table->string('status')->default('Aktif');
        $table->text('keterangan')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ops');
    }
};
