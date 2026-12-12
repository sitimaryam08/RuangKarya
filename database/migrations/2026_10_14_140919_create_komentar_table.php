<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
public function up(): void
{
    Schema::create('komentar', function (Blueprint $table) {
        $table->integer('id_komentar')->primary();
        $table->integer('id_pengguna');
        $table->integer('id_karya');
        $table->text('isi_komentar');
        $table->dateTime('tanggal_komentar');

        $table->foreign('id_pengguna')
              ->references('id_pengguna')
              ->on('pengguna');

        $table->foreign('id_karya')
              ->references('id_karya')
              ->on('karya');
    });
}

    public function down(): void
    {
        Schema::dropIfExists('komentar');
    }
};
