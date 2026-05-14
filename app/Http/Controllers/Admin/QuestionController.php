<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    /**
     * Mostrar todas las preguntas de una lección.
     */
    public function index(Lesson $lesson)
    {
        $questions = $lesson->questions()
            ->orderBy('priority')
            ->orderBy('id')
            ->paginate(10);

        return view('admin.questions.index', compact('lesson', 'questions'));
    }

    /**
     * Mostrar formulario para crear una pregunta.
     */
    public function create(Lesson $lesson)
    {
        return view('admin.questions.create', compact('lesson'));
    }

    /**
     * Guardar una nueva pregunta.
     */
    public function store(Request $request, Lesson $lesson)
    {
        $validated = $request->validate([
            'question' => ['required', 'string'],
            'priority' => ['required', 'integer', 'min:1'],
            'active' => ['nullable', 'boolean'],
        ]);

        $validated['lesson_id'] = $lesson->id;
        $validated['active'] = $request->has('active');

        Question::create($validated);

        return redirect()
            ->route('admin.lessons.questions.index', $lesson)
            ->with('success', 'Pregunta creada correctamente.');
    }

    /**
     * Mostrar detalle de una pregunta.
     */
    public function show(Lesson $lesson, Question $question)
    {
        $this->validateQuestionBelongsToLesson($lesson, $question);

        return view('admin.questions.show', compact('lesson', 'question'));
    }

    /**
     * Mostrar formulario para editar una pregunta.
     */
    public function edit(Lesson $lesson, Question $question)
    {
        $this->validateQuestionBelongsToLesson($lesson, $question);

        return view('admin.questions.edit', compact('lesson', 'question'));
    }

    /**
     * Actualizar una pregunta.
     */
    public function update(Request $request, Lesson $lesson, Question $question)
    {
        $this->validateQuestionBelongsToLesson($lesson, $question);

        $validated = $request->validate([
            'question' => ['required', 'string'],
            'priority' => ['required', 'integer', 'min:1'],
            'active' => ['nullable', 'boolean'],
        ]);

        $validated['active'] = $request->has('active');

        $question->update($validated);

        return redirect()
            ->route('admin.lessons.questions.index', $lesson)
            ->with('success', 'Pregunta actualizada correctamente.');
    }

    /**
     * Eliminar una pregunta.
     */
    public function destroy(Lesson $lesson, Question $question)
    {
        $this->validateQuestionBelongsToLesson($lesson, $question);

        $question->delete();

        return redirect()
            ->route('admin.lessons.questions.index', $lesson)
            ->with('success', 'Pregunta eliminada correctamente.');
    }

    /**
     * Validar que la pregunta pertenezca a la lección correcta.
     */
    private function validateQuestionBelongsToLesson(Lesson $lesson, Question $question): void
    {
        if ($question->lesson_id !== $lesson->id) {
            abort(404);
        }
    }
}