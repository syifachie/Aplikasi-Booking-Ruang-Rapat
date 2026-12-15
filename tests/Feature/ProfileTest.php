<?php

use App\Models\User;

test('profile page is displayed for admin', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this
        ->actingAs($admin)
        ->get('/profile');

    $response->assertOk();
});

test('profile information can be updated', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this
        ->actingAs($admin)
        ->patch('/profile', [
            'name' => 'Admin Updated',
            'email' => 'admin-updated@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $admin->refresh();

    $this->assertSame('Admin Updated', $admin->name);
    $this->assertSame('admin-updated@example.com', $admin->email);
    $this->assertNull($admin->email_verified_at);
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this
        ->actingAs($admin)
        ->patch('/profile', [
            'name' => 'Admin Updated',
            'email' => $admin->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertNotNull($admin->refresh()->email_verified_at);
});

test('admin can delete their account', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this
        ->actingAs($admin)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($admin->fresh());
});

test('correct password must be provided to delete account', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this
        ->actingAs($admin)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profile');

    $this->assertNotNull($admin->fresh());
});
