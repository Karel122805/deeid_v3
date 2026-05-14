<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Advance;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class AdvanceController extends Controller
{
    /**
     * Mostrar los avances del estudiante autenticado.
     */
    public function index()
    {
        $student = Auth::user()->student;

        if (! $student) {
            abort(403, 'Tu usuario no tiene perfil de estudiante asignado.');
        }

        /*
        |--------------------------------------------------------------------------
        | Avances paginados para tabla
        |--------------------------------------------------------------------------
        */
        $advances = Advance::with([
                'course',
                'lesson',
            ])
            ->where('student_id', $student->id)
            ->latest()
            ->paginate(10);

        /*
        |--------------------------------------------------------------------------
        | Avances completos para resumen general
        |--------------------------------------------------------------------------
        */
        $allAdvances = Advance::with([
                'course',
                'lesson',
            ])
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        $summary = $this->buildSummary($allAdvances);

        $courseSummaries = $this->buildCourseSummaries($allAdvances);

        return view('student.advances.index', compact(
            'student',
            'advances',
            'summary',
            'courseSummaries'
        ));
    }

    /**
     * Mostrar detalle de un avance del estudiante autenticado.
     */
    public function show(Advance $advance)
    {
        $student = Auth::user()->student;

        if (! $student) {
            abort(403, 'Tu usuario no tiene perfil de estudiante asignado.');
        }

        if ((int) $advance->student_id !== (int) $student->id) {
            abort(403, 'No tienes permiso para ver este avance.');
        }

        $advance->load([
            'course',
            'lesson',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Avances del mismo curso
        |--------------------------------------------------------------------------
        */
        $courseAdvances = Advance::with([
                'course',
                'lesson',
            ])
            ->where('student_id', $student->id)
            ->where('course_id', $advance->course_id)
            ->orderBy('completed')
            ->orderByDesc('progress_percentage')
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Avances generales del estudiante
        |--------------------------------------------------------------------------
        */
        $allAdvances = Advance::with([
                'course',
                'lesson',
            ])
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        $summary = $this->buildSummary($allAdvances);

        $courseSummary = $this->buildSummary($courseAdvances);

        $advanceStatus = $this->getAdvanceStatus(
            (int) $advance->progress_percentage,
            (bool) $advance->completed
        );

        return view('student.advances.show', compact(
            'student',
            'advance',
            'courseAdvances',
            'summary',
            'courseSummary',
            'advanceStatus'
        ));
    }

    /**
     * Construir resumen de avances.
     */
    private function buildSummary(Collection $advances): array
    {
        $total = $advances->count();

        $completed = $advances->where('completed', true)->count();

        $inProgress = $advances->where('completed', false)->count();

        $averageProgress = $total > 0
            ? round($advances->avg('progress_percentage'))
            : 0;

        $highestProgress = $total > 0
            ? (int) $advances->max('progress_percentage')
            : 0;

        $lowestProgress = $total > 0
            ? (int) $advances->min('progress_percentage')
            : 0;

        $status = $this->getGeneralStatus($averageProgress, $total, $completed);

        return [
            'total' => $total,
            'completed' => $completed,
            'in_progress' => $inProgress,
            'average_progress' => $averageProgress,
            'highest_progress' => $highestProgress,
            'lowest_progress' => $lowestProgress,
            'status' => $status,
        ];
    }

    /**
     * Construir resumen agrupado por curso.
     */
    private function buildCourseSummaries(Collection $advances): Collection
    {
        return $advances
            ->groupBy('course_id')
            ->map(function (Collection $courseAdvances) {
                $firstAdvance = $courseAdvances->first();

                $summary = $this->buildSummary($courseAdvances);

                return [
                    'course' => $firstAdvance?->course,
                    'total' => $summary['total'],
                    'completed' => $summary['completed'],
                    'in_progress' => $summary['in_progress'],
                    'average_progress' => $summary['average_progress'],
                    'highest_progress' => $summary['highest_progress'],
                    'lowest_progress' => $summary['lowest_progress'],
                    'status' => $summary['status'],
                ];
            })
            ->values();
    }

    /**
     * Obtener estado de un avance individual.
     */
    private function getAdvanceStatus(int $progressPercentage, bool $completed): string
    {
        if ($completed || $progressPercentage >= 100) {
            return 'Completado';
        }

        if ($progressPercentage >= 80) {
            return 'Casi terminado';
        }

        if ($progressPercentage >= 50) {
            return 'En progreso';
        }

        if ($progressPercentage > 0) {
            return 'Iniciado';
        }

        return 'Sin iniciar';
    }

    /**
     * Obtener estado general.
     */
    private function getGeneralStatus(int $averageProgress, int $total, int $completed): string
    {
        if ($total === 0) {
            return 'Sin avances';
        }

        if ($completed === $total) {
            return 'Todo completado';
        }

        if ($averageProgress >= 80) {
            return 'Avance alto';
        }

        if ($averageProgress >= 50) {
            return 'Avance medio';
        }

        if ($averageProgress > 0) {
            return 'Avance inicial';
        }

        return 'Sin iniciar';
    }
}