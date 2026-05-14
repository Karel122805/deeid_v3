<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Support\Facades\Auth;

class LessonController extends Controller
{
    /**
     * Mostrar las lecciones activas de un curso en el que el estudiante está inscrito.
     */
    public function index(Course $course)
    {
        $student = Auth::user()->student;

        if (! $student) {
            abort(403, 'Tu usuario no tiene perfil de estudiante asignado.');
        }

        if ($course->status !== 'published') {
            abort(403, 'Este curso no está disponible para estudiantes.');
        }

        $isEnrolled = $student->courses()
            ->where('course_id', $course->id)
            ->exists();

        if (! $isEnrolled) {
            abort(403, 'Debes inscribirte al curso para acceder a sus lecciones.');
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
            ->where('active', true)
            ->orderBy('priority')
            ->orderBy('title')
            ->paginate(10);

        return view('student.lessons.index', compact('student', 'course', 'lessons'));
    }

    /**
     * Mostrar detalle de una lección activa de un curso inscrito.
     */
    public function show(Course $course, Lesson $lesson)
    {
        $student = Auth::user()->student;

        if (! $student) {
            abort(403, 'Tu usuario no tiene perfil de estudiante asignado.');
        }

        if ($course->status !== 'published') {
            abort(403, 'Este curso no está disponible para estudiantes.');
        }

        $isEnrolled = $student->courses()
            ->where('course_id', $course->id)
            ->exists();

        if (! $isEnrolled) {
            abort(403, 'Debes inscribirte al curso para acceder a esta lección.');
        }

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        if (! $lesson->active) {
            abort(403, 'Esta lección no está disponible.');
        }

        $lesson->load([
            'course.teacher.user',
            'questions.answers',
        ]);

        return view('student.lessons.show', compact('student', 'course', 'lesson'));
    }
}