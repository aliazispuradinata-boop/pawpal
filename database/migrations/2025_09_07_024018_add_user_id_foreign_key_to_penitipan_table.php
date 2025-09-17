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
        Schema::table('penitipan', function (Blueprint $table) {
            // Add foreign key constraint if it doesn't exist
            try {
                $table->foreign('user_id', 'fk_penitipan_user_id_regis')
                      ->references('id')
                      ->on('regis')
                      ->onDelete('cascade');
            } catch (\Exception $e) {
                // Foreign key might already exist, skip silently
                if (!str_contains($e->getMessage(), 'already exists')) {
                    throw $e;
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penitipan', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
    }
};
