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
        Schema::create('juals', function (Blueprint $table) {
            $table->id();
            $table->string('no_bon')->unique();
            $table->integer('total_harga');
            $table->integer('diskon')->default(0);
            $table->integer('bayar');
            $table->integer('kembali');
            $table->string('kd_kasir');
            $table->foreign('kd_kasir')->references('kd_kasir')->on('kasirs')->onDelete('cascade');
            $table->date('tanggal');
            $table->dateTime('waktu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('juals');
    }
};
