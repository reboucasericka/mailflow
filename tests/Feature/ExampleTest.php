<?php

use App\Models\User;

it('redirects the home page to the dashboard', function () {
    User::factory()->create();

    $response = $this->get('/');

    $response->assertRedirect(route('dashboard'));
});
