<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Mostrar las notificaciones del usuario autenticado.
     */
    public function index(): View
    {
        $notifications = AppNotification::with('actor')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        $unreadCount = AppNotification::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->count();

        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    /**
     * Marcar una notificación como leída.
     */
    public function markAsRead(AppNotification $notification): RedirectResponse
    {
        abort_unless((int) $notification->user_id === (int) Auth::id(), 403);

        if (is_null($notification->read_at)) {
            $notification->update([
                'read_at' => now(),
            ]);
        }

        if ($notification->url) {
            return redirect($notification->url);
        }

        return back()->with('success', 'Notificación marcada como leída.');
    }

    /**
     * Marcar todas las notificaciones del usuario como leídas.
     */
    public function markAllAsRead(): RedirectResponse
    {
        AppNotification::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return back()->with('success', 'Todas las notificaciones fueron marcadas como leídas.');
    }

    /**
     * Marcar notificaciones seleccionadas como leídas.
     */
    public function bulkMarkAsRead(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'notification_ids' => ['required', 'array'],
            'notification_ids.*' => ['integer', 'exists:app_notifications,id'],
        ], [
            'notification_ids.required' => 'Selecciona al menos una notificación.',
            'notification_ids.array' => 'La selección de notificaciones no es válida.',
            'notification_ids.*.exists' => 'Una de las notificaciones seleccionadas no existe.',
        ]);

        AppNotification::where('user_id', Auth::id())
            ->whereIn('id', $validated['notification_ids'])
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return back()->with('success', 'Las notificaciones seleccionadas fueron marcadas como leídas.');
    }

    /**
     * Eliminar una notificación del usuario.
     */
    public function destroy(AppNotification $notification): RedirectResponse
    {
        abort_unless((int) $notification->user_id === (int) Auth::id(), 403);

        $notification->delete();

        return back()->with('success', 'Notificación eliminada correctamente.');
    }

    /**
     * Eliminar notificaciones seleccionadas del usuario.
     */
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'notification_ids' => ['required', 'array'],
            'notification_ids.*' => ['integer', 'exists:app_notifications,id'],
        ], [
            'notification_ids.required' => 'Selecciona al menos una notificación.',
            'notification_ids.array' => 'La selección de notificaciones no es válida.',
            'notification_ids.*.exists' => 'Una de las notificaciones seleccionadas no existe.',
        ]);

        AppNotification::where('user_id', Auth::id())
            ->whereIn('id', $validated['notification_ids'])
            ->delete();

        return back()->with('success', 'Las notificaciones seleccionadas fueron eliminadas correctamente.');
    }

    /**
     * Eliminar todas las notificaciones del usuario.
     */
    public function destroyAll(): RedirectResponse
    {
        AppNotification::where('user_id', Auth::id())
            ->delete();

        return back()->with('success', 'Todas tus notificaciones fueron eliminadas correctamente.');
    }
}