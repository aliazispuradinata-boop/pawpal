<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_penitipan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('penitipan_id');
            $table->date('tanggal_checkin');
            $table->date('tanggal_checkout');
            $table->integer('durasi_hari')->nullable();
            $table->timestamps();

            $table->foreign('penitipan_id')->references('id')->on('penitipan')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_penitipan');
    }
};
