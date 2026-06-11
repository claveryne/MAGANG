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
        Schema::create('detail_electronics', function (Blueprint $table) {
            $table->bigIncrements('id_detailE');
            $table->string('operating_system');
            $table->string('system_model');
            $table->string('processor');
            $table->string('memory');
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
        Schema::dropIfExists('detail_electronics');
    }
};
