<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Administrator;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::with(['administrator.user', 'teacher.user'])
            ->latest()
            ->paginate(10);

        return view('admin.courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $administrators = Administrator::with('user')
            ->whereHas('user')
            ->get();

        $teachers = Teacher::with('user')
            ->whereHas('user')
            ->get();

        return view('admin.courses.create', compact('administrators', 'teachers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'administrator_id' => ['required', 'exists:administrators,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'name' => ['required', 'string', 'max:255', 'unique:courses,name'],
            'description' => ['nullable', 'string'],
            'main_objective' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'priority' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['draft', 'published', 'inactive'])],
            'duration' => ['nullable', 'string', 'max:100'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['priority'] = $validated['priority'] ?? 0;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('courses', 'public');
        }

        Course::create($validated);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Curso creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        $course->load([
            'administrator.user',
            'teacher.user',
            'goals',
            'objectives',
            'lessons',
        ]);

        return view('admin.courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        $administrators = Administrator::with('user')
            ->whereHas('user')
            ->get();

        $teachers = Teacher::with('user')
            ->whereHas('user')
            ->get();

        return view('admin.courses.edit', compact('course', 'administrators', 'teachers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'administrator_id' => ['required', 'exists:administrators,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('courses', 'name')->ignore($course->id),
            ],
            'description' => ['nullable', 'string'],
            'main_objective' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'priority' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['draft', 'published', 'inactive'])],
            'duration' => ['nullable', 'string', 'max:100'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['priority'] = $validated['priority'] ?? 0;

        if ($request->hasFile('image')) {
            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }

            $validated['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($validated);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Curso actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        if ($course->image) {
            Storage::disk('public')->delete($course->image);
        }

        $course->delete();

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Curso eliminado correctamente.');
    }
}