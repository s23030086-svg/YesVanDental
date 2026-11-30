<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Cita;
use App\Models\Paciente;
use App\Models\Odontologo;
use App\Models\Tratamiento;
use Database\Seeders\RolSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Symfony\Component\HttpFoundation\Response;

class CitaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolSeeder::class);
    }

    // Consultar todas las citas
    public function test_index(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        Cita::factory(3)->create(['fecha' => '2026-11-30']);

        $response = $this->getJson('/api/citas');

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(3, 'data');
    }

    // Consultar una cita específica
    public function test_show(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        $cita = Cita::factory()->create([
            'fecha' => '2026-11-30'
        ]);

        $response = $this->getJson("/api/citas/{$cita->id_cita}");

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'data' => [
                    'id_cita',
                    'id_paciente',
                    'id_odontologo',
                    'id_tratamiento',
                    'fecha',
                    'hora',
                    'motivo',
                    'estado'
                ]
            ]);
    }

    // Registrar una cita
    public function test_store(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        $paciente = Paciente::factory()->create();
        $odontologo = Odontologo::factory()->create();
        $tratamiento = Tratamiento::factory()->create();

        $data = [
            'id_paciente' => $paciente->id_paciente,
            'id_odontologo' => $odontologo->id_odontologo,
            'id_tratamiento' => $tratamiento->id_tratamiento,
            'fecha' => '2026-12-10',
            'hora' => '10:30',
            'motivo' => 'Revision dental',
            'estado' => 'Pendiente'
        ];

        $response = $this->postJson('/api/citas', $data);

        $response->assertStatus(Response::HTTP_CREATED);

        $this->assertDatabaseHas('citas', [
            'id_paciente' => $paciente->id_paciente,
            'fecha' => '2026-12-10',
            'hora' => '10:30'
        ]);
    }

    // Actualizar una cita
    public function test_update(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        $cita = Cita::factory()->create([
            'fecha' => '2026-11-30'
        ]);

        $response = $this->putJson(
            "/api/citas/{$cita->id_cita}",
            ['fecha' => '2026-12-15']
        );

        $response->assertStatus(Response::HTTP_OK);

        $this->assertDatabaseHas('citas', [
            'id_cita' => $cita->id_cita,
            'fecha' => '2026-12-15'
        ]);
    }

    // Eliminar una cita
    public function test_destroy(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Administrador')
        );

        $cita = Cita::factory()->create([
            'fecha' => '2026-11-30'
        ]);

        $response = $this->deleteJson("/api/citas/{$cita->id_cita}");

        $response->assertStatus(Response::HTTP_NO_CONTENT);

        $this->assertDatabaseMissing('citas', [
            'id_cita' => $cita->id_cita
        ]);
    }

    // Verificar que un paciente no pueda consultar todas las citas
    public function test_paciente_no_puede_ver_citas(): void
    {
        Sanctum::actingAs(
            User::factory()->create()->assignRole('Paciente')
        );

        $response = $this->getJson('/api/citas');

        $response->assertStatus(Response::HTTP_FORBIDDEN);
    }
}
