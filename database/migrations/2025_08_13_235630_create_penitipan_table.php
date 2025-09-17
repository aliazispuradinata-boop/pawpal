<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penitipan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('nama_pemilik');
            $table->string('telepon_pemilik');
            $table->string('email_pemilik')->nullable();
            $table->text('alamat_pemilik')->nullable();

            $table->string('ras_kucing');
            $table->string('nama_kucing');
            $table->integer('usia_kucing')->nullable();
            $table->decimal('berat_kucing', 5, 2)->nullable();
            $table->enum('gender_kucing', ['jantan', 'betina']);
            $table->string('foto_kucing')->nullable();

            $table->enum('status_penitipan', ['menunggu', 'diterima', 'selesai'])->default('menunggu');
            $table->enum('status', ['pending', 'aktif', 'selesai'])->default('pending');

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penitipan');
    }
};
