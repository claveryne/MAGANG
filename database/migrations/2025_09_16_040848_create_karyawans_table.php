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
        Schema::create('karyawans', function (Blueprint $table) {
            $table->bigIncrements('id_karyawan');
            $table->string('nik_karyawan', 16);
            $table->string('nama_karyawan', 255);
            $table->string('foto_karyawan', 255);
            $table->string('tmptLahir_karyawan');
            $table->date('tglLahir_karyawan');
            $table->string('noTelp_karyawan', 15);
            $table->string('email_karyawan');
            $table->string('alamatKTP_karyawan', 255);
            $table->string('alamatDOM_karyawan', 255);
            $table->string('gender_karyawan');
            $table->string('agama_karyawan');
            $table->string('status_karyawan');
            $table->date('tglMasuk_karyawan');
            $table->date('tglKeluar_karyawan')->nullable();
            $table->timestamps();

            $table->unsignedBigInteger('id_user');
            $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('karyawans');
    }
};
