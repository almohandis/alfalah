<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 0 = review plan built from Juz's (default, all existing plans), 1 = built from Surahs.
     */
    public function up(): void
    {
        Schema::table('review_plans', function (Blueprint $table) {
            $table->tinyInteger('type')->default(0)->after('face_text');
        });
    }

    public function down(): void
    {
        Schema::table('review_plans', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
