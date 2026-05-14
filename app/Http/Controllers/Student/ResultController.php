<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Result;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class ResultController extends Controller
{
    /**
     * Mostrar los resultados del estudiante autenticado.
     */
    public function index()
    {
        $student = Auth::user()->student;

        if (! $student) {
            abort(403, 'Tu usuario no tiene perfil de estudiante asignado.');
        }

        /*
        |--------------------------------------------------------------------------
        | Resultados paginados
        |--------------------------------------------------------------------------
        */
        $results = Result::with([
                'course',
                'lesson',
                'question',
                'answer',
            ])
            ->where('student_id', $student->id)
            ->latest()
            ->paginate(10);

        /*
        |--------------------------------------------------------------------------
        | Resultados completos para resumen general
        |--------------------------------------------------------------------------
        | Estos datos sirven para mostrar:
        | - Total de respuestas
        | - Correctas
        | - Incorrectas
        | - Porcentaje general
        | - Puntaje acumulado
        | - Resumen por curso
        */
        $allResults = Result::with([
                'course',
                'lesson',
                'question',
                'answer',
            ])
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        $summary = $this->buildSummary($allResults);

        $courseSummaries = $this->buildCourseSummaries($allResults);

        return view('student.results.index', compact(
            'student',
            'results',
            'summary',
            'courseSummaries'
        ));
    }

    /**
     * Mostrar detalle de un resultado del estudiante autenticado.
     */
    public function show(Result $result)
    {
        $student = Auth::user()->student;

        if (! $student) {
            abort(403, 'Tu usuario no tiene perfil de estudiante asignado.');
        }

        if ((int) $result->student_id !== (int) $student->id) {
            abort(403, 'No tienes permiso para ver este resultado.');
        }

        $result->load([
            'course',
            'lesson',
            'question.answers',
            'answer',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Resultados del mismo curso
        |--------------------------------------------------------------------------
        */
        $courseResults = Result::with([
                'course',
                'lesson',
                'question',
                'answer',
            ])
            ->where('student_id', $student->id)
            ->where('course_id', $result->course_id)
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Resultados de la misma lección
        |--------------------------------------------------------------------------
        */
        $lessonResults = Result::with([
                'course',
                'lesson',
                'question',
                'answer',
            ])
            ->where('student_id', $student->id)
            ->where('lesson_id', $result->lesson_id)
            ->latest()
            ->get();

        $courseSummary = $this->buildSummary($courseResults);
        $lessonSummary = $this->buildSummary($lessonResults);

        $correctAnswer = null;

        if ($result->question && $result->relationLoaded('question')) {
            $correctAnswer = $result->question?->answers
                ?->firstWhere('is_correct', true);
        }

        return view('student.results.show', compact(
            'student',
            'result',
            'courseResults',
            'lessonResults',
            'courseSummary',
            'lessonSummary',
            'correctAnswer'
        ));
    }

    /**
     * Crear resumen de resultados.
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