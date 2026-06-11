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
        Schema::create('peminjamen', function (Blueprint $table) {
            $table->bigIncrements('id_peminjaman');
            $table->string('nomor_surat')->unique();
            $table->date('tgl_pembuatan');
            $table->date('tgl_pinjam');
            $table->date('tgl_batas')->nullable();
            $table->date('tgl_kembali')->nullable();
            $table->string('alasan', 255);
            $table->string('status_peminjaman', 255);
            $table->string('foto_bukti')->nullable();
            $table->string('terlambat')->nullable();
            $table->timestamps();

            $table->unsignedBigInteger('id_aset');
            $table->foreign('id_aset')->references('id_aset')->on('asets')->onDelete('cascade'); 

            $table->unsignedBigInteger('id_karyawan');
            $table->foreign('id_karyawan')->references('id_karyawan')->on('karyawans')->onDelete('cascade'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamen');
    }
};
