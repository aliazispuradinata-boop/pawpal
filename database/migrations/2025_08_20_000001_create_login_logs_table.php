<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('login_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('username');
            $table->string('password');
            $table->timestamp('login_at')->useCurrent();
            $table->foreign('user_id')->references('id')->on('regis')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('login_logs');
    }
};
