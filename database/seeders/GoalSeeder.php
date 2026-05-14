<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Goal;
use Illuminate\Database\Seeder;

class GoalSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Course::all() as $course) {
            $goals = [
                [
                    'title' => 'Comprender el propósito del curso',
                    'description' => 'Identificar los temas principales, la estructura y las metas generales del curso.',
                    'priority' => 1,
                ],
                [
                    'title' => 'Aplicar los contenidos en actividades prácticas',
                    'description' => 'Resolver ejercicios y actividades relacionadas con el contenido de cada lección.',
                    'priority' => 2,
                ],
                [
                    'title' => 'Participar en espacios colaborativos',
                    'description' => 'Utilizar foros y comentarios para compartir dudas, respuestas y opiniones.',
                    'priority' => 3,
                ],
            ];

            foreach ($goals as $goal) {
                Goal::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'title' => $goal['title'],
                    ],
                    [
                        'description' => $goal['description'],
                        'priority' => $goal['priority'],
                        'active' => true,
                    ]
                );
            }
        }
    }
}
