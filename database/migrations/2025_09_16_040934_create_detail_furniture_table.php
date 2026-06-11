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
        Schema::create('detail_furniture', function (Blueprint $table) {
            $table->bigIncrements('id_detailF');
            $table->string('warna');
            $table->string('tempatF');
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
        Schema::dropIfExists('detail_furniture');
    }
};
