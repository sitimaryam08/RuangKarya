<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengikut', function (Blueprint $table) {
            $table->integer('id_pengikut');
            $table->integer('id_diikuti');

            $table->timestamps();

            $table->primary([
                'id_pengikut',
                'id_diikuti'
            ]);

            $table->foreign('id_pengikut')
                ->references('id_pengguna')
                ->on('pengguna')
                ->cascadeOnDelete();

            $table->foreign('id_diikuti')
                ->references('id_pengguna')
                ->on('pengguna')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengikut');
    }
};