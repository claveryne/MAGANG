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
        Schema::create('pemeliharaans', function (Blueprint $table) {
            $table->bigIncrements('id_pemeliharaan');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->double('biaya_pemeliharaan')->nullable();
            $table->string('jenis_pemeliharaan');
            $table->string('foto_bukti')->nullable();
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();

            $table->unsignedBigInteger('id_aset');
            $table->foreign('id_aset')->references('id_aset')->on('asets')->onDelete('cascade'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeliharaans');
    }
};
