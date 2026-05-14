<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Database\Seeder;

class AnswerSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Question::all() as $question) {
            $answers = [
                [
                    'answer' => 'Comprender el contenido y aplicarlo en actividades.',
                    'is_correct' => true,
                    'priority' => 1,
                ],
                [
                    'answer' => 'Omitir la lectura y avanzar sin revisar los materiales.',
                    'is_correct' => false,
                    'priority' => 2,
                ],
                [
                    'answer' => 'Eliminar el progreso para empezar nuevamente.',
                    'is_correct' => false,
                    'priority' => 3,
                ],
                [
                    'answer' => 'Ignorar las preguntas y los foros del curso.',
                    'is_correct' => false,
                    'priority' => 4,
                ],
            ];

            foreach ($answers as $answer) {
                Answer::updateOrCreate(
                    [
                        'question_id' => $question->id,
                        'answer' => $answer['answer'],
                    ],
                    [
                        'is_correct' => $answer['is_correct'],
                        'priority' => $answer['priority'],
                        'active' => true,
                    ]
                );
            }
        }
    }
}
