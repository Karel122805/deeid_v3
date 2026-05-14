<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Advance;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdvanceController extends Controller
{
    /**
     * Mostrar avances de estudiantes en los cursos asignados al profesor.
     */
    public function index(): View
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher) {
            abort(403, 'Tu usuario no tiene perfil de profesor asignado.');
        }

        /*
        |--------------------------------------------------------------------------
        | Avances paginados para tabla
        |--------------------------------------------------------------------------
        */
        $advances = Advance::with([
                'student.user',
                'course',
                'lesson',
            ])
            ->whereHas('course', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->latest()
            ->paginate(10);

        /*
        |--------------------------------------------------------------------------
        | Avances completos para resumen del profesor
        |--------------------------------------------------------------------------
        */
        $allAdvances = Advance::with([
                'student.user',
                'course',
                'lesson',
            ])
            ->whereHas('course', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->latest()
            ->get();

        $summary = $this->buildSummary($allAdvances);

        $courseSummaries = $this->buildCourseSummaries($allAdvances);

        $studentSummaries = $this->buildStudentSummaries($allAdvances);

        return view('teacher.advances.index', compact(
            'teacher',
            'advances',
            'summary',
            'courseSummaries',
            'studentSummaries'
        ));
    }

    /**
     * Mostrar detalle de un avance de estudiante.
     */
    public function show(Advance $advance): View
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher) {
            abort(403, 'Tu usuario no tiene perfil de profesor asignado.');
        }

        $advance->load([
            'student.user',
            'course',
            'lesson',
        ]);

        if (! $advance->course || (int) $advance->course->teacher_id !== (int) $teacher->id) {
            abort(403, 'No tienes permiso para ver este avance.');
        }

        /*
        |--------------------------------------------------------------------------
        | Avances del mismo estudiante dentro de cursos del profesor
        |--------------------------------------------------------------------------
        */
        $studentAdvances = Advance::with([
                'student.user',
                'course',
                'lesson',
            ])
            ->where('student_id', $advance->student_id)
            ->whereHas('course', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Avances del mismo curso
        |--------------------------------------------------------------------------
        */
        $courseAdvances = Advance::with([
                'student.user',
                'course',
                'lesson',
            ])
            ->where('course_id', $advance->course_id)
            ->whereHas('course', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Avances del mismo estudiante en el mismo curso
        |--------------------------------------------------------------------------
        */
        $studentCourseAdvances = Advance::with([
                'student.user',
                'course',
                'lesson',
            ])
            ->where('student_id', $advance->student_id)
            ->where('course_id', $advance->course_id)
            ->whereHas('course', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->orderBy('completed')
            ->orderByDesc('progress_percentage')
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Avances de la misma lección
        |--------------------------------------------------------------------------
        */
        $lessonAdvances = Advance::with([
                'student.user',
                'course',
                'lesson',
            ])
            ->where('lesson_id', $advance->lesson_id)
            ->whereHas('course', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->latest()
            ->get();

        $studentSummary = $this->buildSummary($studentAdvances);
        $courseSummary = $this->buildSummary($courseAdvances);
        $studentCourseSummary = $this->buildSummary($studentCourseAdvances);
        $lessonSummary = $this->buildSummary($lessonAdvances);

        $advanceStatus = $this->getAdvanceStatus(
            (int) $advance->progress_percentage,
            (bool) $advance->completed
        );

        return view('teacher.advances.show', compact(
            'teacher',
            'advance',
            'studentAdvances',
            'courseAdvances',
            'studentCourseAdvances',
            'lessonAdvances',
            'studentSummary',
            'courseSummary',
            'studentCourseSummary',
            'lessonSummary',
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
     * Construir resumen agrupado por estudiante.
     */
    private function buildStudentSummaries(Collection $advances): Collection
    {
        return $advances
            ->groupBy('student_id')
            ->map(function (Collection $studentAdvances) {
                $firstAdvance = $studentAdvances->first();

                $summary = $this->buildSummary($studentAdvances);

                return [
                    'student' => $firstAdvance?->student,
                    'user' => $firstAdvance?->student?->user,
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