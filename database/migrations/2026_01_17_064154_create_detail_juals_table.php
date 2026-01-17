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
        Schema::create('detail_juals', function (Blueprint $table) {
            $table->string('no_bon');
            $table->foreign('no_bon')->references('no_bon')->on('juals')->onDelete('cascade');
            $table->string('kd_barang');
            $table->foreign('kd_barang')->references('kd_barang')->on('barangs') ->onDelete('cascade');
            $table->integer('harga_jual');
            $table->integer('jumlah');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_juals');
    }
};
