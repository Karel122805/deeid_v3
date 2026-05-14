<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LessonSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Course::all() as $course) {
            $lessons = [
                [
                    'title' => 'Bienvenida y navegación',
                    'description' => 'Presentación del curso, explicación de módulos principales y recomendaciones para iniciar.',
                    'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                    'priority' => 1,
                    'active' => true,
                ],
                [
                    'title' => 'Conceptos fundamentales',
                    'description' => 'Lección enfocada en los conceptos más importantes que el estudiante debe comprender.',
                    'video_url' => null,
                    'priority' => 2,
                    'active' => true,
                ],
                [
                    'title' => 'Actividad práctica guiada',
                    'description' => 'Actividad con ejemplos y ejercicios para aplicar lo aprendido durante la unidad.',
                    'video_url' => null,
                    'priority' => 3,
                    'active' => true,
                ],
                [
                    'title' => 'Cierre y reflexión',
                    'description' => 'Espacio para repasar lo aprendido y reflexionar sobre los resultados obtenidos.',
                    'video_url' => null,
                    'priority' => 4,
                    'active' => $course->status === 'published',
                ],
            ];

            foreach ($lessons as $lesson) {
                Lesson::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'slug' => Str::slug($course->slug . '-' . $lesson['title']),
                    ],
                    [
                        'title' => $lesson['title'],
                        'description' => $lesson['description'],
                        'video_url' => $lesson['video_url'],
                        'priority' => $lesson['priority'],
                        'active' => $lesson['active'],
                    ]
                );
            }
        }
    }
}
