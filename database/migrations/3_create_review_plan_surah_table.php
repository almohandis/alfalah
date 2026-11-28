<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Surahs selected by a Surah-type review plan. `surah` is the Surah number (parts.rank, 1-114).
     */
    public function up(): void
    {
        Schema::create('review_plan_surah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_plan_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('surah');
            $table->timestamps();
            $table->unique(['review_plan_id', 'surah']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_plan_surah');
    }
};
