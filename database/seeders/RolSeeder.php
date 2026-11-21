<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // CREAR ROLES
        $admin = Role::firstOrCreate(['name' => 'Administrador']);
        $odontologo = Role::firstOrCreate(['name' => 'Odontologo']);
        $secretaria = Role::firstOrCreate(['name' => 'Secretaria']);
        $paciente = Role::firstOrCreate(['name' => 'Paciente']);

        // CREAR PERMISOS
        $permisos = [
            'Ver pacientes',
            'Crear pacientes',
            'Actualizar pacientes',
            'Eliminar pacientes',

            'Ver odontologos',
            'Crear odontologos',
            'Actualizar odontologos',
            'Eliminar odontologos',

            'Ver expedientes',
            'Crear expedientes',
            'Actualizar expedientes',
            'Eliminar expedientes',

            'Ver tratamientos',
            'Crear tratamientos',
            'Actualizar tratamientos',
            'Eliminar tratamientos',
            'Actualizar precios',

            'Ver citas',
            'Crear citas',
            'Actualizar citas',
            'Cancelar citas',
            'Eliminar citas',

            'Ver pagos',
            'Registrar pagos',
            'Actualizar pagos',
            'Eliminar pagos',

            'Ver recetas',
            'Crear recetas',
            'Actualizar recetas',
            'Eliminar recetas',

            'Ver citas propias',
            'Crear citas propias',
            'Cancelar citas propias'
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso]);
        }

        // ADMINISTRADOR => TODOS LOS PERMISOS
        $admin->givePermissionTo(Permission::all());

        // ODONTOLOGO => GESTION CLINICA
        $odontologo->givePermissionTo([
            'Ver pacientes',
            'Actualizar pacientes',
            'Ver expedientes',
            'Crear expedientes',
            'Actualizar expedientes',
            'Ver tratamientos',
            'Crear tratamientos',
            'Actualizar tratamientos',
            'Ver citas',
            'Crear citas',
            'Actualizar citas',
            'Cancelar citas',
            'Ver recetas',
            'Crear recetas',
            'Actualizar recetas'
        ]);

        // SECRETARIA => GESTION ADMINISTRATIVA
        $secretaria->givePermissionTo([
            'Ver pacientes',
            'Crear pacientes',
            'Actualizar pacientes',
            'Ver tratamientos',
            'Ver citas',
            'Crear citas',
            'Actualizar citas',
            'Cancelar citas',
            'Ver pagos',
            'Registrar pagos'
        ]);

        // PACIENTE => SUS PROPIAS CITAS
        $paciente->givePermissionTo([
            'Ver citas propias',
            'Crear citas propias',
            'Cancelar citas propias'
        ]);
    }
}
