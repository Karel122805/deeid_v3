<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Result;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ResultController extends Controller
{
    /**
     * Mostrar todos los resultados registrados.
     */
    public function index(): View
    {
        /*
        |--------------------------------------------------------------------------
        | Resultados paginados para tabla
        |--------------------------------------------------------------------------
        */
        $results = Result::with([
                'student.user',
                'course',
                'lesson',
                'question',
                'answer',
            ])
            ->latest('answered_at')
            ->latest('id')
            ->paginate(10);

        /*
        |--------------------------------------------------------------------------
        | Resultados completos para resumen administrativo
        |--------------------------------------------------------------------------
        | Sirve para mostrar:
        | - Total de respuestas
        | - Correctas
        | - Incorrectas
        | - Porcentaje general
        | - Puntaje acumulado
        | - Resumen por curso
        | - Resumen por estudiante
        */
        $allResults = Result::with([
                'student.user',
                'course',
                'lesson',
                'question',
                'answer',
            ])
            ->latest('answered_at')
            ->latest('id')
            ->get();

        $summary = $this->buildSummary($allResults);

        $courseSummaries = $this->buildCourseSummaries($allResults);

        $studentSummaries = $this->buildStudentSummaries($allResults);

        return view('admin.results.index', compact(
            'results',
            'summary',
            'courseSummaries',
            'studentSummaries'
        ));
    }

    /**
     * Mostrar detalle de un resultado.
     */
    public function show(Result $result): View
    {
        $result->load([
            'student.user',
            'course',
            'lesson',
            'question.answers',
            'answer',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Resultados del mismo estudiante
        |--------------------------------------------------------------------------
        */
        $studentResults = Result::with([
                'student.user',
                'course',
                'lesson',
                'question',
                'answer',
            ])
            ->where('student_id', $result->student_id)
            ->latest('answered_at')
            ->latest('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Resultados del mismo curso
        |--------------------------------------------------------------------------
        */
        $courseResults = Result::with([
                'student.user',
                'course',
                'lesson',
                'question',
                'answer',
            ])
            ->where('course_id', $result->course_id)
            ->latest('answered_at')
            ->latest('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Resultados del mismo estudiante en el mismo curso
        |--------------------------------------------------------------------------
        */
        $studentCourseResults = Result::with([
                'student.user',
                'course',
                'lesson',
                'question',
                'answer',
            ])
            ->where('student_id', $result->student_id)
            ->where('course_id', $result->course_id)
            ->latest('answered_at')
            ->latest('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Resultados de la misma lección
        |--------------------------------------------------------------------------
        */
        $lessonResults = Result::with([
                'student.user',
                'course',
                'lesson',
                'question',
                'answer',
            ])
            ->where('lesson_id', $result->lesson_id)
            ->latest('answered_at')
            ->latest('id')
            ->get();

        $studentSummary = $this->buildSummary($studentResults);
        $courseSummary = $this->buildSummary($courseResults);
        $studentCourseSummary = $this->buildSummary($studentCourseResults);
        $lessonSummary = $this->buildSummary($lessonResults);

        $correctAnswer = null;

        if ($result->question && $result->relationLoaded('question')) {
            $correctAnswer = $result->question?->answers
                ?->firstWhere('is_correct', true);
        }

        return view('admin.results.show', compact(
            'result',
            'studentResults',
            'courseResults',
            'studentCourseResults',
            'lessonResults',
            'studentSummary',
            'courseSummary',
            'studentCourseSummary',
            'lessonSummary',
            'correctAnswer'
        ));
    }

    /**
     * Eliminar un resultado.
     */
    public function destroy(Result $result): RedirectResponse
    {
        $result->delete();

        return redirect()
            ->route('admin.results.index')
            ->with('success', 'Resultado eliminado correctamente.');
    }

    /**
     * Crear resumen general.
     */
    private function buildSummary(Collection $results): array
    {
        $total = $results->count();

        $correct = $results->where('is_correct', true)->count();

        $incorrect = $total - $correct;

        $score = (int) $results->sum(function ($result) {
            return (int) ($result->score ?? 0);
        });

        $percentage = $total > 0
            ? round(($correct / $total) * 100)
            : 0;

        $status = $this->getStatusByPercentage($percentage, $total);

        return [
            'total' => $total,
            'correct' => $correct,
            'incorrect' => $incorrect,
            'score' => $score,
            'percentage' => $percentage,
            'status' => $status,
        ];
    }

    /**
     * Crear resumen agrupado por curso.
     */
    private function buildCourseSummaries(Collection $results): Collection
    {
        return $results
            ->groupBy('course_id')
            ->map(function (Collection $courseResults) {
                $firstResult = $courseResults->first();

                $summary = $this->buildSummary($courseResults);

                return [
                    'course' => $firstResult?->course,
                    'total' => $summary['total'],
                    'correct' => $summary['correct'],
                    'incorrect' => $summary['incorrect'],
                    'score' => $summary['score'],
                    'percentage' => $summary['percentage'],
                    'status' => $summary['status'],
                ];
            })
            ->values();
    }

    /**
     * Crear resumen agrupado por estudiante.
     */
    private function buildStudentSummaries(Collection $results): Collection
    {
        return $results
            ->groupBy('student_id')
            ->map(function (Collection $studentResults) {
                $firstResult = $studentResults->first();

                $summary = $this->buildSummary($studentResults);

                return [
                    'student' => $firstResult?->student,
                    'user' => $firstResult?->student?->user,
                    'total' => $summary['total'],
                    'correct' => $summary['correct'],
                    'incorrect' => $summary['incorrect'],
                    'score' => $summary['score'],
                    'percentage' => $summary['percentage'],
                    'status' => $summary['status'],
                ];
            })
            ->values();
    }

    /**
     * Obtener estado visual según porcentaje.
     */
    private function getStatusByPercentage(int $percentage, int $total): string
    {
        if ($total === 0) {
            return 'Sin resultados';
        }

        if ($percentage >= 80) {
            return 'Aprobado';
        }

        if ($percentage >= 60) {
            return 'En proceso';
        }

        return 'Necesita repasar';
    }
}