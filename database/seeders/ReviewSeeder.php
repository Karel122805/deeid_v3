<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Review;
use App\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $enrollments = DB::table('course_student')->get();

        foreach ($enrollments as $index => $enrollment) {
            $student = Student::find($enrollment->student_id);
            $course = Course::find($enrollment->course_id);

            if (! $student || ! $course) {
                continue;
            }

            Review::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'course_id' => $course->id,
                ],
                [
                    'rating' => [5, 4, 5, 3, 4][$index % 5],
                    'comment' => 'Curso útil para reforzar conocimientos y practicar dentro de la plataforma.',
                    'active' => true,
                ]
            );
        }
    }
}
