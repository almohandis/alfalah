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
