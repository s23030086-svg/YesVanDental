<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // INVOCAR ARCHIVO DE ROLES
        $this->call(RolSeeder::class);

        // CREAR USUARIOS Y ASIGNAR ROLES
        User::factory()->create([
            'name' => 'Administrador YesVanDental',
            'email' => 'admin@yesvandental.com',
        ])->assignRole('Administrador');

        User::factory()->create([
            'name' => 'Odontologo YesVanDental',
            'email' => 'odontologo@yesvandental.com',
        ])->assignRole('Odontologo');

        User::factory()->create([
            'name' => 'Secretaria YesVanDental',
            'email' => 'secretaria@yesvandental.com',
        ])->assignRole('Secretaria');

        User::factory()->create([
            'name' => 'Paciente YesVanDental',
            'email' => 'paciente@yesvandental.com',
        ])->assignRole('Paciente');

        // CREAR REGISTROS DE PRUEBA
        \App\Models\Paciente::factory(10)->create();
        \App\Models\Odontologo::factory(5)->create();
        \App\Models\Tratamiento::factory(8)->create();
        \App\Models\Cita::factory(15)->create();
        \App\Models\Pago::factory(15)->create();
        \App\Models\Receta::factory(10)->create();
        \App\Models\Expediente::factory(10)->create();
    }
}
