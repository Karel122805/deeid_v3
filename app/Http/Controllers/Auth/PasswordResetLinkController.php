<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class PasswordResetLinkController extends Controller
{
    /**
     * Mostrar la vista para solicitar el enlace de recuperación.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Enviar el enlace de recuperación de contraseña.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Escribe tu correo electrónico.',
            'email.email' => 'Escribe un correo electrónico válido.',
        ]);

        try {
            $status = Password::sendResetLink(
                $request->only('email')
            );

            if ($status === Password::RESET_LINK_SENT) {
                return redirect()
                    ->route('password.request')
                    ->with('status', 'Correo enviado. Si el correo está registrado en DEEI V3, se envió un enlace para restablecer la contraseña. Revisa también spam o correo no deseado.')
                    ->with('cooldown_seconds', 120)
                    ->with('clear_email', true);
            }

            if ($status === Password::RESET_THROTTLED) {
                return redirect()
                    ->route('password.request')
                    ->withInput($request->only('email'))
                    ->with('error', 'Ya se envió un enlace recientemente. Por seguridad, espera 2 minutos antes de solicitar otro correo.')
                    ->with('cooldown_seconds', 120);
            }

            return redirect()
                ->route('password.request')
                ->withInput($request->only('email'))
                ->with('error', 'No pudimos enviar el enlace. Verifica que el correo esté registrado o intenta de nuevo.');
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('password.request')
                ->withInput($request->only('email'))
                ->with('error', 'No se pudo enviar el correo de recuperación. Revisa la configuración SMTP de Gmail e intenta nuevamente.');
        }
    }
}