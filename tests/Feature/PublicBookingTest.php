<?php

use App\Models\Booking;
use App\Models\Division;
use App\Models\Room;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

test('public booking form displays rooms and divisions without admin or quick-fill links in sidebar', function () {
    $this->seed(DatabaseSeeder::class);
    $admin = User::where('role', 'admin')->firstOrFail();

    $response = $this->actingAs($admin)->get('/');

    $response->assertStatus(200)
        ->assertSee('Pesan Ruang Meeting')
        ->assertSee('Detail Pemesanan')
        ->assertSee('Runtunan Jadwal')
        ->assertSee('IT')
        ->assertSee('Keuangan')
        ->assertSee('Arsip')
        ->assertSee('Sekretariat')
        ->assertSee('Ruang Rapat Melati')
        ->assertDontSee('Dashboard Admin')
        ->assertDontSee('Login Admin')
        ->assertDontSee('Isi Formulir Cepat')
        ->assertDontSee('Jadwal Per Jam (08:00 - 17:00 WIB)');
});

test('public schedule page displays hourly schedule separately from booking form', function () {
    $this->seed(DatabaseSeeder::class);

    $response = $this->get('/jadwal');

    $response->assertStatus(200)
        ->assertSee('Runtunan Jadwal Jam Ruangan')
        ->assertSee('08:00 - 09:00')
        ->assertSee('Ruang Rapat Melati')
        ->assertDontSee('Dashboard Admin')
        ->assertDontSee('Isi Formulir Cepat');
});

test('first booking on an available predefined slot is automatically approved with screenshot popup', function () {
    $this->seed(DatabaseSeeder::class);
    $room = Room::where('is_active', true)->firstOrFail();
    $division = Division::where('name', 'IT')->firstOrFail();
    $date = now()->format('Y-m-d');

    $response = $this->post('/booking', [
        'requester_name' => 'Andi Pratama',
        'division_id' => $division->id,
        'room_id' => $room->id,
        'booking_date' => $date,
        'slots' => ['09:00', '10:00'],
        'purpose' => 'Sinkronisasi Server',
    ]);

    $response->assertRedirect(route('booking.form', ['date' => $date, 'room_id' => $room->id]));
    $response->assertSessionHas('booking_result', function ($result) {
        return $result['type'] === 'approved'
            && $result['requester_name'] === 'Andi Pratama'
            && $result['division_name'] === 'IT'
            && $result['time_range'] === '09:00 - 11:00 WIB';
    });

    $this->assertDatabaseHas('bookings', [
        'room_id' => $room->id,
        'division_id' => $division->id,
        'requester_name' => 'Andi Pratama',
        'division_name' => 'IT',
        'status' => 'approved',
        'is_read_by_admin' => false,
    ]);

    $followResponse = $this->get(route('booking.form', ['date' => $date, 'room_id' => $room->id]));
    $followResponse->assertSee('SCREENSHOT')
        ->assertSee('Andi Pratama');
});

test('subsequent conflicting booking is automatically rejected and reveals current room holder', function () {
    $this->seed(DatabaseSeeder::class);
    $room = Room::where('is_active', true)->firstOrFail();
    $itDivision = Division::where('name', 'IT')->firstOrFail();
    $finDivision = Division::where('name', 'Keuangan')->firstOrFail();
    $date = now()->format('Y-m-d');

    // First requester succeeds
    $this->post('/booking', [
        'requester_name' => 'Budi Santoso',
        'division_id' => $itDivision->id,
        'room_id' => $room->id,
        'booking_date' => $date,
        'slots' => ['09:00'],
        'purpose' => 'Rapat IT',
    ]);

    // Second requester tries overlapping slot -> rejected with holder info
    $secondResponse = $this->post('/booking', [
        'requester_name' => 'Siti Aminah',
        'division_id' => $finDivision->id,
        'room_id' => $room->id,
        'booking_date' => $date,
        'slots' => ['09:00', '10:00'],
        'purpose' => 'Audit Keuangan',
    ]);

    $secondResponse->assertSessionHas('booking_result', function ($result) {
        return $result['type'] === 'rejected'
            && $result['holder_name'] === 'Budi Santoso'
            && $result['holder_division'] === 'IT'
            && str_contains($result['message'], 'Budi Santoso');
    });

    $this->assertDatabaseHas('bookings', [
        'requester_name' => 'Siti Aminah',
        'division_name' => 'Keuangan',
        'status' => 'rejected',
        'is_read_by_admin' => false,
    ]);
});

test('non predefined or non contiguous slots are rejected by validation', function () {
    $this->seed(DatabaseSeeder::class);
    $room = Room::where('is_active', true)->firstOrFail();
    $division = Division::where('name', 'Arsip')->firstOrFail();
    $date = now()->format('Y-m-d');

    $this->post('/booking', [
        'requester_name' => 'Dina',
        'division_id' => $division->id,
        'room_id' => $room->id,
        'booking_date' => $date,
        'slots' => ['09:15'],
    ])->assertSessionHasErrors('slots.0');

    $this->post('/booking', [
        'requester_name' => 'Dina',
        'division_id' => $division->id,
        'room_id' => $room->id,
        'booking_date' => $date,
        'slots' => ['08:00', '10:00'],
    ])->assertSessionHasErrors('slots');
});

test('admin receives incoming booking messages on dashboard and can mark them read', function () {
    $this->seed(DatabaseSeeder::class);
    $admin = User::where('role', 'admin')->firstOrFail();
    $room = Room::where('is_active', true)->firstOrFail();
    $division = Division::where('name', 'Sekretariat')->firstOrFail();
    $date = now()->format('Y-m-d');

    $this->post('/booking', [
        'requester_name' => 'Rina Kartika',
        'division_id' => $division->id,
        'room_id' => $room->id,
        'booking_date' => $date,
        'slots' => ['13:00'],
        'purpose' => 'Rapat Sekretariat',
    ]);

    $this->actingAs($admin)
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('Rina Kartika')
        ->assertSee('Sekretariat');

    $this->actingAs($admin)
        ->post(route('admin.bookings.mark-read'))
        ->assertRedirect();

    expect(Booking::where('is_read_by_admin', false)->count())->toBe(0);
});
