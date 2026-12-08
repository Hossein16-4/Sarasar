<?php

it('allows :role registration without a username', function (string $role) {
    $data = [
        'role' => $role,
        'name' => 'Test account',
        'email' => "{$role}@example.com",
        'password' => 'Password123',
        'password_confirmation' => 'Password123',
    ];

    if ($role === 'hotel') {
        $data['city'] = 'Tehran';
    }

    $this->post(route('register.store'), $data)
        ->assertRedirect(route('home'));

    $this->assertDatabaseHas('users', [
        'email' => "{$role}@example.com",
        'role' => $role,
        'username' => null,
    ]);
})->with(['customer', 'hotel']);
