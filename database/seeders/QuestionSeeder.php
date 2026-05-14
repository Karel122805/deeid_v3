<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Lesson::all() as $lesson) {
            $questions = [
                [
                    'question' => '¿Cuál es el objetivo principal de esta lección?',
                    'priority' => 1,
                    'active' => true,
                ],
                [
                    'question' => '¿Qué acción ayuda más a reforzar lo aprendido?',
                    'priority' => 2,
                    'active' => true,
                ],
                [
                    'question' => '¿Por qué es importante revisar el avance dentro de la plataforma?',
                    'priority' => 3,
                    'active' => true,
                ],
            ];

            foreach ($questions as $question) {
                Question::updateOrCreate(
                    [
                        'lesson_id' => $lesson->id,
                        'question' => $question['question'],
                    ],
                    [
                        'priority' => $question['priority'],
                        'active' => $question['active'],
                    ]
                );
            }
        }
    }
}
