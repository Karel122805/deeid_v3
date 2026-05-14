<?php

namespace Database\Seeders;

use App\Models\Administrator;
use App\Models\Role;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->first();
        $teacherRole = Role::where('slug', 'teacher')->first();
        $studentRole = Role::where('slug', 'student')->first();

        if (!$adminRole || !$teacherRole || !$studentRole) {
            return;
        }

        $adminUser = User::updateOrCreate(
            ['email' => 'admin@deei.test'],
            [
                'role_id' => $adminRole->id,
                'name' => 'Administrador',
                'last_name' => 'DEEI',
                'password' => Hash::make('password'),
                'slug' => Str::slug('Administrador DEEI'),
                'confirmed' => true,
            ]
        );

        Administrator::updateOrCreate(
            ['user_id' => $adminUser->id],
            [
                'phone' => null,
                'position' => 'Administrador general',
                'description' => 'Usuario administrador principal de DEEI V3.',
            ]
        );

        $teacherUser = User::updateOrCreate(
            ['email' => 'profesor@deei.test'],
            [
                'role_id' => $teacherRole->id,
                'name' => 'Profesor',
                'last_name' => 'DEEI',
                'password' => Hash::make('password'),
                'slug' => Str::slug('Profesor DEEI'),
                'confirmed' => true,
            ]
        );

        Teacher::updateOrCreate(
            ['user_id' => $teacherUser->id],
            [
                'phone' => null,
                'specialty' => 'Educación en línea',
                'biography' => 'Profesor de prueba para la plataforma DEEI V3.',
                'active' => true,
            ]
        );

        $studentUser = User::updateOrCreate(
            ['email' => 'estudiante@deei.test'],
            [
                'role_id' => $studentRole->id,
                'name' => 'Estudiante',
                'last_name' => 'DEEI',
                'password' => Hash::make('password'),
                'slug' => Str::slug('Estudiante DEEI'),
                'confirmed' => true,
            ]
        );

        Student::updateOrCreate(
            ['user_id' => $studentUser->id],
            [
                'phone' => null,
                'control_number' => 'DEEI-0001',
                'career' => 'Curso general',
                'semester' => '1',
                'active' => true,
            ]
        );
    }
}