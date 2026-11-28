<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Juz's selected by a save plan. Existing plans get their single `save_plans.juz` copied in.
     */
    public function up(): void
    {
        Schema::create('juz_save_plan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('save_plan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('juz_id')->constrained('juzs');
            $table->timestamps();
            $table->unique(['save_plan_id', 'juz_id']);
        });

        DB::statement(
            'INSERT INTO juz_save_plan (save_plan_id, juz_id, created_at, updated_at) '
            .'SELECT id, juz, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP FROM save_plans'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('juz_save_plan');
    }
};
