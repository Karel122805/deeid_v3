<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Mostrar cursos asignados al profesor autenticado.
     */
    public function index()
    {
        $user = Auth::user();

        $teacher = $user->teacher;

        if (! $teacher) {
            abort(403, 'Tu usuario no tiene perfil de profesor asignado.');
        }

        $courses = Course::with([
                'administrator.user',
                'goals',
                'objectives',
                'lessons',
            ])
            ->where('teacher_id', $teacher->id)
            ->latest()
            ->paginate(10);

        return view('teacher.courses.index', compact('courses'));
    }

    /**
     * Mostrar detalle de un curso asignado al profesor.
     */
    public function show(Course $course)
    {
        $user = Auth::user();

        $teacher = $user->teacher;

        if (! $teacher) {
            abort(403, 'Tu usuario no tiene perfil de profesor asignado.');
        }

        if ($course->teacher_id !== $teacher->id) {
            abort(403, 'No tienes permiso para ver este curso.');
        }

        $course->load([
            'administrator.user',
            'teacher.user',
            'goals',
            'objectives',
            'lessons.questions.answers',
            'files',
        ]);

        return view('teacher.courses.show', compact('course'));
    }
}