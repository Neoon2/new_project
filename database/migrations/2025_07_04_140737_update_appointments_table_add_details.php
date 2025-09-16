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
            $table->string('home_address')->nullable()->change(); // make home_address nullable

            $table->string('type')->nullable()->after('home_address');
            $table->string('hotel_address')->nullable()->after('type');
            $table->string('landmark')->nullable()->after('hotel_address');
            $table->integer('pax')->nullable()->after('landmark');
            $table->integer('hours')->nullable()->after('pax');
            $table->string('branch')->nullable()->after('hours');
            $table->string('therapist')->nullable()->after('branch');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['type', 'hotel_address', 'landmark', 'pax', 'hours', 'branch', 'therapist']);
            $table->string('home_address')->nullable(false)->change();
        });
    }
};
