<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Goal;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GoalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Course $course)
    {
        $goals = $course->goals()
            ->orderBy('priority')
            ->latest()
            ->paginate(10);

        return view('admin.goals.index', compact('course', 'goals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Course $course)
    {
        return view('admin.goals.create', compact('course'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('goals', 'title')->where('course_id', $course->id),
            ],
            'description' => ['nullable', 'string'],
            'priority' => ['nullable', 'integer', 'min:0'],
            'active' => ['nullable', 'boolean'],
        ]);

        $validated['course_id'] = $course->id;
        $validated['slug'] = Str::slug($validated['title']);
        $validated['priority'] = $validated['priority'] ?? 0;
        $validated['active'] = $request->boolean('active');

        Goal::create($validated);

        return redirect()
            ->route('admin.courses.goals.index', $course)
            ->with('success', 'Meta creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course, Goal $goal)
    {
        $this->authorizeGoalBelongsToCourse($course, $goal);

        return view('admin.goals.show', compact('course', 'goal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course, Goal $goal)
    {
        $this->authorizeGoalBelongsToCourse($course, $goal);

        return view('admin.goals.edit', compact('course', 'goal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course, Goal $goal)
    {
        $this->authorizeGoalBelongsToCourse($course, $goal);

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('goals', 'title')
                    ->where('course_id', $course->id)
                    ->ignore($goal->id),
            ],
            'description' => ['nullable', 'string'],
            'priority' => ['nullable', 'integer', 'min:0'],
            'active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['priority'] = $validated['priority'] ?? 0;
        $validated['active'] = $request->boolean('active');

        $goal->update($validated);

        return redirect()
            ->route('admin.courses.goals.index', $course)
            ->with('success', 'Meta actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course, Goal $goal)
    {
        $this->authorizeGoalBelongsToCourse($course, $goal);

        $goal->delete();

        return redirect()
            ->route('admin.courses.goals.index', $course)
            ->with('success', 'Meta eliminada correctamente.');
    }

    private function authorizeGoalBelongsToCourse(Course $course, Goal $goal): void
    {
        if ($goal->course_id !== $course->id) {
            abort(404);
        }
    }
}