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
        Schema::table('services', function (Blueprint $table) {
            $table->integer('duration')->default(90)->after('description'); // Duration in minutes
            $table->enum('difficulty', ['low', 'medium', 'high'])->default('medium')->after('duration');
            $table->string('image_url')->nullable()->after('difficulty');
            $table->boolean('is_active')->default(true)->after('image_url');
            $table->integer('booking_count')->default(0)->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['duration', 'difficulty', 'image_url', 'is_active', 'booking_count']);
        });
    }
};
