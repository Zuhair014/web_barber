<?php

namespace Database\Seeders;

use App\Models\Barber;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Barbershop',
            'email' => 'admin@barbershop.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        Service::create([
            'name' => 'Regular Cut',
            'description' => 'Potong rambut klasik dengan styling rapi.',
            'duration_minutes' => 30,
            'price' => 50000,
        ]);

        Service::create([
            'name' => 'Beard Trim',
            'description' => 'Perawatan jenggot dan kumis agar rapi.',
            'duration_minutes' => 20,
            'price' => 35000,
        ]);

        Service::create([
            'name' => 'Premium Grooming',
            'description' => 'Paket lengkap potong rambut + shave + perawatan.',
            'duration_minutes' => 60,
            'price' => 95000,
        ]);

        Barber::create([
            'name' => 'Rian',
            'specialty' => 'Classic Cut',
            'experience_years' => 7,
            'bio' => 'Spesialis potong klasik dan style modern.',
        ]);

        Barber::create([
            'name' => 'Adit',
            'specialty' => 'Beard Specialist',
            'experience_years' => 5,
            'bio' => 'Ahli styling jenggot dan treatment wajah.',
        ]);
    }
}
