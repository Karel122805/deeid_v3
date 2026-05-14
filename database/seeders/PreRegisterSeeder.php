<?php

namespace Database\Seeders;

use App\Models\PreRegister;
use App\Models\User;
use Illuminate\Database\Seeder;

class PreRegisterSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@deei.test')->first();

        $preRegisters = [
            [
                'name' => 'Karla',
                'last_name' => 'Vargas',
                'address' => 'Pirul 313',
                'email' => 'karla.vargas@example.com',
                'phone' => '7713442906',
                'school' => 'Instituto Tecnológico',
                'career' => 'Ingeniería en Sistemas',
                'semester' => '2',
                'message' => 'Me interesa ingresar a la plataforma para aprender más.',
                'status' => 'pending',
                'reviewed_by' => null,
                'reviewed_at' => null,
            ],
            [
                'name' => 'William',
                'last_name' => 'Cruz',
                'address' => 'Avenida Reforma 120',
                'email' => 'william.cruz@example.com',
                'phone' => '7713442907',
                'school' => 'Universidad de Prueba',
                'career' => 'Administración',
                'semester' => '4',
                'message' => 'Solicito acceso para participar en los cursos publicados.',
                'status' => 'accepted',
                'reviewed_by' => $admin?->id,
                'reviewed_at' => now()->subDays(1),
            ],
            [
                'name' => 'Daniela',
                'last_name' => 'Hernández',
                'address' => 'Calle Centro 45',
                'email' => 'daniela.hernandez@example.com',
                'phone' => '7713442908',
                'school' => 'Escuela Comunitaria',
                'career' => 'Pedagogía',
                'semester' => '1',
                'message' => 'Quiero conocer los cursos disponibles.',
                'status' => 'rejected',
                'reviewed_by' => $admin?->id,
                'reviewed_at' => now()->subDays(2),
            ],
        ];

        foreach ($preRegisters as $preRegister) {
            PreRegister::updateOrCreate(
                ['email' => $preRegister['email']],
                $preRegister
            );
        }
    }
}
