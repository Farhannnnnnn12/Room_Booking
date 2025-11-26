<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@kampus.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Lecturer User
        User::create([
            'name' => 'Dr. Ahmad Wijaya',
            'email' => 'ahmad@kampus.ac.id',
            'password' => Hash::make('password'),
            'role' => 'lecturer',
        ]);

        // Create Student Users
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@kampus.ac.id',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@kampus.ac.id',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        User::create([
            'name' => 'Farhan Surya',
            'email' => 'farhan11@example.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // Create Rooms
        Room::create([
            'name' => 'Ruang Kelas A101',
            'capacity' => 40,
            'facilities' => 'Proyektor, Papan Tulis, AC, Sound System',
            'is_active' => true,
        ]);

        Room::create([
            'name' => 'Ruang Kelas A102',
            'capacity' => 30,
            'facilities' => 'Proyektor, Papan Tulis, AC',
            'is_active' => true,
        ]);

        Room::create([
            'name' => 'Laboratorium Komputer',
            'capacity' => 25,
            'facilities' => '25 Unit Komputer, Proyektor, AC, Internet',
            'is_active' => true,
        ]);

        Room::create([
            'name' => 'Ruang Rapat Gedung A',
            'capacity' => 20,
            'facilities' => 'Meja Rapat, Proyektor, AC, Sound System, Whiteboard',
            'is_active' => true,
        ]);

        Room::create([
            'name' => 'Auditorium',
            'capacity' => 200,
            'facilities' => 'Panggung, Sound System, Proyektor, AC, Lighting',
            'is_active' => true,
        ]);
    }
}
