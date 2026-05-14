<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Advance;
use App\Models\Answer;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Result;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class QuestionController extends Controller
{
    /**
     * Mostrar una pregunta para que el estudiante pueda responderla.
     */
    public function show(Course $course, Lesson $lesson, Question $question): View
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
            abort(403, 'Debes inscribirte al curso para responder preguntas.');
        }

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        if (! $lesson->active) {
            abort(403, 'Esta lección no está disponible.');
        }

        if ($question->lesson_id !== $lesson->id) {
            abort(404);
        }

        if (! $question->active) {
            abort(403, 'Esta pregunta no está disponible.');
        }

        $question->load([
            'lesson.course',
            'answers' => function ($query) {
                $query->where('active', true)
                    ->orderBy('priority')
                    ->orderBy('id');
            },
        ]);

        $existingResult = Result::with('answer')
            ->where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->where('lesson_id', $lesson->id)
            ->where('question_id', $question->id)
            ->latest()
            ->first();

        return view('student.questions.show', compact(
            'student',
            'course',
            'lesson',
            'question',
            'existingResult'
        ));
    }

    /**
     * Guardar la respuesta seleccionada por el estudiante.
     */
    public function answer(Request $request, Course $course, Lesson $lesson, Question $question): RedirectResponse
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
            abort(403, 'Debes inscribirte al curso para responder preguntas.');
        }

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        if (! $lesson->active) {
            abort(403, 'Esta lección no está disponible.');
        }

        if ($question->lesson_id !== $lesson->id) {
            abort(404);
        }

        if (! $question->active) {
            abort(403, 'Esta pregunta no está disponible.');
        }

        $validated = $request->validate([
            'answer_id' => ['required', 'exists:answers,id'],
        ]);

        $answer = Answer::where('id', $validated['answer_id'])
            ->where('question_id', $question->id)
            ->where('active', true)
            ->firstOrFail();

        $isCorrect = $answer->is_correct;
        $score = $isCorrect ? 1 : 0;

        Result::updateOrCreate(
            [
                'student_id' => $student->id,
                'course_id' => $course->id,
                'lesson_id' => $lesson->id,
                'question_id' => $question->id,
            ],
            [
                'answer_id' => $answer->id,
                'is_correct' => $isCorrect,
                'score' => $score,
                'answered_at' => now(),
            ]
        );

        $this->updateAdvance($student->id, $course->id, $lesson->id);

        return redirect()
            ->route('student.courses.lessons.show', [$course, $lesson])
            ->with('success', $isCorrect
                ? 'Respuesta guardada correctamente. Tu respuesta fue correcta.'
                : 'Respuesta guardada correctamente. Tu respuesta fue incorrecta.'
            );
    }

    /**
     * Actualizar el avance del estudiante en la lección.
     */
    private function updateAdvance(int $studentId, int $courseId, int $lessonId): void
    {
        $totalQuestions = Question::where('lesson_id', $lessonId)
            ->where('active', true)
            ->count();

        if ($totalQuestions === 0) {
            return;
        }

        $answeredQuestions = Result::where('student_id', $studentId)
            ->where('course_id', $courseId)
            ->where('lesson_id', $lessonId)
            ->distinct('question_id')
            ->count('question_id');

        $progressPercentage = (int) round(($answeredQuestions / $totalQuestions) * 100);
        $completed = $progressPercentage >= 100;

        Advance::updateOrCreate(
            [
                'student_id' => $studentId,
                'course_id' => $courseId,
                'lesson_id' => $lessonId,
            ],
            [
                'progress_percentage' => $progressPercentage,
                'completed' => $completed,
                'started_at' => now(),
                'completed_at' => $completed ? now() : null,
            ]
        );
    }
}