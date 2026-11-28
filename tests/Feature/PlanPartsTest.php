<?php

use App\Models\ReviewPlan;
use App\Models\SavePlan;
use App\Services\PlanParts;

beforeEach(fn () => seedQuran());

it('lists 114 arabic surah names', function () {
    $s = app(PlanParts::class)->surahs();
    expect($s)->toHaveCount(114)
        ->and($s->keys()->first())->toBe(1)
        ->and($s->keys()->last())->toBe(114)
        ->and($s[1])->toBe('الفاتحة')
        ->and($s[114])->toBe('الناس');
});

it('finds incomplete surahs for reverse selections', function (array $juzs, array $expected) {
    expect(app(PlanParts::class)->incompleteSurahsForReverse($juzs))->toBe($expected);
})->with([
    'juz 3' => [[3], [2, 3]],
    'juz 1-3' => [[1, 2, 3], [3]],
    'juz 1' => [[1], [2]],
    'juz 30' => [[30], []],
    'juz 28-30' => [[28, 29, 30], []],
    'juz 28,30' => [[28, 30], []],
]);

it('orders reverse multi-juz parts by surah desc then ayah asc', function () {
    $plan = SavePlan::factory()->create(['direction' => 0]);
    $plan->juzs()->sync([30, 28, 29]);
    $parts = app(PlanParts::class)->savePlanParts($plan);

    $mulk = $parts->where('rank', 67)->pluck('start')->values()->all();
    $sortedMulk = $mulk;
    sort($sortedMulk);

    expect($parts->first()->rank)->toBe(114)
        ->and($parts->last()->rank)->toBe(58)
        ->and($mulk)->not->toBeEmpty()
        ->and($mulk)->toBe($sortedMulk);
});

it('orders forward multi-juz parts in quran order without duplicates', function () {
    $plan = SavePlan::factory()->create(['direction' => 1]);
    $plan->juzs()->sync([30, 28]);
    $parts = app(PlanParts::class)->savePlanParts($plan);

    expect($parts->first()->rank)->toBe(58)
        ->and($parts->last()->rank)->toBe(114)
        ->and($parts->pluck('id')->unique()->count())->toBe($parts->count())
        ->and($parts->pluck('juz')->unique()->values()->all())->toBe([28, 30]);
});

it('builds surah review parts in quran order', function () {
    $plan = ReviewPlan::factory()->create(['type' => 1]);
    $plan->surahRows()->createMany([['surah' => 114], ['surah' => 67]]);
    $parts = app(PlanParts::class)->reviewPlanParts($plan);

    expect($parts->pluck('rank')->unique()->values()->all())->toBe([67, 114]);
});

it('builds juz review parts from the selected juzs', function () {
    $plan = ReviewPlan::factory()->create(['type' => 0]);
    $plan->juzs()->sync([30]);
    $parts = app(PlanParts::class)->reviewPlanParts($plan);

    expect($parts->pluck('juz')->unique()->values()->all())->toBe([30]);
});

it('picks the first juz in plan order', function () {
    $svc = app(PlanParts::class);
    expect($svc->firstJuzInPlanOrder([30, 28], true))->toBe(28)
        ->and($svc->firstJuzInPlanOrder([28, 30], false))->toBe(30);
});
