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

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->firstOrFail();
        $teacherRole = Role::where('slug', 'teacher')->firstOrFail();
        $studentRole = Role::where('slug', 'student')->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | Administradores
        |--------------------------------------------------------------------------
        */
        $admin = User::updateOrCreate(
            ['email' => 'admin@deei.test'],
            [
                'role_id' => $adminRole->id,
                'name' => 'Administrador',
                'last_name' => 'DEEI',
                'password' => Hash::make('password'),
                'slug' => Str::slug('Administrador DEEI'),
                'image' => null,
                'confirmed' => true,
                'confirmation_code' => null,
            ]
        );

        Administrator::updateOrCreate(
            ['user_id' => $admin->id],
            [
                'phone' => '7710000000',
                'position' => 'Administrador general',
                'description' => 'Usuario administrador principal para pruebas del sistema DEEI V3.',
            ]
        );

        $admin2 = User::updateOrCreate(
            ['email' => 'admin2@deei.test'],
            [
                'role_id' => $adminRole->id,
                'name' => 'Coordinador',
                'last_name' => 'Académico',
                'password' => Hash::make('password'),
                'slug' => Str::slug('Coordinador Académico'),
                'image' => null,
                'confirmed' => true,
                'confirmation_code' => null,
            ]
        );

        Administrator::updateOrCreate(
            ['user_id' => $admin2->id],
            [
                'phone' => '7710000001',
                'position' => 'Coordinación académica',
                'description' => 'Administrador secundario para revisar solicitudes, cursos y actividad académica.',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Profesores
        |--------------------------------------------------------------------------
        */
        $teachers = [
            [
                'email' => 'profesor@deei.test',
                'name' => 'Profesor',
                'last_name' => 'DEEI',
                'phone' => '7711111111',
                'specialty' => 'Educación digital',
                'biography' => 'Profesor de prueba encargado de cursos de introducción y aprendizaje autónomo.',
            ],
            [
                'email' => 'profesor2@deei.test',
                'name' => 'María',
                'last_name' => 'López',
                'phone' => '7711111112',
                'specialty' => 'Tecnologías educativas',
                'biography' => 'Profesora enfocada en estrategias de aprendizaje, evaluación y participación colaborativa.',
            ],
            [
                'email' => 'profesor3@deei.test',
                'name' => 'Carlos',
                'last_name' => 'Ramírez',
                'phone' => '7711111113',
                'specialty' => 'Desarrollo web',
                'biography' => 'Profesor de apoyo para contenidos de programación, lógica y habilidades digitales.',
            ],
        ];

        foreach ($teachers as $teacherData) {
            $teacherUser = User::updateOrCreate(
                ['email' => $teacherData['email']],
                [
                    'role_id' => $teacherRole->id,
                    'name' => $teacherData['name'],
                    'last_name' => $teacherData['last_name'],
                    'password' => Hash::make('password'),
                    'slug' => Str::slug($teacherData['name'] . ' ' . $teacherData['last_name']),
                    'image' => null,
                    'confirmed' => true,
                    'confirmation_code' => null,
                ]
            );

            Teacher::updateOrCreate(
                ['user_id' => $teacherUser->id],
                [
                    'phone' => $teacherData['phone'],
                    'specialty' => $teacherData['specialty'],
                    'biography' => $teacherData['biography'],
                    'active' => true,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Estudiantes
        |--------------------------------------------------------------------------
        */
        $students = [
            [
                'email' => 'estudiante@deei.test',
                'name' => 'Estudiante',
                'last_name' => 'DEEI',
                'phone' => '7712222221',
                'control_number' => 'DEEI-EST-001',
                'career' => 'Ingeniería en Sistemas',
                'semester' => '1',
            ],
            [
                'email' => 'estudiante2@deei.test',
                'name' => 'Ana',
                'last_name' => 'García',
                'phone' => '7712222222',
                'control_number' => 'DEEI-EST-002',
                'career' => 'Administración',
                'semester' => '2',
            ],
            [
                'email' => 'estudiante3@deei.test',
                'name' => 'Luis',
                'last_name' => 'Hernández',
                'phone' => '7712222223',
                'control_number' => 'DEEI-EST-003',
                'career' => 'Pedagogía',
                'semester' => '3',
            ],
            [
                'email' => 'estudiante4@deei.test',
                'name' => 'Sofía',
                'last_name' => 'Martínez',
                'phone' => '7712222224',
                'control_number' => 'DEEI-EST-004',
                'career' => 'Tecnologías de la Información',
                'semester' => '4',
            ],
            [
                'email' => 'estudiante5@deei.test',
                'name' => 'Miguel',
                'last_name' => 'Torres',
                'phone' => '7712222225',
                'control_number' => 'DEEI-EST-005',
                'career' => 'Ingeniería Industrial',
                'semester' => '5',
            ],
        ];

        foreach ($students as $studentData) {
            $studentUser = User::updateOrCreate(
                ['email' => $studentData['email']],
                [
                    'role_id' => $studentRole->id,
                    'name' => $studentData['name'],
                    'last_name' => $studentData['last_name'],
                    'password' => Hash::make('password'),
                    'slug' => Str::slug($studentData['name'] . ' ' . $studentData['last_name']),
                    'image' => null,
                    'confirmed' => true,
                    'confirmation_code' => null,
                ]
            );

            Student::updateOrCreate(
                ['user_id' => $studentUser->id],
                [
                    'phone' => $studentData['phone'],
                    'control_number' => $studentData['control_number'],
                    'career' => $studentData['career'],
                    'semester' => $studentData['semester'],
                    'active' => true,
                ]
            );
        }
    }
}
