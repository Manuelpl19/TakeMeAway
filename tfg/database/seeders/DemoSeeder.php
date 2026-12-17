<?php

namespace Database\Seeders;

use App\Models\Usuario;
use App\Models\Zona;
use Illuminate\Database\Seeder;

/**
 * Usuario de demostración para quien visite la app desde el portfolio.
 * Idempotente: se ejecuta en cada arranque del contenedor.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $zona = Zona::firstOrCreate(['nombre' => 'Centro de Córdoba']);

        Usuario::updateOrCreate(
            ['email' => 'demo@takemeaway.com'],
            [
                'name'            => 'Usuario Demo',
                'password'        => bcrypt('demo1234'),
                'role'            => 'usuario',
                'zona_id'         => $zona->id,
                'cantidad_viajes' => 0,
            ]
        );
    }
}
