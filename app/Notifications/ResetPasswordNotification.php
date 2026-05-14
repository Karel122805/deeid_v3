<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    /**
     * Crear el mensaje de correo en español.
     */
    public function toMail($notifiable): MailMessage
    {
        $resetUrl = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject('Restablecer contraseña | DEEI')
            ->greeting('Hola, ' . ($notifiable->name ?? 'usuario') . '.')
            ->line('Recibimos una solicitud para restablecer la contraseña de tu cuenta en DEEI.')
            ->action('Restablecer contraseña', $resetUrl)
            ->line('Este enlace de recuperación expirará en 60 minutos.')
            ->line('Si no solicitaste restablecer tu contraseña, puedes ignorar este correo.')
            ->salutation('Saludos, DEEI');
    }
}