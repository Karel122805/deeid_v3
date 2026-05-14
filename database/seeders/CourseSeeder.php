<?php

namespace Database\Seeders;

use App\Models\Administrator;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Administrator::firstOrFail();
        $teachers = Teacher::with('user')->get();

        $courses = [
            [
                'teacher_email' => 'profesor@deei.test',
                'name' => 'Introducción a DEEI V3',
                'description' => 'Curso introductorio para conocer la plataforma educativa, sus módulos y la forma de trabajo.',
                'main_objective' => 'Comprender el funcionamiento general de DEEI V3 y aprender a navegar por cursos, lecciones y foros.',
                'priority' => 1,
                'status' => 'published',
                'duration' => '4 semanas',
            ],
            [
                'teacher_email' => 'profesor2@deei.test',
                'name' => 'Habilidades digitales básicas',
                'description' => 'Curso práctico para fortalecer el uso responsable de herramientas digitales y recursos educativos.',
                'main_objective' => 'Desarrollar habilidades digitales esenciales para el aprendizaje autónomo.',
                'priority' => 2,
                'status' => 'published',
                'duration' => '6 semanas',
            ],
            [
                'teacher_email' => 'profesor3@deei.test',
                'name' => 'Fundamentos de programación',
                'description' => 'Curso introductorio sobre lógica, algoritmos y conceptos básicos de programación.',
                'main_objective' => 'Comprender conceptos iniciales de programación mediante ejemplos sencillos.',
                'priority' => 3,
                'status' => 'published',
                'duration' => '8 semanas',
            ],
            [
                'teacher_email' => 'profesor2@deei.test',
                'name' => 'Aprendizaje colaborativo',
                'description' => 'Curso enfocado en participación, comunicación, foros y colaboración dentro de entornos digitales.',
                'main_objective' => 'Aplicar estrategias de colaboración y comunicación asertiva en actividades académicas.',
                'priority' => 4,
                'status' => 'draft',
                'duration' => '3 semanas',
            ],
            [
                'teacher_email' => 'profesor@deei.test',
                'name' => 'Curso archivado de prueba',
                'description' => 'Curso inactivo para validar filtros, estados y comportamiento visual del sistema.',
                'main_objective' => 'Servir como ejemplo de curso inactivo dentro del panel administrativo.',
                'priority' => 5,
                'status' => 'inactive',
                'duration' => '2 semanas',
            ],
        ];

        foreach ($courses as $courseData) {
            $teacher = $teachers->first(function ($teacher) use ($courseData) {
                return $teacher->user?->email === $courseData['teacher_email'];
            }) ?? $teachers->first();

            Course::updateOrCreate(
                ['slug' => Str::slug($courseData['name'])],
                [
                    'administrator_id' => $admin->id,
                    'teacher_id' => $teacher->id,
                    'name' => $courseData['name'],
                    'description' => $courseData['description'],
                    'main_objective' => $courseData['main_objective'],
                    'image' => null,
                    'priority' => $courseData['priority'],
                    'status' => $courseData['status'],
                    'duration' => $courseData['duration'],
                ]
            );
        }
    }
}
