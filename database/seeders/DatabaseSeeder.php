<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Organization;
use App\Models\PickupPoint;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Categorías basadas en la encuesta (pregunta 5)
        foreach (['Productos frescos', 'Abarrotes', 'Panadería y comida preparada', 'Lácteos y carnes', 'Otros'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        // Usuarios de demostración (contraseña: password)
        User::create(['name' => 'Administrador', 'email' => 'admin@foodbridge.test', 'phone' => '987654321', 'role' => 'admin', 'password' => 'password']);
        User::create(['name' => 'Panadería El Trigal', 'email' => 'donante@foodbridge.test', 'phone' => '964111222', 'role' => 'donor', 'password' => 'password']);
        User::create(['name' => 'Carlos Voluntario', 'email' => 'voluntario@foodbridge.test', 'phone' => '954333444', 'role' => 'volunteer', 'password' => 'password']);

        $orgUser = User::create(['name' => 'Comedor Santa Rosa', 'email' => 'org@foodbridge.test', 'phone' => '944555666', 'role' => 'organization', 'password' => 'password']);
        $org = Organization::create([
            'user_id' => $orgUser->id, 'name' => 'Comedor Popular Santa Rosa',
            'ruc' => '20123456789', 'address' => 'Jr. Real 123, Huancayo', 'district' => 'Huancayo', 'verified' => true,
        ]);
        PickupPoint::create(['organization_id' => $org->id, 'name' => 'Local comunal Santa Rosa', 'address' => 'Av. Ferrocarril 456, Huancayo', 'reference' => 'Frente al parque']);
    }
}
