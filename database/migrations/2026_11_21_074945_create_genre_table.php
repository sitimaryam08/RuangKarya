<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('genre', function (Blueprint $table) {
            $table->bigIncrements('id_genre');

            // Harus sama dengan tipe id_kategori pada tabel kategori
            $table->integer('id_kategori');

            $table->string('nama_genre', 100);
            $table->text('deskripsi')->nullable();

            $table->foreign('id_kategori')
                ->references('id_kategori')
                ->on('kategori')
                ->onDelete('cascade');

            $table->unique(['id_kategori', 'nama_genre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('genre');
    }
};