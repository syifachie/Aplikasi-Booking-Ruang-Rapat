<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@example.com'],   
            [
                'name' => 'Admin Ruangan',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // 2. Akun User Biasa
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        // 3. Contoh Ruang Rapat
        $rooms = [
            [
                'name' => 'Ruang Rapat Melati',
                'capacity' => 8,
                'location' => 'Lantai 1 - Sayap Kiri',
                'facilities' => 'TV 55 inch, HDMI, Whiteboard, AC',
                'is_active' => true,
            ],
            [
                'name' => 'Ruang Rapat Anggrek',
                'capacity' => 16,
                'location' => 'Lantai 2 - Tengah',
                'facilities' => 'Proyektor, Sound System, Whiteboard, Video Conference',
                'is_active' => true,
            ],
            [
                'name' => 'Ruang Rapat Flamboyan',
                'capacity' => 30,
                'location' => 'Lantai 3 - Utama',
                'facilities' => 'Dual Proyektor, Mic Wireless, Podium, AC',
                'is_active' => false,
            ],
        ];

        foreach ($rooms as $room) {
            Room::updateOrCreate(
                ['name' => $room['name']],
                $room
            );
        }
    }
}