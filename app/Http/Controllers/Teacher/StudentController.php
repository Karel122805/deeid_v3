<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Mostrar estudiantes inscritos en los cursos asignados al profesor.
     */
    public function index()
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher) {
            abort(403, 'Tu usuario no tiene perfil de profesor asignado.');
        }

        $students = Student::with([
                'user',
                'courses' => function ($query) use ($teacher) {
                    $query->where('teacher_id', $teacher->id)
                        ->where('courses.status', 'published')
                        ->withPivot([
                            'status',
                            'enrolled_at',
                            'completed_at',
                        ]);
                },
            ])
            ->whereHas('courses', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->latest()
            ->paginate(10);

        return view('teacher.students.index', compact('teacher', 'students'));
    }

    /**
     * Mostrar detalle de un estudiante inscrito en cursos del profesor.
     */
    public function show(Student $student)
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher) {
            abort(403, 'Tu usuario no tiene perfil de profesor asignado.');
        }

        $isStudentFromTeacherCourse = $student->courses()
            ->where('teacher_id', $teacher->id)
            ->exists();

        if (! $isStudentFromTeacherCourse) {
            abort(403, 'No tienes permiso para ver este estudiante.');
        }

        $student->load([
            'user',
            'courses' => function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id)
                    ->where('courses.status', 'published')
                    ->withPivot([
                        'status',
                        'enrolled_at',
                        'completed_at',
                    ]);
            },
            'results' => function ($query) use ($teacher) {
                $query->whereHas('course', function ($courseQuery) use ($teacher) {
                    $courseQuery->where('teacher_id', $teacher->id);
                })->with([
                    'course',
                    'lesson',
                    'question',
                    'answer',
                ]);
            },
            'advances' => function ($query) use ($teacher) {
                $query->whereHas('course', function ($courseQuery) use ($teacher) {
                    $courseQuery->where('teacher_id', $teacher->id);
                })->with([
                    'course',
                    'lesson',
                ]);
            },
        ]);

        return view('teacher.students.show', compact('teacher', 'student'));
    }
}