<?php

use App\Models\ReviewPlan;
use App\Models\SavePlan;
use Illuminate\Support\Facades\DB;

beforeEach(fn () => seedQuran());

it('defaults existing review plans to juz type', function () {
    $plan = ReviewPlan::factory()->create();
    expect($plan->fresh()->type)->toBe(0);
});

it('links save plans to many juzs and review plans to surahs', function () {
    $save = SavePlan::factory()->create();
    $save->juzs()->sync([28, 30]);
    expect($save->juzs()->pluck('juzs.id')->sort()->values()->all())->toBe([28, 30]);

    $review = ReviewPlan::factory()->create(['type' => 1]);
    $review->surahRows()->createMany([['surah' => 114], ['surah' => 2]]);
    expect($review->surahNumbers())->toBe([2, 114]);
});

it('removes pivot rows when a plan is deleted', function () {
    $save = SavePlan::factory()->create();
    $save->juzs()->sync([30]);
    $review = ReviewPlan::factory()->create(['type' => 1]);
    $review->surahRows()->create(['surah' => 1]);

    $save->delete();
    $review->delete();

    expect(DB::table('juz_save_plan')->count())->toBe(0)
        ->and(DB::table('review_plan_surah')->count())->toBe(0);
});
