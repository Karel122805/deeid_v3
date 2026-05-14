<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Course;
use App\Models\Forum;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ForumController extends Controller
{
    /**
     * Mostrar foros de los cursos asignados al profesor.
     */
    public function index(): View
    {
        $teacher = Auth::user()->teacher;

        $forums = Forum::with([
                'course',
                'lesson',
                'user.role',
                'comments',
            ])
            ->whereHas('course', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->latest()
            ->paginate(10);

        return view('teacher.forums.index', compact('forums'));
    }

    /**
     * Formulario para crear un foro dentro de un curso.
     */
    public function create(Course $course): View
    {
        $teacher = Auth::user()->teacher;

        abort_unless($course->teacher_id === $teacher->id, 403);

        $lessons = $course->lessons()
            ->orderBy('priority')
            ->orderBy('title')
            ->get();

        return view('teacher.forums.create', compact('course', 'lessons'));
    }

    /**
     * Guardar un nuevo foro.
     */
    public function store(Request $request, Course $course): RedirectResponse
    {
        $user = Auth::user();
        $teacher = $user->teacher;

        abort_unless($course->teacher_id === $teacher->id, 403);

        $validated = $request->validate([
            'lesson_id' => ['nullable', 'exists:lessons,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ], [
            'title.required' => 'El título del foro es obligatorio.',
            'title.max' => 'El título no puede superar los 255 caracteres.',
            'content.required' => 'El contenido del foro es obligatorio.',
            'lesson_id.exists' => 'La lección seleccionada no existe.',
        ]);

        if (! empty($validated['lesson_id'])) {
            $lesson = Lesson::where('id', $validated['lesson_id'])
                ->where('course_id', $course->id)
                ->firstOrFail();

            $validated['lesson_id'] = $lesson->id;
        }

        $forum = Forum::create([
            'course_id' => $course->id,
            'lesson_id' => $validated['lesson_id'] ?? null,
            'user_id' => $user->id,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'slug' => $this->generateUniqueForumSlug($validated['title']),
            'priority' => 1,
            'active' => true,
        ]);

        $forum->load([
            'course.students.user',
            'course.teacher.user',
            'lesson',
            'user',
        ]);

        $this->notifyForumCreated($forum, $user);

        return redirect()
            ->route('teacher.forums.index')
            ->with('success', 'Foro creado correctamente.');
    }

    /**
     * Mostrar detalle de un foro.
     */
    public function show(Forum $forum): View
    {
        $teacher = Auth::user()->teacher;

        abort_unless($forum->course?->teacher_id === $teacher->id, 403);

        $forum->load([
            'course',
            'lesson',
            'user.role',
            'comments.user.role',
            'comments.reactions',
            'comments.replies.user.role',
            'comments.replies.reactions',
        ]);

        return view('teacher.forums.show', compact('forum'));
    }

    /**
     * Eliminar un foro creado dentro de un curso del profesor.
     */
    public function destroy(Forum $forum): RedirectResponse
    {
        $teacher = Auth::user()->teacher;

        abort_unless($forum->course?->teacher_id === $teacher->id, 403);

        $forum->delete();

        return redirect()
            ->route('teacher.forums.index')
            ->with('success', 'Foro eliminado correctamente.');
    }

    /**
     * Notificar cuando el profesor crea un foro.
     */
    private function notifyForumCreated(Forum $forum, User $teacherUser): void
    {
        $course = $forum->course;
        $courseName = $course?->name ?? 'Curso sin nombre';
        $forumTitle = $forum->title ?? 'Foro sin título';
        $teacherName = $teacherUser->fullName() ?: $teacherUser->name;

        /*
        |--------------------------------------------------------------------------
        | Notificar a estudiantes inscritos en el curso
        |--------------------------------------------------------------------------
        */
        if ($course) {
            $course->loadMissing('students.user');

            foreach ($course->students as $student) {
                $studentUser = $student->user;

                if (! $studentUser) {
                    continue;
                }

                $this->createNotification(
                    userId: $studentUser->id,
                    actorId: $teacherUser->id,
                    type: 'forum_created',
                    title: 'Nuevo foro en tu curso',
                    message: 'Tu profesor creó el foro "' . $forumTitle . '" en el curso "' . $courseName . '".',
                    url: route('student.forums.show', $forum)
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Notificar a administradores
        |--------------------------------------------------------------------------
        */
        $admins = User::whereHas('role', function ($query) {
                $query->where('slug', 'admin');
            })
            ->get();

        foreach ($admins as $admin) {
            $this->createNotification(
                userId: $admin->id,
                actorId: $teacherUser->id,
                type: 'forum_created_admin',
                title: 'Nuevo foro creado',
                message: $teacherName . ' creó el foro "' . $forumTitle . '" en el curso "' . $courseName . '".',
                url: route('admin.forums.show', $forum)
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

    /**
     * Generar slug único para el foro.
     */
    private function generateUniqueForumSlug(string $title): string
    {
        $baseSlug = Str::slug($title);

        if (empty($baseSlug)) {
            $baseSlug = 'foro';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (Forum::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}