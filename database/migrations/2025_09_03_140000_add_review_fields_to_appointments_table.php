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
            if (!Schema::hasColumn('appointments', 'review_rating')) {
                $table->integer('review_rating')->nullable()->after('status');
            }
            if (!Schema::hasColumn('appointments', 'review_text')) {
                $table->text('review_text')->nullable()->after('review_rating');
            }
            if (!Schema::hasColumn('appointments', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('review_text');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $columnsToDrop = [];
            if (Schema::hasColumn('appointments', 'review_rating')) {
                $columnsToDrop[] = 'review_rating';
            }
            if (Schema::hasColumn('appointments', 'review_text')) {
                $columnsToDrop[] = 'review_text';
            }
            if (Schema::hasColumn('appointments', 'reviewed_at')) {
                $columnsToDrop[] = 'reviewed_at';
            }
            
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
