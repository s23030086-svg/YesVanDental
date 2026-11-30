<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Paciente;
use Database\Seeders\RolSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Symfony\Component\HttpFoundation\Response;

class PacienteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolSeeder::class);
    }

    // Consultar todos los pacientes
    public function test_index(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        Paciente::factory(3)->create();

        $response = $this->getJson('/api/pacientes');

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [
                    [
                        'id_paciente',
                        'nombre',
                        'apellido',
                        'fecha_nacimiento',
                        'sexo',
                        'telefono',
                        'correo',
                        'direccion'
                    ]
                ]
            ]);
    }

    // Consultar un paciente específico
    public function test_show(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        $paciente = Paciente::factory()->create();

        $response = $this->getJson("/api/pacientes/{$paciente->id_paciente}");

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'data' => [
                    'id_paciente',
                    'nombre',
                    'apellido',
                    'fecha_nacimiento',
                    'sexo',
                    'telefono',
                    'correo',
                    'direccion'
                ]
            ]);
    }

    // Registrar un paciente
    public function test_store(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        $data = [
            'nombre' => 'Carlos',
            'apellido' => 'Mendoza',
            'fecha_nacimiento' => '2010-05-15',
            'sexo' => 'M',
            'telefono' => '7861234567',
            'correo' => 'carlos@example.com',
            'direccion' => 'Ciudad Hidalgo'
        ];

        $response = $this->postJson('/api/pacientes', $data);

        $response->assertStatus(Response::HTTP_CREATED);

        $this->assertDatabaseHas('pacientes', [
            'nombre' => 'Carlos',
            'correo' => 'carlos@example.com'
        ]);
    }

    // Actualizar un paciente
    public function test_update(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        $paciente = Paciente::factory()->create();

        $response = $this->putJson(
            "/api/pacientes/{$paciente->id_paciente}",
            ['nombre' => 'Carlos Actualizado']
        );

        $response->assertStatus(Response::HTTP_OK);

        $this->assertDatabaseHas('pacientes', [
            'id_paciente' => $paciente->id_paciente,
            'nombre' => 'Carlos Actualizado'
        ]);
    }

    // Eliminar un paciente
    public function test_destroy(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        $paciente = Paciente::factory()->create();

        $response = $this->deleteJson(
            "/api/pacientes/{$paciente->id_paciente}"
        );

        $response->assertStatus(Response::HTTP_NO_CONTENT);

        $this->assertDatabaseMissing('pacientes', [
            'id_paciente' => $paciente->id_paciente
        ]);
    }

    // Verificar que un paciente no pueda consultar todos los pacientes
    public function test_paciente_no_puede_ver_pacientes(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Paciente')
        );

        $response = $this->getJson('/api/pacientes');

        $response->assertStatus(Response::HTTP_FORBIDDEN);
    }
}
