<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Odontologo;
use Database\Seeders\RolSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Symfony\Component\HttpFoundation\Response;

class OdontologoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolSeeder::class);
    }

    // Consultar todos los odontólogos
    public function test_index(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        Odontologo::factory(3)->create();

        $response = $this->getJson('/api/odontologos');

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(3, 'data');
    }

    // Consultar un odontólogo específico
    public function test_show(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        $odontologo = Odontologo::factory()->create();

        $response = $this->getJson(
            "/api/odontologos/{$odontologo->id_odontologo}"
        );

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'data' => [
                    'id_odontologo',
                    'nombre',
                    'apellido',
                    'cedula_profesional',
                    'especialidad',
                    'telefono',
                    'correo'
                ]
            ]);
    }

    // Registrar un odontólogo
    public function test_store(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        $data = [
            'nombre' => 'Carlos',
            'apellido' => 'Mendoza',
            'cedula_profesional' => 'AB12345',
            'especialidad' => 'Odontopediatría',
            'telefono' => '7861234567',
            'correo' => 'carlos.odontologo@example.com'
        ];

        $response = $this->postJson('/api/odontologos', $data);

        $response->assertStatus(Response::HTTP_CREATED);

        $this->assertDatabaseHas('odontologos', [
            'nombre' => 'Carlos',
            'correo' => 'carlos.odontologo@example.com'
        ]);
    }

    // Actualizar un odontólogo
    public function test_update(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        $odontologo = Odontologo::factory()->create();

        $response = $this->putJson(
            "/api/odontologos/{$odontologo->id_odontologo}",
            ['nombre' => 'Carlos Actualizado']
        );

        $response->assertStatus(Response::HTTP_OK);

        $this->assertDatabaseHas('odontologos', [
            'id_odontologo' => $odontologo->id_odontologo,
            'nombre' => 'Carlos Actualizado'
        ]);
    }

    // Eliminar un odontólogo
    public function test_destroy(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        $odontologo = Odontologo::factory()->create();

        $response = $this->deleteJson(
            "/api/odontologos/{$odontologo->id_odontologo}"
        );

        $response->assertStatus(Response::HTTP_NO_CONTENT);

        $this->assertDatabaseMissing('odontologos', [
            'id_odontologo' => $odontologo->id_odontologo
        ]);
    }

    // Verificar que un paciente no pueda consultar odontólogos
    public function test_paciente_no_puede_ver_odontologos(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Paciente')
        );

        $response = $this->getJson('/api/odontologos');

        $response->assertStatus(Response::HTTP_FORBIDDEN);
    }
}
