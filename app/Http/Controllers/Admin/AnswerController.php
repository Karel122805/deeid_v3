<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Question;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
    /**
     * Mostrar todas las respuestas de una pregunta.
     */
    public function index(Question $question)
    {
        $answers = $question->answers()
            ->orderBy('priority')
            ->orderBy('id')
            ->paginate(10);

        return view('admin.answers.index', compact('question', 'answers'));
    }

    /**
     * Mostrar formulario para crear una respuesta.
     */
    public function create(Question $question)
    {
        return view('admin.answers.create', compact('question'));
    }

    /**
     * Guardar una nueva respuesta.
     */
    public function store(Request $request, Question $question)
    {
        $validated = $request->validate([
            'answer' => ['required', 'string'],
            'is_correct' => ['nullable', 'boolean'],
            'priority' => ['required', 'integer', 'min:1'],
            'active' => ['nullable', 'boolean'],
        ]);

        $validated['question_id'] = $question->id;
        $validated['is_correct'] = $request->has('is_correct');
        $validated['active'] = $request->has('active');

        Answer::create($validated);

        return redirect()
            ->route('admin.questions.answers.index', $question)
            ->with('success', 'Respuesta creada correctamente.');
    }

    /**
     * Mostrar detalle de una respuesta.
     */
    public function show(Question $question, Answer $answer)
    {
        $this->validateAnswerBelongsToQuestion($question, $answer);

        return view('admin.answers.show', compact('question', 'answer'));
    }

    /**
     * Mostrar formulario para editar una respuesta.
     */
    public function edit(Question $question, Answer $answer)
    {
        $this->validateAnswerBelongsToQuestion($question, $answer);

        return view('admin.answers.edit', compact('question', 'answer'));
    }

    /**
     * Actualizar una respuesta.
     */
    public function update(Request $request, Question $question, Answer $answer)
    {
        $this->validateAnswerBelongsToQuestion($question, $answer);

        $validated = $request->validate([
            'answer' => ['required', 'string'],
            'is_correct' => ['nullable', 'boolean'],
            'priority' => ['required', 'integer', 'min:1'],
            'active' => ['nullable', 'boolean'],
        ]);

        $validated['is_correct'] = $request->has('is_correct');
        $validated['active'] = $request->has('active');

        $answer->update($validated);

        return redirect()
            ->route('admin.questions.answers.index', $question)
            ->with('success', 'Respuesta actualizada correctamente.');
    }

    /**
     * Eliminar una respuesta.
     */
    public function destroy(Question $question, Answer $answer)
    {
        $this->validateAnswerBelongsToQuestion($question, $answer);

        $answer->delete();

        return redirect()
            ->route('admin.questions.answers.index', $question)
            ->with('success', 'Respuesta eliminada correctamente.');
    }

    /**
     * Validar que la respuesta pertenezca a la pregunta correcta.
     */
    private function validateAnswerBelongsToQuestion(Question $question, Answer $answer): void
    {
        if ($answer->question_id !== $question->id) {
            abort(404);
        }
    }
}