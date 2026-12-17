<?php

namespace Tests\Feature;

use App\Models\Usuario;
use App\Models\Zona;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_user_can_log_in(): void
    {
        $this->seed(DemoSeeder::class);

        $this->postJson('/api/login', [
            'email' => 'demo@takemeaway.com',
            'password' => 'demo1234',
        ])->assertOk()->assertJsonStructure(['token']);
    }

    public function test_demo_seeder_is_idempotent(): void
    {
        $this->seed(DemoSeeder::class);
        $this->seed(DemoSeeder::class);

        $this->assertSame(1, Usuario::where('email', 'demo@takemeaway.com')->count());
        $this->assertSame(1, Zona::where('nombre', 'Centro de Córdoba')->count());
    }

    public function test_unknown_email_returns_401(): void
    {
        $this->postJson('/api/login', [
            'email' => 'nadie@x.com',
            'password' => 'loquesea',
        ])->assertStatus(401)->assertExactJson(['message' => 'Credenciales inválidas']);
    }
}
