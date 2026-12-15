<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Administrator
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Ruangan',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // 2. Divisi Default
        $divisions = [
            ['name' => 'IT', 'description' => 'Divisi Teknologi Informasi', 'is_active' => true],
            ['name' => 'Keuangan', 'description' => 'Divisi Keuangan dan Akuntansi', 'is_active' => true],
            ['name' => 'Arsip', 'description' => 'Divisi Kearsipan dan Dokumentasi', 'is_active' => true],
            ['name' => 'Sekretariat', 'description' => 'Divisi Sekretariat dan Tata Usaha', 'is_active' => true],
        ];

        foreach ($divisions as $division) {
            Division::updateOrCreate(
                ['name' => $division['name']],
                $division
            );
        }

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
                'is_active' => true,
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
