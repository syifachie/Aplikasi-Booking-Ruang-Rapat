<?php

use App\Models\Division;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

test('admin can crud divisions from admin dashboard', function () {
    $this->seed(DatabaseSeeder::class);
    $admin = User::where('role', 'admin')->firstOrFail();

    // List
    $this->actingAs($admin)
        ->get(route('divisions.index'))
        ->assertOk()
        ->assertSee('IT')
        ->assertSee('Keuangan')
        ->assertSee('Arsip')
        ->assertSee('Sekretariat');

    // Create
    $this->actingAs($admin)
        ->post(route('divisions.store'), [
            'name' => 'Humas',
            'description' => 'Hubungan Masyarakat',
            'is_active' => '1',
        ])
        ->assertRedirect(route('divisions.index'));

    $division = Division::where('name', 'Humas')->firstOrFail();

    // Update
    $this->actingAs($admin)
        ->put(route('divisions.update', $division), [
            'name' => 'Humas & Protokol',
            'description' => 'Updated desc',
            'is_active' => '1',
        ])
        ->assertRedirect(route('divisions.index'));

    expect($division->fresh()->name)->toBe('Humas & Protokol');

    // Delete
    $this->actingAs($admin)
        ->delete(route('divisions.destroy', $division))
        ->assertRedirect(route('divisions.index'));

    expect(Division::find($division->id))->toBeNull();
});

test('guests cannot access division crud', function () {
    $this->get(route('divisions.index'))->assertRedirect(route('login'));
});
