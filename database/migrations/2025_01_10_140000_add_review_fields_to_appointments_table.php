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
        Schema::table('appointments', function (Blueprint $table) {
            $table->integer('review_rating')->nullable()->after('status');
            $table->text('review_text')->nullable()->after('review_rating');
            $table->timestamp('reviewed_at')->nullable()->after('review_text');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['review_rating', 'review_text', 'reviewed_at']);
        });
    }
};
