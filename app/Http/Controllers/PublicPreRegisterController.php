<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\PreRegister;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPreRegisterController extends Controller
{
    /**
     * Mostrar formulario público "Me interesa".
     */
    public function create(): View
    {
        return view('public.pre-register');
    }

    /**
     * Guardar solicitud pública de pre-registro.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email:rfc,dns', 'max:255', 'unique:pre_registers,email', 'unique:users,email'],
            'message' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'last_name.required' => 'Los apellidos son obligatorios.',
            'address.required' => 'El domicilio es obligatorio.',
            'phone.required' => 'El teléfono es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo ya fue registrado o ya tiene una solicitud pendiente.',
            'message.max' => 'El mensaje no puede superar los 1000 caracteres.',
        ]);

        $preRegister = PreRegister::create([
            'name' => $validated['name'],
            'last_name' => $validated['last_name'],
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'school' => null,
            'career' => null,
            'semester' => null,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        $admins = User::whereHas('role', function ($query) {
                $query->where('slug', 'admin');
            })
            ->get();

        foreach ($admins as $admin) {
            AppNotification::create([
                'user_id' => $admin->id,
                'actor_id' => null,
                'type' => 'pre_register_request',
                'title' => 'Nueva solicitud de pre-registro',
                'message' => $preRegister->name . ' ' . $preRegister->last_name . ' quiere entrar a la plataforma como estudiante.',
                'url' => route('admin.pre-registers.show', $preRegister),
            ]);
        }

        return redirect()
            ->route('public.pre-register.create')
            ->with('success', 'Tu solicitud fue enviada correctamente. Un administrador revisará tu información.');
    }
}