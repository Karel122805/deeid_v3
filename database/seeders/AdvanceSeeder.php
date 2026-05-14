<?php

namespace Database\Seeders;

use App\Models\Advance;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Seeder;

class AdvanceSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::all();
        $publishedCourses = Course::where('status', 'published')->with('lessons')->get();

        foreach ($students as $studentIndex => $student) {
            foreach ($publishedCourses as $courseIndex => $course) {
                foreach ($course->lessons as $lessonIndex => $lesson) {
                    if ($studentIndex > 3 && $courseIndex > 1) {
                        continue;
                    }

                    $progress = match (true) {
                        $studentIndex === 0 && $courseIndex === 0 => 100,
                        $lessonIndex === 0 => 80,
                        $lessonIndex === 1 => 50,
                        default => 20,
                    };

                    Advance::updateOrCreate(
                        [
                            'student_id' => $student->id,
                            'course_id' => $course->id,
                            'lesson_id' => $lesson->id,
                        ],
                        [
                            'progress_percentage' => $progress,
                            'completed' => $progress >= 100,
                            'started_at' => now()->subDays(10)->addDays($lessonIndex),
                            'completed_at' => $progress >= 100 ? now()->subDays(2) : null,
                        ]
                    );
                }
            }
        }
    }
}
