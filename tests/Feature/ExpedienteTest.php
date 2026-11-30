<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Expediente;
use App\Models\Paciente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpedienteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RolSeeder::class);
    }

    public function test_index()
    {
        $usuario = User::factory()->create()->assignRole('Administrador');

        Expediente::factory()->create();

        $respuesta = $this->actingAs($usuario)
            ->getJson('/api/expedientes');

        $respuesta->assertStatus(200);
    }

    public function test_show()
    {
        $usuario = User::factory()->create()->assignRole('Administrador');

        $expediente = Expediente::factory()->create();

        $respuesta = $this->actingAs($usuario)
            ->getJson('/api/expedientes/' . $expediente->id_expediente);

        $respuesta->assertStatus(200);
    }

    public function test_store()
    {
        $usuario = User::factory()->create()->assignRole('Administrador');

        $paciente = Paciente::factory()->create();

        $datos = [
            'id_paciente' => $paciente->id_paciente,
            'antecedentes_medicos' => 'Sin antecedentes importantes',
            'alergias' => 'Ninguna',
            'fecha_creacion' => '2026-11-30'
        ];

        $respuesta = $this->actingAs($usuario)
            ->postJson('/api/expedientes', $datos);

        $respuesta->assertStatus(201);

        $this->assertDatabaseHas('expedientes', [
            'id_paciente' => $paciente->id_paciente,
            'antecedentes_medicos' => 'Sin antecedentes importantes'
        ]);
    }

    public function test_update()
    {
        $usuario = User::factory()->create()->assignRole('Administrador');

        $expediente = Expediente::factory()->create();

        $respuesta = $this->actingAs($usuario)
            ->putJson('/api/expedientes/' . $expediente->id_expediente, [
                'antecedentes_medicos' => 'Antecedentes actualizados'
            ]);

        $respuesta->assertStatus(200);

        $this->assertDatabaseHas('expedientes', [
            'id_expediente' => $expediente->id_expediente,
            'antecedentes_medicos' => 'Antecedentes actualizados'
        ]);
    }

    public function test_destroy()
    {
        $usuario = User::factory()->create()->assignRole('Administrador');

        $expediente = Expediente::factory()->create();

        $respuesta = $this->actingAs($usuario)
            ->deleteJson('/api/expedientes/' . $expediente->id_expediente);

        $respuesta->assertStatus(204);

        $this->assertDatabaseMissing('expedientes', [
            'id_expediente' => $expediente->id_expediente
        ]);
    }

    public function test_paciente_no_puede_ver_expedientes()
    {
        $usuario = User::factory()->create()->assignRole('Paciente');

        $respuesta = $this->actingAs($usuario)
            ->getJson('/api/expedientes');

        $respuesta->assertStatus(403);
    }
}
