<?php

use App\Models\Folder;
use App\Models\SavePlan;

const REVERSE_RULE_MESSAGE = 'لا يمكن إنشاء خطة بالاتجاه من الناس إلى الفاتحة لأن الأجزاء المختارة لا تحتوي على سور كاملة';

beforeEach(function () {
    seedQuran();
    signIn();
});

it('creates a forward plan over several juzs', function () {
    $folder = Folder::factory()->create();
    $this->post(route('create-save-plan'), payload($folder, ['direction' => 1, 'juzs' => [30, 28]]))
        ->assertSessionHasNoErrors();

    $plan = SavePlan::latest('id')->first();
    expect($plan->juzs->pluck('id')->sort()->values()->all())->toBe([28, 30])
        ->and($plan->juz)->toBe(28);
});

it('rejects a reverse plan with incomplete surahs and keeps input', function () {
    $folder = Folder::factory()->create();
    $this->post(route('create-save-plan'), payload($folder, ['direction' => 0, 'juzs' => [3]]))
        ->assertSessionHasErrors()
        ->assertSessionHasInput('juzs', [3]);

    expect(session('errors')->all())->toContain(REVERSE_RULE_MESSAGE)
        ->and(SavePlan::count())->toBe(0);
});

it('accepts a reverse plan over whole surahs and stores the highest juz', function () {
    $folder = Folder::factory()->create();
    $this->post(route('create-save-plan'), payload($folder, ['direction' => 0, 'juzs' => [28, 29, 30]]))
        ->assertSessionHasNoErrors();

    expect(SavePlan::first()->juz)->toBe(30);
});

it('requires at least one juz', function () {
    $folder = Folder::factory()->create();
    $this->post(route('create-save-plan'), payload($folder, ['juzs' => []]))
        ->assertSessionHasErrors('juzs');
});

it('applies the rule on update too', function () {
    $plan = SavePlan::factory()->create(['direction' => 1]);
    $plan->juzs()->sync([3]);

    $this->post(route('update-save-plan', $plan), payload($plan->folder, ['direction' => 0, 'juzs' => [3]]))
        ->assertSessionHasErrors()
        ->assertSessionHasInput('direction', 0);

    expect($plan->fresh()->direction)->toBe(1);
});

it('updates the juz selection', function () {
    $plan = SavePlan::factory()->create(['direction' => 1]);
    $plan->juzs()->sync([30]);

    $this->post(route('update-save-plan', $plan), payload($plan->folder, ['direction' => 1, 'juzs' => [1, 2]]))
        ->assertSessionHasNoErrors();

    expect($plan->fresh()->juzs->pluck('id')->sort()->values()->all())->toBe([1, 2])
        ->and($plan->fresh()->juz)->toBe(1);
});

it('still lists, prints and edits a grandfathered reverse plan', function () {
    $plan = SavePlan::factory()->create(['direction' => 0, 'juz' => 3]);
    $plan->juzs()->sync([3]);

    $this->get(route('save-plans', $plan->folder_id))->assertOk()->assertSee($plan->name);
    $this->get(route('print-save-plan', $plan))->assertOk();
    $this->get(route('edit-save-plan', $plan))->assertOk();
});

it('prints uneven multi-juz plans and rejects tampered duplicates', function () {
    $folder = Folder::factory()->create();
    $this->post(route('create-save-plan'), payload($folder, ['direction' => 0, 'juzs' => [30, 28, 28], 'save_faces' => 1.5]))
        ->assertSessionHasErrors('juzs.1');

    $this->post(route('create-save-plan'), payload($folder, ['direction' => 0, 'juzs' => [30, 28], 'save_faces' => 1.5]))
        ->assertSessionHasNoErrors();

    $plan = SavePlan::latest('id')->first();
    $parts = $this->get(route('print-save-plan', $plan))->assertOk()->viewData('parts');
    expect($parts->pluck('id')->unique()->count())->toBe($parts->count())
        ->and($parts->first()->rank)->toBe(114);
});

it('shows the juz list on the save plans page', function () {
    $plan = SavePlan::factory()->create();
    $plan->juzs()->sync([28, 30]);

    $this->get(route('save-plans', $plan->folder_id))->assertOk()->assertSee('28، 30');
});

it('shows the juz chips and reverse hint on the add form', function () {
    Folder::factory()->create();
    $this->get(route('add-save-plan'))->assertOk()
        ->assertSee('name="juzs[]"', false)
        ->assertSee('في اتجاه الحفظ من الناس إلى الفاتحة يجب أن تحتوي الأجزاء المختارة على سور كاملة');
});

it('preselects the plan juzs on the edit form', function () {
    $plan = SavePlan::factory()->create();
    $plan->juzs()->sync([29]);

    $html = $this->get(route('edit-save-plan', $plan))->assertOk()->getContent();
    expect($html)->toMatch('/value="29"[^>]*checked/');
});
