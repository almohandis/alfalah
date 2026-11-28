<?php

use App\Models\Folder;
use App\Models\ReviewPlan;

beforeEach(function () {
    seedQuran();
    signIn();
});

it('creates a surah review plan', function () {
    $folder = Folder::factory()->review()->create();
    $this->post(route('create-review-plan'), reviewPayload($folder, ['type' => 1, 'surahs' => [114, 67], 'juzs' => null]))
        ->assertSessionHasNoErrors();

    $plan = ReviewPlan::first();
    expect($plan->type)->toBe(1)
        ->and($plan->surahNumbers())->toBe([67, 114])
        ->and($plan->juzs)->toHaveCount(0);
});

it('creates a juz review plan by default', function () {
    $folder = Folder::factory()->review()->create();
    $this->post(route('create-review-plan'), reviewPayload($folder, ['juzs' => [29, 30]]))
        ->assertSessionHasNoErrors();

    $plan = ReviewPlan::first();
    expect($plan->type)->toBe(0)
        ->and($plan->juzs->pluck('id')->sort()->values()->all())->toBe([29, 30])
        ->and($plan->surahNumbers())->toBe([]);
});

it('requires surahs in surah mode and keeps input', function () {
    $folder = Folder::factory()->review()->create();
    $this->post(route('create-review-plan'), reviewPayload($folder, ['type' => 1, 'juzs' => [1]]))
        ->assertSessionHasErrors('surahs')
        ->assertSessionHasInput('type', 1);
});

it('requires juzs in juz mode', function () {
    $folder = Folder::factory()->review()->create();
    $this->post(route('create-review-plan'), reviewPayload($folder, ['type' => 0, 'juzs' => null, 'surahs' => [1]]))
        ->assertSessionHasErrors('juzs');
});

it('switching a plan from juz to surah drops the juz selection', function () {
    $plan = ReviewPlan::factory()->create(['type' => 0]);
    $plan->juzs()->sync([1, 2]);

    $this->post(route('update-review-plan', $plan), reviewPayload($plan->folder, ['type' => 1, 'surahs' => [108]]))
        ->assertSessionHasNoErrors();

    $plan->refresh();
    expect($plan->juzs)->toHaveCount(0)->and($plan->surahNumbers())->toBe([108]);

    $parts = $this->get(route('print-review-plan', $plan))->assertOk()->viewData('parts');
    expect($parts->pluck('rank')->unique()->values()->all())->toBe([108]);
});

it('switching a plan from surah to juz drops the surah selection', function () {
    $plan = ReviewPlan::factory()->create(['type' => 1]);
    $plan->surahRows()->create(['surah' => 2]);

    $this->post(route('update-review-plan', $plan), reviewPayload($plan->folder, ['type' => 0, 'juzs' => [30], 'surahs' => [2]]))
        ->assertSessionHasNoErrors();

    $plan->refresh();
    expect($plan->surahNumbers())->toBe([])
        ->and($plan->juzs->pluck('id')->all())->toBe([30]);
});

it('prints a one-part surah plan with more faces than parts', function () {
    $plan = ReviewPlan::factory()->create(['type' => 1, 'review_faces' => 2]);
    $plan->surahRows()->create(['surah' => 108]);

    $this->get(route('print-review-plan', $plan))->assertOk()->assertSee('السور :');
});

it('keeps juz review plans printing as before', function () {
    $plan = ReviewPlan::factory()->create();
    $plan->juzs()->sync([30]);

    $this->get(route('print-review-plan', $plan))->assertOk()->assertSee('الأجزاء :');
});

it('shows surah names on the review plans list', function () {
    $plan = ReviewPlan::factory()->create(['type' => 1]);
    $plan->surahRows()->createMany([['surah' => 67], ['surah' => 114]]);

    $this->get(route('review-plans', $plan->folder_id))->assertOk()->assertSee('الملك، الناس');
});

it('shows the type selector, hint and 114 arabic surahs on the add form', function () {
    Folder::factory()->review()->create();
    $html = $this->get(route('add-review-plan'))->assertOk()
        ->assertSee('اختر المراجعة حسب الأجزاء أو حسب السور')
        ->assertSee('name="surahs[]"', false)
        ->assertSee('الناس')
        ->getContent();

    expect(substr_count($html, 'name="surahs[]"'))->toBe(114);
});

it('preselects the type and surahs on the edit form', function () {
    $plan = ReviewPlan::factory()->create(['type' => 1]);
    $plan->surahRows()->create(['surah' => 36]);

    $html = $this->get(route('edit-review-plan', $plan))->assertOk()->getContent();
    expect($html)->toMatch('/name="surahs\[\]" value="36"[^>]*checked/')
        ->toMatch('/<option value="1"[^>]*selected/');
});
