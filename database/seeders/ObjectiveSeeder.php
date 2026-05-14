<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Objective;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ObjectiveSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Course::all() as $course) {
            $objectives = [
                [
                    'title' => 'Reconocer conceptos clave',
                    'description' => 'Distinguir conceptos fundamentales del curso mediante explicaciones y ejemplos.',
                    'priority' => 1,
                ],
                [
                    'title' => 'Resolver preguntas de evaluación',
                    'description' => 'Contestar preguntas relacionadas con cada lección para registrar resultados.',
                    'priority' => 2,
                ],
                [
                    'title' => 'Medir el avance individual',
                    'description' => 'Consultar el progreso personal a través de avances y resultados generados por el sistema.',
                    'priority' => 3,
                ],
            ];

            foreach ($objectives as $objective) {
                Objective::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'slug' => Str::slug($course->slug . '-' . $objective['title']),
                    ],
                    [
                        'title' => $objective['title'],
                        'description' => $objective['description'],
                        'priority' => $objective['priority'],
                        'active' => true,
                    ]
                );
            }
        }
    }
}
