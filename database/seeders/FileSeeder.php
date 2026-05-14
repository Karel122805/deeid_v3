<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\File as CourseFile;
use App\Models\Lesson;
use Illuminate\Database\Seeder;

class FileSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Course::where('status', 'published')->get() as $course) {
            CourseFile::updateOrCreate(
                [
                    'course_id' => $course->id,
                    'lesson_id' => null,
                    'name' => 'Guía general - ' . $course->name,
                ],
                [
                    'original_name' => 'guia-general-' . $course->id . '.pdf',
                    'path' => 'seeders/courses/guia-general-' . $course->id . '.pdf',
                    'mime_type' => 'application/pdf',
                    'extension' => 'pdf',
                    'size' => 256000,
                    'downloads' => 0,
                    'active' => true,
                ]
            );
        }

        foreach (Lesson::where('active', true)->get() as $lesson) {
            CourseFile::updateOrCreate(
                [
                    'course_id' => $lesson->course_id,
                    'lesson_id' => $lesson->id,
                    'name' => 'Material de apoyo - ' . $lesson->title,
                ],
                [
                    'original_name' => 'material-leccion-' . $lesson->id . '.pdf',
                    'path' => 'seeders/lessons/material-leccion-' . $lesson->id . '.pdf',
                    'mime_type' => 'application/pdf',
                    'extension' => 'pdf',
                    'size' => 128000,
                    'downloads' => 0,
                    'active' => true,
                ]
            );
        }
    }
}
