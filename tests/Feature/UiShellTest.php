<?php

it('renders the app shell without vite and with the theme toggle', function () {
    signIn();
    $html = $this->get(route('folders'))->assertOk()->getContent();

    expect($html)->toContain('data-testid="theme-toggle"')
        ->toContain('cdn.tailwindcss.com')
        ->toContain("darkMode: 'class'")
        ->not->toContain('/build/assets/');
});

it('renders the login page with the theme toggle', function () {
    $this->get('/')->assertOk()->assertSee('data-testid="theme-toggle"', false);
});

it('renders folder pages with counts', function () {
    seedQuran();
    signIn();
    $folder = \App\Models\Folder::factory()->create(['name' => 'حلقة الاختبار']);
    \App\Models\SavePlan::factory()->create(['folder_id' => $folder->id]);

    $this->get(route('folders'))->assertOk()->assertSee('حلقة الاختبار');
    $this->get(route('folders-save-plans'))->assertOk()
        ->assertSee('حلقة الاختبار')
        ->assertSee(route('save-plans', $folder), false)
        ->assertSee('1 خطة');
    $this->get(route('folders-review-plans'))->assertOk();
    $this->get(route('add-folder'))->assertOk()->assertSee('name="name"', false);
    $this->get(route('edit-folder', $folder))->assertOk()->assertSee('value="حلقة الاختبار"', false);
});

it('keeps input when a folder type change is refused', function () {
    seedQuran();
    signIn();
    $folder = \App\Models\Folder::factory()->create();
    \App\Models\SavePlan::factory()->create(['folder_id' => $folder->id]);

    $this->post(route('update-folder', $folder), ['name' => 'اسم جديد', 'type' => 1])
        ->assertSessionHasErrors()
        ->assertSessionHasInput('name', 'اسم جديد');
});

it('renders login and profile pages in the new shell', function () {
    $this->get('/')->assertOk()
        ->assertSee('تسجيل الدخول')
        ->assertSee('data-testid="theme-toggle"', false)
        ->assertSee('class="btn-primary w-full"', false);

    signIn();
    $this->get(route('profile.edit'))->assertOk()
        ->assertSee('data-testid="theme-toggle"', false)
        ->assertSee('الملف الشخصي')
        ->assertDontSee('bg-gray-800', false);
});

it('preselects the stored folder type on the edit form and save on the add form', function () {
    signIn();
    $folder = \App\Models\Folder::factory()->review()->create();

    expect($this->get(route('edit-folder', $folder))->getContent())->toMatch('/name="type" value="1"[^>]*checked/');
    expect($this->get(route('add-folder'))->getContent())->toMatch('/name="type" value="0"[^>]*checked/');
});
