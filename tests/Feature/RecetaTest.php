<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Receta;
use App\Models\Cita;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecetaTest extends TestCase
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

        Receta::factory()->create();

        $respuesta = $this->actingAs($usuario)
            ->getJson('/api/recetas');

        $respuesta->assertStatus(200);
    }

    public function test_show()
    {
        $usuario = User::factory()->create()->assignRole('Administrador');

        $receta = Receta::factory()->create();

        $respuesta = $this->actingAs($usuario)
            ->getJson('/api/recetas/' . $receta->id_receta);

        $respuesta->assertStatus(200);
    }

    public function test_store()
    {
        $usuario = User::factory()->create()->assignRole('Administrador');

        $cita = Cita::factory()->create();

        $datos = [
            'id_cita' => $cita->id_cita,
            'medicamentos' => 'Paracetamol',
            'indicaciones' => 'Tomar según indicación médica'
        ];

        $respuesta = $this->actingAs($usuario)
            ->postJson('/api/recetas', $datos);

        $respuesta->assertStatus(201);

        $this->assertDatabaseHas('recetas', [
            'id_cita' => $cita->id_cita,
            'medicamentos' => 'Paracetamol'
        ]);
    }

    public function test_update()
    {
        $usuario = User::factory()->create()->assignRole('Administrador');

        $receta = Receta::factory()->create();

        $respuesta = $this->actingAs($usuario)
            ->putJson('/api/recetas/' . $receta->id_receta, [
                'medicamentos' => 'Ibuprofeno'
            ]);

        $respuesta->assertStatus(200);

        $this->assertDatabaseHas('recetas', [
            'id_receta' => $receta->id_receta,
            'medicamentos' => 'Ibuprofeno'
        ]);
    }

    public function test_destroy()
    {
        $usuario = User::factory()->create()->assignRole('Administrador');

        $receta = Receta::factory()->create();

        $respuesta = $this->actingAs($usuario)
            ->deleteJson('/api/recetas/' . $receta->id_receta);

        $respuesta->assertStatus(204);

        $this->assertDatabaseMissing('recetas', [
            'id_receta' => $receta->id_receta
        ]);
    }

    public function test_paciente_no_puede_ver_recetas()
    {
        $usuario = User::factory()->create()->assignRole('Paciente');

        $respuesta = $this->actingAs($usuario)
            ->getJson('/api/recetas');

        $respuesta->assertStatus(403);
    }
}
