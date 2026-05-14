<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Result;
use App\Models\Student;
use Illuminate\Database\Seeder;

class ResultSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::all();
        $publishedCourses = Course::where('status', 'published')->with('lessons.questions.answers')->get();

        foreach ($students as $studentIndex => $student) {
            foreach ($publishedCourses as $courseIndex => $course) {
                if ($studentIndex > 3 && $courseIndex > 1) {
                    continue;
                }

                foreach ($course->lessons->take(2) as $lesson) {
                    foreach ($lesson->questions->take(2) as $question) {
                        $answer = $this->pickAnswer($question, $studentIndex);

                        if (! $answer) {
                            continue;
                        }

                        Result::updateOrCreate(
                            [
                                'student_id' => $student->id,
                                'course_id' => $course->id,
                                'lesson_id' => $lesson->id,
                                'question_id' => $question->id,
                            ],
                            [
                                'answer_id' => $answer->id,
                                'is_correct' => (bool) $answer->is_correct,
                                'score' => $answer->is_correct ? 100 : 0,
                                'answered_at' => now()->subDays(5)->addHours($studentIndex + $courseIndex),
                            ]
                        );
                    }
                }
            }
        }
    }

    private function pickAnswer(Question $question, int $studentIndex): ?Answer
    {
        $correct = $question->answers->firstWhere('is_correct', true);
        $incorrect = $question->answers->firstWhere('is_correct', false);

        return $studentIndex % 3 === 0
            ? ($incorrect ?? $correct)
            : ($correct ?? $incorrect);
    }
}
