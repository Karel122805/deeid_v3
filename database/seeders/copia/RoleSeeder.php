<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::updateOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Administrador']
        );

        Role::updateOrCreate(
            ['slug' => 'teacher'],
            ['name' => 'Profesor']
        );

        Role::updateOrCreate(
            ['slug' => 'student'],
            ['name' => 'Estudiante']
        );
    }
}