<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Administrator;
use App\Models\Role;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $users = User::with('role')
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $roles = Role::orderBy('name')->get();

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'image' => ['nullable', 'string', 'max:255'],
            'confirmed' => ['nullable', 'boolean'],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['slug'] = $this->generateUniqueSlug($validated['name'], $validated['last_name'] ?? null);
        $validated['confirmed'] = $request->boolean('confirmed', true);
        $validated['confirmation_code'] = null;

        $user = User::create($validated);

        $this->ensureRoleProfile($user);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Usuario creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): View
    {
        $user->load([
            'role',
            'administrator',
            'teacher',
            'student',
        ]);

        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user): View
    {
        $roles = Role::orderBy('name')->get();

        $user->load('role');

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'image' => ['nullable', 'string', 'max:255'],
            'confirmed' => ['nullable', 'boolean'],
        ]);

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['confirmed'] = $request->boolean('confirmed');

        if ($user->name !== $validated['name'] || $user->last_name !== ($validated['last_name'] ?? null)) {
            $validated['slug'] = $this->generateUniqueSlug(
                $validated['name'],
                $validated['last_name'] ?? null,
                $user->id
            );
        }

        $user->update($validated);

        $this->ensureRoleProfile($user->fresh('role'));

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        if (Auth::id() === $user->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'No puedes eliminar tu propio usuario mientras tienes la sesión iniciada.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }

    /**
     * Crear automáticamente el perfil según el rol del usuario.
     */
    private function ensureRoleProfile(User $user): void
    {
        $user->loadMissing('role');

        $roleSlug = $user->role?->slug;

        if ($roleSlug === 'admin') {
            Administrator::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'phone' => null,
                    'position' => 'Administrador',
                    'description' => null,
                ]
            );
        }

        if ($roleSlug === 'teacher') {
            Teacher::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'phone' => null,
                    'specialty' => null,
                    'biography' => null,
                    'active' => true,
                ]
            );
        }

        if ($roleSlug === 'student') {
            Student::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'phone' => null,
                    'birthdate' => null,
                    'address' => null,
                    'active' => true,
                ]
            );
        }
    }

    /**
     * Generate a unique slug for the user.
     */
    private function generateUniqueSlug(string $name, ?string $lastName = null, ?int $ignoreUserId = null): string
    {
        $baseSlug = Str::slug(trim($name . ' ' . $lastName));

        if ($baseSlug === '') {
            $baseSlug = 'usuario';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            User::where('slug', $slug)
                ->when($ignoreUserId, function ($query) use ($ignoreUserId) {
                    $query->where('id', '!=', $ignoreUserId);
                })
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}