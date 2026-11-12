<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Mascota;

class MascotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $propietario = User::where('email', 'cliente@veterinaria.com')->first();

        if ($propietario) {
            Mascota::create([
                'user_id' => $propietario->id,
                'nombre' => 'Max',
                'especie' => 'Perro',
                'raza' => 'Golden Retriever',
                'sexo' => 'Macho',
                'fecha_nacimiento' => '2021-05-10',
                'peso' => 28.5,
                'observaciones' => 'Alergia a las pulgas.',
            ]);

            Mascota::create([
                'user_id' => $propietario->id,
                'nombre' => 'Luna',
                'especie' => 'Gato',
                'raza' => 'Siamés',
                'sexo' => 'Hembra',
                'fecha_nacimiento' => '2022-08-15',
                'peso' => 4.2,
                'observaciones' => 'Vacunas al día.',
            ]);
        }
    }
}
