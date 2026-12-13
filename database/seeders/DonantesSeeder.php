<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DonantesSeeder extends Seeder
{
    public function run(): void
    {
        $donantes = [
            ['Bodega Los Andes', 'bodega@foodbridge.test', '912345601'],
            ['Carnicería y Lácteos La Granja', 'granja@foodbridge.test', '912345602'],
            ['Verdulería Mercado Modelo', 'verduleria@foodbridge.test', '912345603'],
            ['Variedades Huancayo', 'variedades@foodbridge.test', '912345604'],
        ];

        foreach ($donantes as [$name, $email, $phone]) {
            User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'phone' => $phone, 'role' => 'donor', 'password' => 'password']
            );
        }
    }
}