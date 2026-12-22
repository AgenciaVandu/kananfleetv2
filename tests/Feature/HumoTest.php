<?php

namespace Tests\Feature;

use App\Livewire\Admin\Clients;
use App\Livewire\Admin\Curriencies;
use App\Livewire\Admin\DashboardComponent;
use App\Livewire\Admin\Users;
use App\Models\Currency;
use App\Models\Order;
use App\Models\Reference;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class HumoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Currency::query()->insert(['id' => 1, 'mxn' => 17.5, 'usd' => 1, 'created_at' => now(), 'updated_at' => now()]);
    }

    public function test_paginas_publicas_cargan(): void
    {
        foreach (['/', '/aliados', '/empresa', '/sap', '/landing', '/sectores', '/mantenimiento', '/llantas',
                  '/operadores', '/disponibilidad', '/carta-porte', '/combustible', '/estadisticas', '/contacto',
                  '/preguntas-frecuentes', '/kananfleet-mobile', '/politica-de-privacidad', '/hoja-de-inspeccion',
                  '/gracias-por-contactarnos', '/login', '/register', '/forgot-password', '/error-de-pago'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_carga(): void
    {
        $admin = User::role('superadmin')->first();
        $this->actingAs($admin);
        foreach (['/admin', '/admin/pages', '/admin/clients', '/admin/currencies', '/admin/users', '/user/profile'] as $url) {
            $this->get($url)->assertOk();
        }
        Livewire::test(DashboardComponent::class)->call('allTime')->assertOk();
        Livewire::test(Users::class)->assertOk();
        Livewire::test(Curriencies::class)->set('mxn', 18)->call('update')->assertDispatched('updated');
    }

    public function test_cliente_terminal_y_checkout(): void
    {
        $cliente = User::factory()->create();
        $otro = User::factory()->create();
        $orden = Order::create(['contract' => 'Contrato 1', 'user_id' => $cliente->id]);
        $ref = $orden->references()->create(['amount' => '100', 'description' => 'Licencia', 'currency' => 'mxn']);
        $ordenAjena = Order::create(['contract' => 'Contrato 2', 'user_id' => $otro->id]);
        $refAjena = $ordenAjena->references()->create(['amount' => '50', 'description' => 'Otra', 'currency' => 'mxn']);

        $this->actingAs($cliente);
        $this->get('/orders')->assertOk();
        $this->get('/bill/'.$orden->id)->assertOk();
        $this->get('/bill/'.$ordenAjena->id)->assertForbidden();

        $this->post('/checkout', ['splits' => [$ref->id], 'order' => json_encode($orden)])->assertOk()->assertSee('100');
        $this->from('/bill/'.$orden->id)->post('/checkout', ['splits' => [$refAjena->id], 'order' => json_encode($orden)])
            ->assertRedirect('/bill/'.$orden->id)->assertSessionHasErrors('splits');

        // Sin payment_intent de Stripe no se marca nada como pagado
        $this->get('/gracias-por-tu-pago?redirect_status=succeeded')->assertRedirect(route('terminal.reject'));
        $this->assertEquals(Reference::PENDIENTE, $ref->fresh()->status);
    }

    public function test_admin_crea_cliente_y_orden(): void
    {
        $admin = User::role('superadmin')->first();
        $this->actingAs($admin);
        $c = Livewire::test(Clients::class)
            ->set('name', 'Cliente')->set('email', 'c@ejemplo.com')->set('password', 'secreto123')
            ->set('company_name', 'Empresa')->set('bussiness_name', 'Razón')->set('RFC', 'XAXX010101000')
            ->call('store')->assertHasNoErrors();
        $user = User::where('email', 'c@ejemplo.com')->first();
        $this->assertNotNull($user);
        $c->call('showClient', $user->id)->set('contractDescription', 'Contrato X')->call('storeOrder')->assertHasNoErrors();
        $this->assertEquals(1, $user->orders()->count());
    }
}
