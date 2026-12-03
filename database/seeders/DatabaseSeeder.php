<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Mascota;
use App\Models\Cita;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrador Clínica',
            'email' => 'admin@veterinaria.com',
            'password' => Hash::make('Admin12345'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $vet = User::create([
            'name' => 'Dra. Gaby Gómez',
            'email' => 'veterinario@veterinaria.com',
            'password' => Hash::make('Vet12345'),
            'role' => 'veterinario',
            'email_verified_at' => now(),
        ]);

        $propietario1 = User::create([
            'name' => 'Stibhen Verde',
            'email' => 'propietario@veterinaria.com',
            'password' => Hash::make('Prop1-123'),
            'role' => 'propietario',
            'email_verified_at' => now(),
        ]);

        $propietario2 = User::create([
            'name' => 'JH De la Cruz',
            'email' => 'propietario2@veterinaria.com',
            'password' => Hash::make('Prop2-123'),
            'role' => 'propietario',
            'email_verified_at' => now(),
        ]);

        $mascota = Mascota::create([
            'user_id' => $propietario1->id,
            'nombre' => 'Max',
            'especie' => 'Perro',
            'raza' => 'Labrador',
            'sexo' => 'Macho',
            'fecha_nacimiento' => '2023-05-10',
            'peso' => 24.5,
            'observaciones' => 'Vacunas al día',
        ]);

        $mascota2 =Mascota::create([
                'user_id' => $propietario2->id,
                'nombre' => 'Luna',
                'especie' => 'Gato',
                'raza' => 'Siamés',
                'sexo' => 'Hembra',
                'fecha_nacimiento' => '2022-08-15',
                'peso' => 4.2,
                'observaciones' => 'Vacunas al día.',
            ]);

        Cita::create([
            'user_id' => $propietario1->id,
            'mascota_id' => $mascota->id,
            'fecha' => now()->addDays(2)->format('Y-m-d'),
            'hora' => '10:30',
            'motivo' => 'Control general y desparasitación',
            'estado' => 'Pendiente',
        ]);
    }
    
}
