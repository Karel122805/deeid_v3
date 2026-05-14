<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Mostrar cursos publicados disponibles para el estudiante.
     */
    public function index()
    {
        $student = Auth::user()->student;

        if (! $student) {
            abort(403, 'Tu usuario no tiene perfil de estudiante asignado.');
        }

        $courses = Course::with([
                'teacher.user',
                'administrator.user',
                'goals',
                'objectives',
                'lessons',
                'files',
                'students',
            ])
            ->where('status', 'published')
            ->latest()
            ->paginate(10);

        return view('student.courses.index', compact('student', 'courses'));
    }

    /**
     * Mostrar únicamente los cursos en los que el estudiante está inscrito.
     */
    public function myCourses()
    {
        $student = Auth::user()->student;

        if (! $student) {
            abort(403, 'Tu usuario no tiene perfil de estudiante asignado.');
        }

        $courses = $student->courses()
            ->with([
                'teacher.user',
                'administrator.user',
                'goals',
                'objectives',
                'lessons',
                'files',
                'students',
            ])
            ->where('courses.status', 'published')
            ->latest('course_student.enrolled_at')
            ->paginate(10);

        return view('student.courses.my-courses', compact('student', 'courses'));
    }

    /**
     * Mostrar detalle de un curso para el estudiante.
     */
    public function show(Course $course)
    {
        $student = Auth::user()->student;

        if (! $student) {
            abort(403, 'Tu usuario no tiene perfil de estudiante asignado.');
        }

        if ($course->status !== 'published') {
            abort(403, 'Este curso no está disponible para estudiantes.');
        }

        $course->load([
            'teacher.user',
            'administrator.user',
            'goals',
            'objectives',
            'lessons.questions.answers',
            'files',
            'students',
        ]);

        $isEnrolled = $course->students()
            ->where('student_id', $student->id)
            ->exists();

        return view('student.courses.show', compact('student', 'course', 'isEnrolled'));
    }

    /**
     * Inscribir al estudiante autenticado en un curso publicado.
     */
    public function enroll(Course $course): RedirectResponse
    {
        $user = Auth::user();
        $student = $user->student;

        if (! $student) {
            abort(403, 'Tu usuario no tiene perfil de estudiante asignado.');
        }

        if ($course->status !== 'published') {
            abort(403, 'Este curso no está disponible para inscripción.');
        }

        $alreadyEnrolled = $student->courses()
            ->where('course_id', $course->id)
            ->exists();

        if ($alreadyEnrolled) {
            return redirect()
                ->route('student.courses.show', $course)
                ->with('success', 'Ya estás inscrito en este curso.');
        }

        $student->courses()->attach($course->id, [
            'status' => 'active',
            'enrolled_at' => now(),
            'completed_at' => null,
        ]);

        $course->load([
            'teacher.user',
            'administrator.user',
        ]);

        $this->notifyCourseEnrollment($course, $user);

        return redirect()
            ->route('student.courses.show', $course)
            ->with('success', 'Te inscribiste al curso correctamente.');
    }

    /**
     * Notificar cuando un estudiante se inscribe a un curso.
     */
    private function notifyCourseEnrollment(Course $course, User $studentUser): void
    {
        $studentName = $studentUser->fullName() ?: $studentUser->name;
        $courseName = $course->name ?? 'Curso sin nombre';

        /*
        |--------------------------------------------------------------------------
        | Notificar al profesor asignado al curso
        |--------------------------------------------------------------------------
        */
        $teacherUser = $course->teacher?->user;

        if ($teacherUser) {
            $this->createNotification(
                userId: $teacherUser->id,
                actorId: $studentUser->id,
                type: 'course_enrollment',
                title: 'Nuevo estudiante inscrito',
                message: $studentName . ' se inscribió a tu curso "' . $courseName . '".',
                url: route('teacher.courses.show', $course)
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Notificar a todos los administradores
        |--------------------------------------------------------------------------
        */
        $admins = User::whereHas('role', function ($query) {
                $query->where('slug', 'admin');
            })
            ->get();

        foreach ($admins as $admin) {
            $this->createNotification(
                userId: $admin->id,
                actorId: $studentUser->id,
                type: 'course_enrollment_admin',
                title: 'Nuevo estudiante inscrito',
                message: $studentName . ' se inscribió al curso "' . $courseName . '".',
                url: route('admin.courses.show', $course)
            );
        }
    }

    /**
     * Crear notificación evitando notificarse a uno mismo.
     */
    private function createNotification(
        ?int $userId,
        ?int $actorId,
        string $type,
        string $title,
        ?string $message = null,
        ?string $url = null
    ): void {
        if (! $userId) {
            return;
        }

        if ($actorId && (int) $userId === (int) $actorId) {
            return;
        }

        AppNotification::create([
            'user_id' => $userId,
            'actor_id' => $actorId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'url' => $url,
            'read_at' => null,
        ]);
    }
}