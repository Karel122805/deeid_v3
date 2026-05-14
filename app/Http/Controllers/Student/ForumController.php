<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Forum;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ForumController extends Controller
{
    /**
     * Mostrar todos los foros disponibles para el estudiante
     * según los cursos en los que está inscrito.
     */
    public function index(): View
    {
        $student = Auth::user()->student;

        $forums = Forum::with([
                'course',
                'lesson',
                'user.role',
                'comments',
            ])
            ->where('active', true)
            ->whereHas('course.students', function ($query) use ($student) {
                $query->where('students.id', $student->id);
            })
            ->latest()
            ->paginate(10);

        return view('student.forums.index', compact('forums'));
    }

    /**
     * Mostrar los foros de un curso donde el estudiante está inscrito.
     */
    public function courseForums(Course $course): View
    {
        $student = Auth::user()->student;

        abort_unless(
            $course->students()
                ->where('students.id', $student->id)
                ->exists(),
            403
        );

        $forums = Forum::with([
                'course',
                'lesson',
                'user.role',
                'comments',
            ])
            ->where('course_id', $course->id)
            ->where('active', true)
            ->latest()
            ->paginate(10);

        return view('student.forums.index', compact('forums', 'course'));
    }

    /**
     * Mostrar detalle de un foro.
     */
    public function show(Forum $forum): View
    {
        $student = Auth::user()->student;

        abort_unless($forum->active, 403);

        abort_unless(
            $forum->course
                && $forum->course->students()
                    ->where('students.id', $student->id)
                    ->exists(),
            403
        );

        $forum->load([
            'course',
            'lesson',
            'user.role',
            'comments.user.role',
            'comments.reactions',
            'comments.replies.user.role',
            'comments.replies.reactions',
        ]);

        return view('student.forums.show', compact('forum'));
    }
}