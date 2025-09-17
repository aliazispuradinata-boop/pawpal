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
            // Check if user_id column doesn't exist before adding it
            if (!Schema::hasColumn('penitipan', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penitipan', function (Blueprint $table) {
            if (Schema::hasColumn('penitipan', 'user_id')) {
                // Drop foreign key constraint first, then the column
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
        });
    }
};
