<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Support\Facades\Auth;

class LessonController extends Controller
{
    /**
     * Mostrar las lecciones de un curso asignado al profesor.
     */
    public function index(Course $course)
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher) {
            abort(403, 'Tu usuario no tiene perfil de profesor asignado.');
        }

        if ($course->teacher_id !== $teacher->id) {
            abort(403, 'No tienes permiso para ver las lecciones de este curso.');
        }

        $course->load([
            'teacher.user',
            'administrator.user',
        ]);

        $lessons = Lesson::with([
                'course',
                'questions.answers',
            ])
            ->where('course_id', $course->id)
            ->orderBy('priority')
            ->orderBy('title')
            ->paginate(10);

        return view('teacher.lessons.index', compact('course', 'lessons'));
    }

    /**
     * Mostrar detalle de una lección de un curso asignado al profesor.
     */
    public function show(Course $course, Lesson $lesson)
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher) {
            abort(403, 'Tu usuario no tiene perfil de profesor asignado.');
        }

        if ($course->teacher_id !== $teacher->id) {
            abort(403, 'No tienes permiso para ver este curso.');
        }

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $lesson->load([
            'course',
            'questions.answers',
        ]);

        return view('teacher.lessons.show', compact('course', 'lesson'));
    }
}