<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::all();
        $publishedCourses = Course::where('status', 'published')->get();

        foreach ($students as $studentIndex => $student) {
            foreach ($publishedCourses as $courseIndex => $course) {
                if ($studentIndex < 3 || $courseIndex < 2) {
                    DB::table('course_student')->updateOrInsert(
                        [
                            'course_id' => $course->id,
                            'student_id' => $student->id,
                        ],
                        [
                            'status' => ($studentIndex === 0 && $courseIndex === 0) ? 'completed' : 'active',
                            'enrolled_at' => now()->subDays(12 - $studentIndex),
                            'completed_at' => ($studentIndex === 0 && $courseIndex === 0) ? now()->subDays(2) : null,
                            'created_at' => now()->subDays(12 - $studentIndex),
                            'updated_at' => now(),
                        ]
                    );
                }
            }
        }
    }
}
