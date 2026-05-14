<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\File;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileController extends Controller
{
    /**
     * Mostrar listado de archivos registrados.
     */
    public function index()
    {
        $files = File::with([
                'course',
                'lesson',
            ])
            ->latest()
            ->paginate(10);

        return view('admin.files.index', compact('files'));
    }

    /**
     * Mostrar formulario para subir un archivo.
     */
    public function create()
    {
        $courses = Course::orderBy('name')->get();
        $lessons = Lesson::with('course')
            ->orderBy('title')
            ->get();

        return view('admin.files.create', compact('courses', 'lessons'));
    }

    /**
     * Guardar archivo subido.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => ['nullable', 'exists:courses,id'],
            'lesson_id' => ['nullable', 'exists:lessons,id'],
            'name' => ['required', 'string', 'max:255'],
            'file' => ['required', 'file', 'max:10240'],
            'active' => ['nullable', 'boolean'],
        ]);

        $uploadedFile = $request->file('file');

        $originalName = $uploadedFile->getClientOriginalName();
        $extension = $uploadedFile->getClientOriginalExtension();
        $mimeType = $uploadedFile->getMimeType();
        $size = $uploadedFile->getSize();

        $fileName = Str::slug(pathinfo($validated['name'], PATHINFO_FILENAME))
            . '-'
            . time()
            . '.'
            . $extension;

        $path = $uploadedFile->storeAs('files', $fileName, 'public');

        File::create([
            'course_id' => $validated['course_id'] ?? null,
            'lesson_id' => $validated['lesson_id'] ?? null,
            'name' => $validated['name'],
            'original_name' => $originalName,
            'path' => $path,
            'mime_type' => $mimeType,
            'extension' => $extension,
            'size' => $size,
            'downloads' => 0,
            'active' => $request->boolean('active'),
        ]);

        return redirect()
            ->route('admin.files.index')
            ->with('success', 'Archivo subido correctamente.');
    }

    /**
     * Mostrar detalle de un archivo.
     */
    public function show(File $file)
    {
        $file->load([
            'course',
            'lesson',
        ]);

        return view('admin.files.show', compact('file'));
    }

    /**
     * Descargar archivo.
     */
    public function download(File $file)
    {
        if (! Storage::disk('public')->exists($file->path)) {
            return redirect()
                ->route('admin.files.show', $file)
                ->with('success', 'El archivo no existe físicamente en el almacenamiento.');
        }

        $file->increment('downloads');

        return Storage::disk('public')->download(
            $file->path,
            $file->original_name ?? $file->name
        );
    }

    /**
     * Eliminar un archivo.
     */
    public function destroy(File $file)
    {
        if ($file->path && Storage::disk('public')->exists($file->path)) {
            Storage::disk('public')->delete($file->path);
        }

        $file->delete();

        return redirect()
            ->route('admin.files.index')
            ->with('success', 'Archivo eliminado correctamente.');
    }
}