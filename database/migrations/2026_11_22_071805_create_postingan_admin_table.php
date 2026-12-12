
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('postingan_admin', function (Blueprint $table) {
            $table->increments('id_postingan');
            $table->integer('id_admin');
            $table->text('isi_postingan');
            $table->string('foto_postingan')->nullable();
            $table->dateTime('tanggal_posting')->useCurrent();

            $table->foreign('id_admin')
                ->references('id_admin')
                ->on('admin')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postingan_admin');
    }
};
