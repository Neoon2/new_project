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
        if (!Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table) {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        } else {
            // Table exists, check if it has the correct structure
            if (!Schema::hasColumn('password_reset_tokens', 'email')) {
                Schema::table('password_reset_tokens', function (Blueprint $table) {
                    $table->string('email')->primary()->first();
                    $table->string('token')->after('email');
                    $table->timestamp('created_at')->nullable()->after('token');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
    }
};
