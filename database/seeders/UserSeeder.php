<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Carlos Admin',
            'email' => 'admin@veterinaria.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Dra. Gaby Gn',
            'email' => 'vet@veterinaria.com',
            'password' => Hash::make('password123'),
            'role' => 'veterinario',
        ]);

        User::create([
            'name' => 'Stibhen Verde',
            'email' => 'cliente@veterinaria.com',
            'password' => Hash::make('password123'),
            'role' => 'propietario',
        ]);
    }
}
