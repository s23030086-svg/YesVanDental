<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Paciente;
use App\Models\Odontologo;
use App\Models\Tratamiento;
use App\Models\Cita;
use App\Models\Pago;
use App\Models\Receta;
use App\Models\Expediente;
use Illuminate\Support\Facades\DB;

class PruebasSeeder extends Seeder
{
    public function run(): void
    {
        // Evitar cargar los mismos datos más de una vez
        if (Paciente::where('correo', 'like', 'pruebas.paciente%@yesvandental.test')->exists()) {
            $this->command->info('Los datos de prueba ya fueron cargados.');
            return;
        }

        DB::transaction(function () {

            // Crear 5 pacientes ficticios
            $pacientes = collect();

            for ($i = 1; $i <= 5; $i++) {
                $pacientes->push(Paciente::factory()->create([
                    'correo' => 'pruebas.paciente' . $i . '@yesvandental.test',
                ]));
            }

            // Crear 3 odontólogos ficticios
            $odontologos = collect();

            for ($i = 1; $i <= 3; $i++) {
                $odontologos->push(Odontologo::factory()->create([
                    'correo' => 'pruebas.odontologo' . $i . '@yesvandental.test',
                ]));
            }

            // Crear 4 tratamientos
            $tratamientos = Tratamiento::factory(4)->create();

            // Crear 6 citas relacionadas con los registros anteriores
            $citas = collect();

            for ($i = 0; $i < 6; $i++) {
                $citas->push(Cita::factory()->create([
                    'id_paciente' => $pacientes->random()->id_paciente,
                    'id_odontologo' => $odontologos->random()->id_odontologo,
                    'id_tratamiento' => $tratamientos->random()->id_tratamiento,
                ]));
            }

            // Crear 3 pagos relacionados con citas existentes
            for ($i = 0; $i < 3; $i++) {
                Pago::factory()->create([
                    'id_cita' => $citas->random()->id_cita,
                ]);
            }

            // Crear 3 recetas relacionadas con citas existentes
            for ($i = 0; $i < 3; $i++) {
                Receta::factory()->create([
                    'id_cita' => $citas->random()->id_cita,
                ]);
            }

            // Crear 5 expedientes relacionados con los pacientes
            foreach ($pacientes as $paciente) {
                Expediente::factory()->create([
                    'id_paciente' => $paciente->id_paciente,
                ]);
            }
        });

        $this->command->info('Datos ficticios cargados correctamente.');
    }
}
