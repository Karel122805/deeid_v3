<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Mostrar el formulario del perfil del usuario.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        $user->load([
            'role',
            'administrator',
            'teacher',
            'student',
        ]);

        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Actualizar la información del perfil del usuario.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validated();

        /*
        |--------------------------------------------------------------------------
        | Validaciones extra del perfil
        |--------------------------------------------------------------------------
        | Los datos principales siguen siendo importantes.
        | Los datos extra por rol son opcionales.
        |
        */
        $extraValidated = $request->validate([
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'cropped_image' => ['nullable', 'string'],

            /*
             * Teléfono:
             * Lo dejamos requerido porque lo quieres como dato principal.
             * Se guardará en la tabla del perfil según el rol:
             * administrators, teachers o students.
             */
            'phone' => ['required', 'string', 'max:30'],

            /*
             * Datos opcionales para estudiante.
             */
            'address' => ['nullable', 'string', 'max:255'],
            'school' => ['nullable', 'string', 'max:255'],
            'career' => ['nullable', 'string', 'max:255'],
            'semester' => ['nullable', 'string', 'max:100'],

            /*
             * Datos opcionales para profesor.
             */
            'specialty' => ['nullable', 'string', 'max:255'],
            'biography' => ['nullable', 'string', 'max:3000'],

            /*
             * Datos opcionales para administrador.
             */
            'position' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
        ], [
            'phone.required' => 'El teléfono es obligatorio.',
            'phone.max' => 'El teléfono no puede superar los 30 caracteres.',
            'image.image' => 'El archivo debe ser una imagen.',
            'image.mimes' => 'La imagen debe ser JPG, JPEG, PNG o WEBP.',
            'image.max' => 'La imagen no debe pesar más de 4 MB.',
            'address.max' => 'El domicilio no puede superar los 255 caracteres.',
            'school.max' => 'La escuela no puede superar los 255 caracteres.',
            'career.max' => 'La carrera no puede superar los 255 caracteres.',
            'semester.max' => 'El semestre o grado no puede superar los 100 caracteres.',
            'specialty.max' => 'La especialidad no puede superar los 255 caracteres.',
            'biography.max' => 'La biografía no puede superar los 3000 caracteres.',
            'position.max' => 'El puesto no puede superar los 255 caracteres.',
            'description.max' => 'La descripción no puede superar los 3000 caracteres.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Actualizar datos principales del usuario
        |--------------------------------------------------------------------------
        */
        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        /*
        |--------------------------------------------------------------------------
        | Guardar imagen recortada desde el navegador
        |--------------------------------------------------------------------------
        |
        | La vista genera una imagen cuadrada con canvas, estilo WhatsApp.
        | Esa imagen llega como base64 en cropped_image.
        |
        */
        if ($request->filled('cropped_image')) {
            $croppedImage = $request->input('cropped_image');

            if (str_contains($croppedImage, ',')) {
                [$meta, $imageData] = explode(',', $croppedImage, 2);

                $imageData = base64_decode($imageData);

                if ($imageData !== false) {
                    if ($user->image && Storage::disk('public')->exists($user->image)) {
                        Storage::disk('public')->delete($user->image);
                    }

                    $fileName = 'profile-images/profile-' . $user->id . '-' . time() . '.png';

                    Storage::disk('public')->put($fileName, $imageData);

                    $user->image = $fileName;
                }
            }
        } elseif ($request->hasFile('image')) {
            if ($user->image && Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }

            $imagePath = $request->file('image')->store('profile-images', 'public');

            $user->image = $imagePath;
        }

        $user->save();

        /*
        |--------------------------------------------------------------------------
        | Actualizar datos extra según rol
        |--------------------------------------------------------------------------
        */
        $this->updateRoleProfile($user, $extraValidated);

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Actualizar información extra del perfil según el rol del usuario.
     */
    private function updateRoleProfile($user, array $data): void
    {
        /*
        |--------------------------------------------------------------------------
        | Administrador
        |--------------------------------------------------------------------------
        */
        if ($user->isAdmin()) {
            $administrator = $user->administrator;

            if (! $administrator) {
                $administrator = $user->administrator()->create([
                    'user_id' => $user->id,
                ]);
            }

            $administratorData = [];

            if (Schema::hasColumn('administrators', 'phone')) {
                $administratorData['phone'] = $data['phone'] ?? null;
            }

            if (Schema::hasColumn('administrators', 'position')) {
                $administratorData['position'] = $data['position'] ?? null;
            }

            if (Schema::hasColumn('administrators', 'description')) {
                $administratorData['description'] = $data['description'] ?? null;
            }

            if (! empty($administratorData)) {
                $administrator->update($administratorData);
            }

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Profesor
        |--------------------------------------------------------------------------
        */
        if ($user->isTeacher()) {
            $teacher = $user->teacher;

            if (! $teacher) {
                $teacher = $user->teacher()->create([
                    'user_id' => $user->id,
                ]);
            }

            $teacherData = [];

            if (Schema::hasColumn('teachers', 'phone')) {
                $teacherData['phone'] = $data['phone'] ?? null;
            }

            if (Schema::hasColumn('teachers', 'specialty')) {
                $teacherData['specialty'] = $data['specialty'] ?? null;
            }

            if (Schema::hasColumn('teachers', 'biography')) {
                $teacherData['biography'] = $data['biography'] ?? null;
            }

            if (Schema::hasColumn('teachers', 'active') && is_null($teacher->active)) {
                $teacherData['active'] = true;
            }

            if (! empty($teacherData)) {
                $teacher->update($teacherData);
            }

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Estudiante
        |--------------------------------------------------------------------------
        */
        if ($user->isStudent()) {
            $student = $user->student;

            if (! $student) {
                $student = $user->student()->create([
                    'user_id' => $user->id,
                ]);
            }

            $studentData = [];

            if (Schema::hasColumn('students', 'phone')) {
                $studentData['phone'] = $data['phone'] ?? null;
            }

            if (Schema::hasColumn('students', 'address')) {
                $studentData['address'] = $data['address'] ?? null;
            }

            if (Schema::hasColumn('students', 'school')) {
                $studentData['school'] = $data['school'] ?? null;
            }

            if (Schema::hasColumn('students', 'career')) {
                $studentData['career'] = $data['career'] ?? null;
            }

            if (Schema::hasColumn('students', 'semester')) {
                $studentData['semester'] = $data['semester'] ?? null;
            }

            if (Schema::hasColumn('students', 'active') && is_null($student->active)) {
                $studentData['active'] = true;
            }

            if (! empty($studentData)) {
                $student->update($studentData);
            }
        }
    }

    /**
     * Eliminar la cuenta del usuario.
     *
     * En DEEI V3 no se recomienda que el usuario elimine su propia cuenta.
     * Esta función se conserva por compatibilidad con Breeze, pero visualmente
     * ya no se muestra en el perfil.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if ($user->image && Storage::disk('public')->exists($user->image)) {
            Storage::disk('public')->delete($user->image);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}