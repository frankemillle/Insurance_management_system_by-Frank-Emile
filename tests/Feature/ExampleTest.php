<?php

test('redirects to login for unauthenticated users', function () {
    $response = $this->get('/');

    $response->assertRedirect('/login');
});

test('can access dashboard when authenticated', function () {
    $user = \App\Models\User::factory()->create();

    $response = $this->actingAs($user)->get('/dashboard');

    $response->assertStatus(200);
});
