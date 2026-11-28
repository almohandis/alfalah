<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "uses()" function to bind a different classes or traits.
|
*/

uses(TestCase::class, RefreshDatabase::class)->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function seedQuran(): void
{
    test()->seed([\Database\Seeders\PartSeeder::class, \Database\Seeders\JuzSeeder::class]);
}

function payload(\App\Models\Folder $folder, array $overrides = []): array
{
    return array_merge([
        'name' => 'خطة اختبار',
        'folder_id' => $folder->id,
        'juz_text' => 'الجزء',
        'day_text' => 'الأيام',
        'face_text' => 'الأوجه',
        'direction' => 1,
        'juzs' => [30],
        'save_faces' => 1,
        'confirm_faces' => 0,
        'days' => 5,
    ], $overrides);
}

function reviewPayload(\App\Models\Folder $folder, array $overrides = []): array
{
    return array_merge([
        'name' => 'مراجعة اختبار',
        'folder_id' => $folder->id,
        'juz_text' => 'الأجزاء',
        'day_text' => 'الأيام',
        'face_text' => 'الأوجه',
        'type' => 0,
        'juzs' => [30],
        'review_faces' => 1,
        'days' => 5,
    ], $overrides);
}

function signIn(): \App\Models\User
{
    $user = \App\Models\User::factory()->create();
    test()->actingAs($user);

    return $user;
}
