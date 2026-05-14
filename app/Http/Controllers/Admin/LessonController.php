<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LessonController extends Controller
{
    /**
     * Mostrar todas las lecciones de un curso.
     */
    public function index(Course $course)
    {
        $lessons = $course->lessons()
            ->orderBy('priority')
            ->orderBy('id')
            ->paginate(10);

        return view('admin.lessons.index', compact('course', 'lessons'));
    }

    /**
     * Mostrar formulario para crear una lección.
     */
    public function create(Course $course)
    {
        return view('admin.lessons.create', compact('course'));
    }

    /**
     * Guardar una nueva lección.
     */
    public function store(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'priority' => ['required', 'integer', 'min:1'],
            'active' => ['nullable', 'boolean'],
        ]);

        $validated['course_id'] = $course->id;
        $validated['slug'] = $this->generateUniqueSlug($validated['title'], $course);
        $validated['active'] = $request->has('active');

        Lesson::create($validated);

        return redirect()
            ->route('admin.courses.lessons.index', $course)
            ->with('success', 'Lección creada correctamente.');
    }

    /**
     * Mostrar detalle de una lección.
     */
    public function show(Course $course, Lesson $lesson)
    {
        $this->validateLessonBelongsToCourse($course, $lesson);

        return view('admin.lessons.show', compact('course', 'lesson'));
    }

    /**
     * Mostrar formulario para editar una lección.
     */
    public function edit(Course $course, Lesson $lesson)
    {
        $this->validateLessonBelongsToCourse($course, $lesson);

        return view('admin.lessons.edit', compact('course', 'lesson'));
    }

    /**
     * Actualizar una lección.
     */
    public function update(Request $request, Course $course, Lesson $lesson)
    {
        $this->validateLessonBelongsToCourse($course, $lesson);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'priority' => ['required', 'integer', 'min:1'],
            'active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = $this->generateUniqueSlug($validated['title'], $course, $lesson);
        $validated['active'] = $request->has('active');

        $lesson->update($validated);

        return redirect()
            ->route('admin.courses.lessons.index', $course)
            ->with('success', 'Lección actualizada correctamente.');
    }

    /**
     * Eliminar una lección.
     */
    public function destroy(Course $course, Lesson $lesson)
    {
        $this->validateLessonBelongsToCourse($course, $lesson);

        $lesson->delete();

        return redirect()
            ->route('admin.courses.lessons.index', $course)
            ->with('success', 'Lección eliminada correctamente.');
    }

    /**
     * Validar que la lección pertenezca al curso correcto.
     */
    private function validateLessonBelongsToCourse(Course $course, Lesson $lesson): void
    {
        if ($lesson->course_id !== $course->id) {
            abort(404);
        }
    }

    /**
     * Generar un slug único para evitar errores por títulos repetidos.
     */
    private function generateUniqueSlug(string $title, Course $course, ?Lesson $lesson = null): string
    {
        $baseSlug = Str::slug($title);

        if ($lesson) {
            return $baseSlug . '-' . $course->id . '-' . $lesson->id;
        }

        return $baseSlug . '-' . $course->id . '-' . time();
    }
}