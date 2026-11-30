<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Pago;
use App\Models\Cita;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagoTest extends TestCase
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

        Pago::factory()->create();

        $respuesta = $this->actingAs($usuario)
            ->getJson('/api/pagos');

        $respuesta->assertStatus(200);
    }

    public function test_show()
    {
        $usuario = User::factory()->create()->assignRole('Administrador');

        $pago = Pago::factory()->create();

        $respuesta = $this->actingAs($usuario)
            ->getJson('/api/pagos/' . $pago->id_pago);

        $respuesta->assertStatus(200);
    }

    public function test_store()
    {
        $usuario = User::factory()->create()->assignRole('Administrador');

        $cita = Cita::factory()->create();

        $datos = [
            'id_cita' => $cita->id_cita,
            'monto' => 500.00,
            'fecha_pago' => '2026-11-30',
            'metodo_pago' => 'Efectivo'
        ];

        $respuesta = $this->actingAs($usuario)
            ->postJson('/api/pagos', $datos);

        $respuesta->assertStatus(201);

        $this->assertDatabaseHas('pagos', [
            'id_cita' => $cita->id_cita,
            'monto' => 500.00
        ]);
    }

    public function test_update()
    {
        $usuario = User::factory()->create()->assignRole('Administrador');

        $pago = Pago::factory()->create();

        $respuesta = $this->actingAs($usuario)
            ->putJson('/api/pagos/' . $pago->id_pago, [
                'monto' => 800.00
            ]);

        $respuesta->assertStatus(200);

        $this->assertDatabaseHas('pagos', [
            'id_pago' => $pago->id_pago,
            'monto' => 800.00
        ]);
    }

    public function test_destroy()
    {
        $usuario = User::factory()->create()->assignRole('Administrador');

        $pago = Pago::factory()->create();

        $respuesta = $this->actingAs($usuario)
            ->deleteJson('/api/pagos/' . $pago->id_pago);

        $respuesta->assertStatus(204);

        $this->assertDatabaseMissing('pagos', [
            'id_pago' => $pago->id_pago
        ]);
    }

    public function test_paciente_no_puede_ver_pagos()
    {
        $usuario = User::factory()->create()->assignRole('Paciente');

        $respuesta = $this->actingAs($usuario)
            ->getJson('/api/pagos');

        $respuesta->assertStatus(403);
    }
}
