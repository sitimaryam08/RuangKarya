<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('karya', function (Blueprint $table) {
            $table->unsignedBigInteger('id_genre')->nullable();

            $table->foreign('id_genre')
                ->references('id_genre')
                ->on('genre')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('karya', function (Blueprint $table) {
            $table->dropForeign(['id_genre']);
            $table->dropColumn('id_genre');
        });
    }
};