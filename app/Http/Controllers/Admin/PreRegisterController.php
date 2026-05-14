<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PreRegister;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PreRegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $preRegisters = PreRegister::with('reviewer')
            ->latest()
            ->paginate(10);

        return view('admin.pre-registers.index', compact('preRegisters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.pre-registers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:pre_registers,email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'school' => ['nullable', 'string', 'max:255'],
            'career' => ['nullable', 'string', 'max:255'],
            'semester' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string'],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo ya está registrado.',
        ]);

        $validated['status'] = 'pending';

        PreRegister::create($validated);

        return redirect()
            ->route('admin.pre-registers.index')
            ->with('success', 'Pre-registro creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PreRegister $preRegister): View
    {
        $preRegister->load('reviewer');

        return view('admin.pre-registers.show', compact('preRegister'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PreRegister $preRegister): View
    {
        return view('admin.pre-registers.edit', compact('preRegister'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PreRegister $preRegister): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:pre_registers,email,' . $preRegister->id, 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'school' => ['nullable', 'string', 'max:255'],
            'career' => ['nullable', 'string', 'max:255'],
            'semester' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,accepted,rejected'],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo ya está registrado por otro usuario o pre-registro.',
            'status.required' => 'El estado es obligatorio.',
            'status.in' => 'El estado seleccionado no es válido.',
        ]);

        if ($preRegister->status !== $validated['status']) {
            $validated['reviewed_by'] = Auth::id();
            $validated['reviewed_at'] = now();
        }

        $preRegister->update($validated);

        return redirect()
            ->route('admin.pre-registers.index')
            ->with('success', 'Pre-registro actualizado correctamente.');
    }

    /**
     * Accept the specified pre-register.
     */
    public function accept(PreRegister $preRegister): RedirectResponse
    {
        if ($preRegister->isAccepted()) {
            return redirect()
                ->route('admin.pre-registers.index')
                ->with('error', 'Este pre-registro ya fue aceptado anteriormente.');
        }

        if ($preRegister->isRejected()) {
            return redirect()
                ->route('admin.pre-registers.index')
                ->with('error', 'Este pre-registro ya fue rechazado. Si deseas aceptarlo, primero cambia su estado a pendiente.');
        }

        if (User::where('email', $preRegister->email)->exists()) {
            return redirect()
                ->route('admin.pre-registers.index')
                ->with('error', 'No se puede aceptar porque ya existe un usuario con este correo.');
        }

        $studentRole = Role::where('slug', 'student')->first();

        if (! $studentRole) {
            return redirect()
                ->route('admin.pre-registers.index')
                ->with('error', 'No existe el rol de estudiante. Revisa la tabla de roles.');
        }

        $temporaryPassword = Str::password(10);

        $user = null;

        DB::beginTransaction();

        try {
            $user = User::create([
                'role_id' => $studentRole->id,
                'name' => $preRegister->name,
                'last_name' => $preRegister->last_name,
                'email' => $preRegister->email,
                'password' => Hash::make($temporaryPassword),
                'slug' => $this->generateUniqueUserSlug($preRegister->name . ' ' . $preRegister->last_name),
                'image' => null,
                'confirmed' => true,
                'confirmation_code' => null,
            ]);

            $studentData = [
                'user_id' => $user->id,
            ];

            if (Schema::hasColumn('students', 'phone')) {
                $studentData['phone'] = $preRegister->phone;
            }

            if (Schema::hasColumn('students', 'school')) {
                $studentData['school'] = $preRegister->school;
            }

            if (Schema::hasColumn('students', 'career')) {
                $studentData['career'] = $preRegister->career;
            }

            if (Schema::hasColumn('students', 'semester')) {
                $studentData['semester'] = $preRegister->semester;
            }

            if (Schema::hasColumn('students', 'address')) {
                $studentData['address'] = $preRegister->address;
            }

            if (Schema::hasColumn('students', 'active')) {
                $studentData['active'] = true;
            }

            Student::create($studentData);

            $preRegister->update([
                'status' => 'accepted',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            DB::commit();
        } catch (\Throwable $exception) {
            DB::rollBack();

            return redirect()
                ->route('admin.pre-registers.index')
                ->with('error', 'No se pudo aceptar el pre-registro: ' . $exception->getMessage());
        }

        try {
            $this->sendCredentialsEmail($preRegister, $temporaryPassword);
        } catch (\Throwable $exception) {
            return redirect()
                ->route('admin.pre-registers.index')
                ->with('success', 'Pre-registro aceptado y usuario estudiante creado correctamente, pero no se pudo enviar el correo. Contraseña temporal: ' . $temporaryPassword);
        }

        return redirect()
            ->route('admin.pre-registers.index')
            ->with('success', 'Pre-registro aceptado correctamente. Se creó el estudiante y se enviaron sus credenciales por correo.');
    }

    /**
     * Reject the specified pre-register.
     */
    public function reject(PreRegister $preRegister): RedirectResponse
    {
        if ($preRegister->isAccepted()) {
            return redirect()
                ->route('admin.pre-registers.index')
                ->with('error', 'No puedes rechazar un pre-registro que ya fue aceptado.');
        }

        $preRegister->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('admin.pre-registers.index')
            ->with('success', 'Pre-registro rechazado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PreRegister $preRegister): RedirectResponse
    {
        $preRegister->delete();

        return redirect()
            ->route('admin.pre-registers.index')
            ->with('success', 'Pre-registro eliminado correctamente.');
    }

    /**
     * Generar slug único para usuario.
     */
    private function generateUniqueUserSlug(string $name): string
    {
        $baseSlug = Str::slug($name);

        if (empty($baseSlug)) {
            $baseSlug = 'usuario';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (User::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Enviar correo con credenciales al estudiante aceptado.
     */
    private function sendCredentialsEmail(PreRegister $preRegister, string $temporaryPassword): void
    {
        $loginUrl = route('login');

        $fullName = trim($preRegister->name . ' ' . $preRegister->last_name);

        Mail::raw(
            "Hola {$fullName},\n\n" .
            "Tu solicitud de acceso a DEEI V3 fue aceptada.\n\n" .
            "Estas son tus credenciales de acceso:\n\n" .
            "Correo: {$preRegister->email}\n" .
            "Contraseña temporal: {$temporaryPassword}\n\n" .
            "Puedes iniciar sesión aquí:\n" .
            "{$loginUrl}\n\n" .
            "Te recomendamos cambiar tu contraseña desde tu perfil después de iniciar sesión.\n\n" .
            "Saludos,\n" .
            "Equipo DEEI V3",
            function ($message) use ($preRegister) {
                $message->to($preRegister->email)
                    ->subject('Tus credenciales de acceso a DEEI V3');
            }
        );
    }
}