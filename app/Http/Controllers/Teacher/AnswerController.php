<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AnswerController extends Controller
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
            abort(403, 'No tienes permiso para administrar respuestas en este curso.');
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
     * Verifica que la respuesta pertenezca a la pregunta.
     */
    private function authorizeAnswerBelongsToQuestion(Question $question, Answer $answer): void
    {
        if ((int) $answer->question_id !== (int) $question->id) {
            abort(404);
        }
    }

    /**
     * Mostrar respuestas de una pregunta.
     */
    public function index(Course $course, Lesson $lesson, Question $question): View
    {
        $this->authorizeTeacherCourse($course);
        $this->authorizeLessonBelongsToCourse($course, $lesson);
        $this->authorizeQuestionBelongsToLesson($lesson, $question);

        $answers = Answer::where('question_id', $question->id)
            ->latest()
            ->paginate(10);

        return view('teacher.answers.index', compact(
            'course',
            'lesson',
            'question',
            'answers'
        ));
    }

    /**
     * Formulario para crear una respuesta.
     */
    public function create(Course $course, Lesson $lesson, Question $question): View
    {
        $this->authorizeTeacherCourse($course);
        $this->authorizeLessonBelongsToCourse($course, $lesson);
        $this->authorizeQuestionBelongsToLesson($lesson, $question);

        return view('teacher.answers.create', compact(
            'course',
            'lesson',
            'question'
        ));
    }

    /**
     * Guardar una nueva respuesta.
     */
    public function store(Request $request, Course $course, Lesson $lesson, Question $question): RedirectResponse
    {
        $this->authorizeTeacherCourse($course);
        $this->authorizeLessonBelongsToCourse($course, $lesson);
        $this->authorizeQuestionBelongsToLesson($lesson, $question);

        $validated = $request->validate([
            'answer' => ['required', 'string', 'max:1000'],
            'is_correct' => ['nullable', 'boolean'],
            'active' => ['nullable', 'boolean'],
        ]);

        Answer::create([
            'question_id' => $question->id,
            'answer' => $validated['answer'],
            'is_correct' => $request->boolean('is_correct'),
            'active' => $request->boolean('active', true),
        ]);

        return redirect()
            ->route('teacher.courses.lessons.questions.answers.index', [$course, $lesson, $question])
            ->with('success', 'Respuesta creada correctamente.');
    }

    /**
     * Mostrar detalle de una respuesta.
     */
    public function show(Course $course, Lesson $lesson, Question $question, Answer $answer): View
    {
        $this->authorizeTeacherCourse($course);
        $this->authorizeLessonBelongsToCourse($course, $lesson);
        $this->authorizeQuestionBelongsToLesson($lesson, $question);
        $this->authorizeAnswerBelongsToQuestion($question, $answer);

        return view('teacher.answers.show', compact(
            'course',
            'lesson',
            'question',
            'answer'
        ));
    }

    /**
     * Formulario para editar una respuesta.
     */
    public function edit(Course $course, Lesson $lesson, Question $question, Answer $answer): View
    {
        $this->authorizeTeacherCourse($course);
        $this->authorizeLessonBelongsToCourse($course, $lesson);
        $this->authorizeQuestionBelongsToLesson($lesson, $question);
        $this->authorizeAnswerBelongsToQuestion($question, $answer);

        return view('teacher.answers.edit', compact(
            'course',
            'lesson',
            'question',
            'answer'
        ));
    }

    /**
     * Actualizar una respuesta.
     */
    public function update(Request $request, Course $course, Lesson $lesson, Question $question, Answer $answer): RedirectResponse
    {
        $this->authorizeTeacherCourse($course);
        $this->authorizeLessonBelongsToCourse($course, $lesson);
        $this->authorizeQuestionBelongsToLesson($lesson, $question);
        $this->authorizeAnswerBelongsToQuestion($question, $answer);

        $validated = $request->validate([
            'answer' => ['required', 'string', 'max:1000'],
            'is_correct' => ['nullable', 'boolean'],
            'active' => ['nullable', 'boolean'],
        ]);

        $answer->update([
            'answer' => $validated['answer'],
            'is_correct' => $request->boolean('is_correct'),
            'active' => $request->boolean('active'),
        ]);

        return redirect()
            ->route('teacher.courses.lessons.questions.answers.show', [$course, $lesson, $question, $answer])
            ->with('success', 'Respuesta actualizada correctamente.');
    }

    /**
     * Eliminar una respuesta.
     */
    public function destroy(Course $course, Lesson $lesson, Question $question, Answer $answer): RedirectResponse
    {
        $this->authorizeTeacherCourse($course);
        $this->authorizeLessonBelongsToCourse($course, $lesson);
        $this->authorizeQuestionBelongsToLesson($lesson, $question);
        $this->authorizeAnswerBelongsToQuestion($question, $answer);

        $answer->delete();

        return redirect()
            ->route('teacher.courses.lessons.questions.answers.index', [$course, $lesson, $question])
            ->with('success', 'Respuesta eliminada correctamente.');
    }
}