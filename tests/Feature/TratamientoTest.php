<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Tratamiento;
use Database\Seeders\RolSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Symfony\Component\HttpFoundation\Response;

class TratamientoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolSeeder::class);
    }

    // Consultar todos los tratamientos
    public function test_index(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        Tratamiento::factory(3)->create();

        $response = $this->getJson('/api/tratamientos');

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(3, 'data');
    }

    // Consultar un tratamiento específico
    public function test_show(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        $tratamiento = Tratamiento::factory()->create();

        $response = $this->getJson(
            "/api/tratamientos/{$tratamiento->id_tratamiento}"
        );

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'data' => [
                    'id_tratamiento',
                    'nombre_tratamiento',
                    'descripcion',
                    'costo'
                ]
            ]);
    }

    // Registrar un tratamiento
    public function test_store(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        $data = [
            'nombre_tratamiento' => 'Limpieza dental',
            'descripcion' => 'Limpieza dental preventiva',
            'costo' => 500.00
        ];

        $response = $this->postJson('/api/tratamientos', $data);

        $response->assertStatus(Response::HTTP_CREATED);

        $this->assertDatabaseHas('tratamientos', [
            'nombre_tratamiento' => 'Limpieza dental',
            'costo' => 500.00
        ]);
    }

    // Actualizar un tratamiento
    public function test_update(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        $tratamiento = Tratamiento::factory()->create();

        $response = $this->putJson(
            "/api/tratamientos/{$tratamiento->id_tratamiento}",
            ['nombre_tratamiento' => 'Limpieza actualizada']
        );

        $response->assertStatus(Response::HTTP_OK);

        $this->assertDatabaseHas('tratamientos', [
            'id_tratamiento' => $tratamiento->id_tratamiento,
            'nombre_tratamiento' => 'Limpieza actualizada'
        ]);
    }

    // Eliminar un tratamiento
    public function test_destroy(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        $tratamiento = Tratamiento::factory()->create();

        $response = $this->deleteJson(
            "/api/tratamientos/{$tratamiento->id_tratamiento}"
        );

        $response->assertStatus(Response::HTTP_NO_CONTENT);

        $this->assertDatabaseMissing('tratamientos', [
            'id_tratamiento' => $tratamiento->id_tratamiento
        ]);
    }

    // Verificar que un paciente no pueda consultar tratamientos
    public function test_paciente_no_puede_ver_tratamientos(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Paciente')
        );

        $response = $this->getJson('/api/tratamientos');

        $response->assertStatus(Response::HTTP_FORBIDDEN);
    }
}
