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
        Schema::create('asets', function (Blueprint $table) {
            $table->bigIncrements('id_aset');
            $table->string('no_aset')->unique();
            $table->string('nama_aset')->unique();
            $table->string('foto_aset');
            $table->string('jenis_aset');
            $table->string('merk', 255);
            $table->string('serial_number', 100);
            $table->string('pemakaian_aset');
            $table->string('asal_aset');
            $table->double('hargaBeli_aset')->nullable();
            $table->integer('golongan_aset')->nullable();
            $table->integer('umur_manfaat')->nullable();
            $table->double('depresiasi_aset')->nullable();
            $table->double('hargaJual_aset')->nullable();
            $table->date('tglBeli_aset');
            $table->string('status_aset');
            $table->string('keterangan', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asets');
    }
};
