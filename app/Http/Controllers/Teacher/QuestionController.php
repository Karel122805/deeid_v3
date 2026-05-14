<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class QuestionController extends Controller
{
    /**
     * Verifica que el profesor autenticado tenga acceso al curso.
     */
    private function authorizeTeacherCourse(Course $course): void
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher) {
            abort(403, 'Tu usuario no tiene perfil de profesor asignado.');
        }

        if ((int) $course->teacher_id !== (int) $teacher->id) {
            abort(403, 'No tienes permiso para administrar preguntas en este curso.');
        }
    }

    /**
     * Verifica que la lección pertenezca al curso.
     */
    private function authorizeLessonBelongsToCourse(Course $course, Lesson $lesson): void
    {
        if ((int) $lesson->course_id !== (int) $course->id) {
            abort(404);
        }
    }

    /**
     * Verifica que la pregunta pertenezca a la lección.
     */
    private function authorizeQuestionBelongsToLesson(Lesson $lesson, Question $question): void
    {
        if ((int) $question->lesson_id !== (int) $lesson->id) {
            abort(404);
        }
    }

    /**
     * Mostrar preguntas de una lección de un curso asignado al profesor.
     */
    public function index(Course $course, Lesson $lesson): View
    {
        $this->authorizeTeacherCourse($course);
        $this->authorizeLessonBelongsToCourse($course, $lesson);

        $course->load([
            'teacher.user',
            'administrator.user',
        ]);

        $lesson->load([
            'course',
        ]);

        $questions = Question::with([
                'lesson.course',
                'answers',
            ])
            ->where('lesson_id', $lesson->id)
            ->latest()
            ->paginate(10);

        return view('teacher.questions.index', compact(
            'course',
            'lesson',
            'questions'
        ));
    }

    /**
     * Formulario para crear una pregunta.
     */
    public function create(Course $course, Lesson $lesson): View
    {
        $this->authorizeTeacherCourse($course);
        $this->authorizeLessonBelongsToCourse($course, $lesson);

        return view('teacher.questions.create', compact(
            'course',
            'lesson'
        ));
    }

    /**
     * Guardar una nueva pregunta.
     */
    public function store(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->authorizeTeacherCourse($course);
        $this->authorizeLessonBelongsToCourse($course, $lesson);

        $validated = $request->validate([
            'question' => ['required', 'string', 'max:1000'],
            'score' => ['nullable', 'integer', 'min:0'],
            'active' => ['nullable', 'boolean'],
        ]);

        Question::create([
            'lesson_id' => $lesson->id,
            'question' => $validated['question'],
            'score' => $validated['score'] ?? 0,
            'active' => $request->boolean('active', true),
        ]);

        return redirect()
            ->route('teacher.courses.lessons.questions.index', [$course, $lesson])
            ->with('success', 'Pregunta creada correctamente.');
    }

    /**
     * Mostrar detalle de una pregunta de una lección asignada al profesor.
     */
    public function show(Course $course, Lesson $lesson, Question $question): View
    {
        $this->authorizeTeacherCourse($course);
        $this->authorizeLessonBelongsToCourse($course, $lesson);
        $this->authorizeQuestionBelongsToLesson($lesson, $question);

        $question->load([
            'lesson.course',
            'answers',
        ]);

        return view('teacher.questions.show', compact(
            'course',
            'lesson',
            'question'
        ));
    }

    /**
     * Formulario para editar una pregunta.
     */
    public function edit(Course $course, Lesson $lesson, Question $question): View
    {
        $this->authorizeTeacherCourse($course);
        $this->authorizeLessonBelongsToCourse($course, $lesson);
        $this->authorizeQuestionBelongsToLesson($lesson, $question);

        return view('teacher.questions.edit', compact(
            'course',
            'lesson',
            'question'
        ));
    }

    /**
     * Actualizar una pregunta.
     */
    public function update(Request $request, Course $course, Lesson $lesson, Question $question): RedirectResponse
    {
        $this->authorizeTeacherCourse($course);
        $this->authorizeLessonBelongsToCourse($course, $lesson);
        $this->authorizeQuestionBelongsToLesson($lesson, $question);

        $validated = $request->validate([
            'question' => ['required', 'string', 'max:1000'],
            'score' => ['nullable', 'integer', 'min:0'],
            'active' => ['nullable', 'boolean'],
        ]);

        $question->update([
            'question' => $validated['question'],
            'score' => $validated['score'] ?? 0,
            'active' => $request->boolean('active'),
        ]);

        return redirect()
            ->route('teacher.courses.lessons.questions.show', [$course, $lesson, $question])
            ->with('success', 'Pregunta actualizada correctamente.');
    }

    /**
     * Eliminar una pregunta.
     */
    public function destroy(Course $course, Lesson $lesson, Question $question): RedirectResponse
    {
        $this->authorizeTeacherCourse($course);
        $this->authorizeLessonBelongsToCourse($course, $lesson);
        $this->authorizeQuestionBelongsToLesson($lesson, $question);

        $question->delete();

        return redirect()
            ->route('teacher.courses.lessons.questions.index', [$course, $lesson])
            ->with('success', 'Pregunta eliminada correctamente.');
    }
}