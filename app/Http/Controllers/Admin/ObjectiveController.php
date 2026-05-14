<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Objective;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ObjectiveController extends Controller
{
    /**
     * Mostrar todos los objetivos de un curso.
     */
    public function index(Course $course)
    {
        $objectives = $course->objectives()
            ->orderBy('priority')
            ->orderBy('id')
            ->paginate(10);

        return view('admin.objectives.index', compact('course', 'objectives'));
    }

    /**
     * Mostrar formulario para crear un objetivo.
     */
    public function create(Course $course)
    {
        return view('admin.objectives.create', compact('course'));
    }

    /**
     * Guardar un nuevo objetivo.
     */
    public function store(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'integer', 'min:1'],
            'active' => ['nullable', 'boolean'],
        ]);

        $validated['course_id'] = $course->id;
        $validated['slug'] = Str::slug($validated['title']);
        $validated['active'] = $request->has('active');

        Objective::create($validated);

        return redirect()
            ->route('admin.courses.objectives.index', $course)
            ->with('success', 'Objetivo creado correctamente.');
    }

    /**
     * Mostrar detalle de un objetivo.
     */
    public function show(Course $course, Objective $objective)
    {
        $this->validateObjectiveBelongsToCourse($course, $objective);

        return view('admin.objectives.show', compact('course', 'objective'));
    }

    /**
     * Mostrar formulario para editar un objetivo.
     */
    public function edit(Course $course, Objective $objective)
    {
        $this->validateObjectiveBelongsToCourse($course, $objective);

        return view('admin.objectives.edit', compact('course', 'objective'));
    }

    /**
     * Actualizar un objetivo.
     */
    public function update(Request $request, Course $course, Objective $objective)
    {
        $this->validateObjectiveBelongsToCourse($course, $objective);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'integer', 'min:1'],
            'active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['active'] = $request->has('active');

        $objective->update($validated);

        return redirect()
            ->route('admin.courses.objectives.index', $course)
            ->with('success', 'Objetivo actualizado correctamente.');
    }

    /**
     * Eliminar un objetivo.
     */
    public function destroy(Course $course, Objective $objective)
    {
        $this->validateObjectiveBelongsToCourse($course, $objective);

        $objective->delete();

        return redirect()
            ->route('admin.courses.objectives.index', $course)
            ->with('success', 'Objetivo eliminado correctamente.');
    }

    /**
     * Validar que el objetivo pertenezca al curso correcto.
     */
    private function validateObjectiveBelongsToCourse(Course $course, Objective $objective): void
    {
        if ($objective->course_id !== $course->id) {
            abort(404);
        }
    }
}