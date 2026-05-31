<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\PrivateConversation;
use App\Models\PrivateMessage;
use App\Models\PrivateMessageBlock;
use App\Models\PrivateMessageReaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PrivateConversationController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $conversations = PrivateConversation::with([
                'users.role',
                'latestMessage.sender',
            ])
            ->whereHas('users', fn ($query) => $query->where('users.id', $user->id))
            ->latest('last_message_at')
            ->paginate(10);

        return view('messages.index', compact('conversations'));
    }

    public function create(): View
    {
        $authUser = Auth::user();

        $blockedByMeIds = $authUser->blockedUsers()->pluck('users.id')->toArray();
        $usersWhoBlockedMeIds = $authUser->blockedByUsers()->pluck('users.id')->toArray();

        $users = User::with('role')
            ->where('id', '!=', $authUser->id)
            ->where('confirmed', true)
            ->whereNotIn('id', $blockedByMeIds)
            ->whereNotIn('id', $usersWhoBlockedMeIds)
            ->orderBy('name')
            ->orderBy('last_name')
            ->get();

        return view('messages.create', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'receiver_id' => ['required', 'integer', 'exists:users,id'],
            'body' => ['required', 'string', 'max:3000'],
        ]);

        $sender = Auth::user();
        $receiver = User::findOrFail($validated['receiver_id']);

        abort_if($sender->id === $receiver->id, 422, 'No puedes enviarte mensajes a ti mismo.');

        if ($this->isBlockedBetween($sender, $receiver)) {
            return back()->with('error', 'No puedes enviar mensajes a este usuario.');
        }

        $conversation = PrivateConversation::create([
            'created_by' => $sender->id,
            'last_message_at' => now(),
            'status' => 'pending',
        ]);

        $conversation->users()->attach([
            $sender->id => ['last_read_at' => now()],
            $receiver->id => ['last_read_at' => null],
        ]);

        PrivateMessage::create([
            'private_conversation_id' => $conversation->id,
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'body' => $validated['body'],
        ]);

        $this->notify(
            $receiver,
            $sender,
            'message_request',
            'Solicitud de mensaje privado',
            $sender->fullName() . ' te envió una solicitud de mensaje.',
            route('messages.show', $conversation)
        );

        return redirect()->route('messages.show', $conversation)
            ->with('success', 'Solicitud de mensaje enviada correctamente.');
    }

    public function show(PrivateConversation $message): View
    {
        $conversation = $message;

        $this->authorizeParticipant($conversation);

        $conversation->load([
            'users.role',
            'messages.sender.role',
            'messages.receiver.role',
            'messages.reactions.user',
        ]);

        if ($conversation->isAccepted()) {
            PrivateMessage::where('private_conversation_id', $conversation->id)
                ->where('receiver_id', Auth::id())
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            $conversation->users()->updateExistingPivot(Auth::id(), [
                'last_read_at' => now(),
            ]);
        }

        return view('messages.show', compact('conversation'));
    }

    public function reply(Request $request, PrivateConversation $message): RedirectResponse
    {
        $conversation = $message;

        $this->authorizeParticipant($conversation);

        if (! $conversation->isAccepted()) {
            return back()->with('error', 'Primero debe aceptarse la solicitud para poder responder.');
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:3000'],
        ]);

        $sender = Auth::user();

        $receiver = $conversation->users()
            ->where('users.id', '!=', $sender->id)
            ->firstOrFail();

        if ($this->isBlockedBetween($sender, $receiver)) {
            return back()->with('error', 'No puedes responder esta conversación.');
        }

        PrivateMessage::create([
            'private_conversation_id' => $conversation->id,
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'body' => $validated['body'],
        ]);

        $conversation->update(['last_message_at' => now()]);

        $conversation->users()->updateExistingPivot($sender->id, ['last_read_at' => now()]);
        $conversation->users()->updateExistingPivot($receiver->id, ['last_read_at' => null]);

        $this->notify(
            $receiver,
            $sender,
            'private_message',
            'Nuevo mensaje privado',
            'Tienes un mensaje nuevo de ' . $sender->fullName() . '.',
            route('messages.show', $conversation)
        );

        return redirect()->route('messages.show', $conversation)
            ->with('success', 'Mensaje enviado correctamente.');
    }

    public function accept(PrivateConversation $message): RedirectResponse
    {
        $conversation = $message;

        $this->authorizeParticipant($conversation);

        if ((int) $conversation->created_by === (int) Auth::id()) {
            return back()->with('error', 'No puedes aceptar tu propia solicitud.');
        }

        $conversation->update([
            'status' => 'accepted',
            'status_changed_by' => Auth::id(),
            'status_changed_at' => now(),
        ]);

        return redirect()->route('messages.show', $conversation)
            ->with('success', 'Solicitud aceptada. Ya puedes responder el mensaje.');
    }

    public function reject(PrivateConversation $message): RedirectResponse
    {
        $conversation = $message;

        $this->authorizeParticipant($conversation);

        if ((int) $conversation->created_by === (int) Auth::id()) {
            return back()->with('error', 'No puedes rechazar tu propia solicitud.');
        }

        $sender = User::find($conversation->created_by);
        $receiver = Auth::user();

        $conversation->update([
            'status' => 'rejected',
            'status_changed_by' => $receiver->id,
            'status_changed_at' => now(),
        ]);

        if ($sender) {
            $this->notify(
                $sender,
                $receiver,
                'message_rejected',
                'Mensaje rechazado',
                $receiver->fullName() . ' rechazó tu solicitud de mensaje.',
                route('messages.index')
            );
        }

        return redirect()->route('messages.index')
            ->with('success', 'Solicitud rechazada correctamente.');
    }

    public function block(PrivateConversation $message): RedirectResponse
    {
        $conversation = $message;

        $this->authorizeParticipant($conversation);

        $authUser = Auth::user();

        $otherUser = $conversation->users()
            ->where('users.id', '!=', $authUser->id)
            ->firstOrFail();

        PrivateMessageBlock::firstOrCreate([
            'blocker_id' => $authUser->id,
            'blocked_id' => $otherUser->id,
        ]);

        $conversation->update([
            'status' => 'rejected',
            'status_changed_by' => $authUser->id,
            'status_changed_at' => now(),
        ]);

        return redirect()->route('messages.index')
            ->with('success', 'Usuario bloqueado correctamente.');
    }

    public function blocked(): View
    {
        $blockedUsers = Auth::user()
            ->blockedUsers()
            ->with('role')
            ->orderBy('name')
            ->get();

        return view('messages.blocked', compact('blockedUsers'));
    }

    public function unblock(User $user): RedirectResponse
    {
        PrivateMessageBlock::where('blocker_id', Auth::id())
            ->where('blocked_id', $user->id)
            ->delete();

        return back()->with('success', 'Usuario desbloqueado correctamente.');
    }

    public function updateMessage(Request $request, PrivateMessage $privateMessage): RedirectResponse
    {
        abort_unless((int) $privateMessage->sender_id === (int) Auth::id(), 403);

        if (! $privateMessage->canBeEdited()) {
            return back()->with('error', 'Este mensaje ya no se puede editar porque pasó más de 1 hora.');
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:3000'],
        ]);

        $privateMessage->update([
            'body' => $validated['body'],
            'edited_at' => now(),
        ]);

        return back()->with('success', 'Mensaje editado correctamente.');
    }

    public function destroyMessage(PrivateMessage $privateMessage): RedirectResponse
    {
        abort_unless(
            (int) $privateMessage->sender_id === (int) Auth::id()
            || (int) $privateMessage->receiver_id === (int) Auth::id(),
            403
        );

        $privateMessage->delete();

        return back()->with('success', 'Mensaje eliminado correctamente.');
    }

    public function clearConversation(PrivateConversation $message): RedirectResponse
    {
        $conversation = $message;

        $this->authorizeParticipant($conversation);

        PrivateMessage::where('private_conversation_id', $conversation->id)
            ->delete();

        return redirect()
            ->route('messages.index')
            ->with('success', 'Conversación eliminada correctamente.');
    }

    public function destroySelectedMessages(Request $request, PrivateConversation $message): RedirectResponse
    {
        $conversation = $message;

        $this->authorizeParticipant($conversation);

        $validated = $request->validate([
            'message_ids' => ['required', 'array'],
            'message_ids.*' => ['integer', 'exists:private_messages,id'],
        ], [
            'message_ids.required' => 'Selecciona al menos un mensaje para eliminar.',
            'message_ids.array' => 'La selección de mensajes no es válida.',
        ]);

        $deletedCount = PrivateMessage::where('private_conversation_id', $conversation->id)
            ->whereIn('id', $validated['message_ids'])
            ->where(function ($query) {
                $query->where('sender_id', Auth::id())
                    ->orWhere('receiver_id', Auth::id());
            })
            ->delete();

        if ($deletedCount === 0) {
            return back()->with('error', 'No se pudo eliminar ningún mensaje seleccionado.');
        }

        return back()->with('success', 'Los mensajes seleccionados fueron eliminados correctamente.');
    }

    public function react(Request $request, PrivateMessage $privateMessage): RedirectResponse
    {
        $validated = $request->validate([
            'reaction' => ['required', 'string', 'max:20'],
        ]);

        $allowed = ['👍', '❤️', '😂', '😮', '😢', '🙏'];

        if (! in_array($validated['reaction'], $allowed, true)) {
            return back()->with('error', 'Reacción no válida.');
        }

        $conversation = $privateMessage->conversation;

        $this->authorizeParticipant($conversation);

        PrivateMessageReaction::updateOrCreate(
            [
                'private_message_id' => $privateMessage->id,
                'user_id' => Auth::id(),
            ],
            [
                'reaction' => $validated['reaction'],
            ]
        );

        return back()->with('success', 'Reacción agregada correctamente.');
    }

    private function authorizeParticipant(PrivateConversation $conversation): void
    {
        $isParticipant = $conversation->users()
            ->where('users.id', Auth::id())
            ->exists();

        abort_unless($isParticipant, 403, 'No tienes permiso para ver esta conversación.');
    }

    private function isBlockedBetween(User $sender, User $receiver): bool
    {
        return PrivateMessageBlock::where(function ($query) use ($sender, $receiver) {
                $query->where('blocker_id', $sender->id)
                    ->where('blocked_id', $receiver->id);
            })
            ->orWhere(function ($query) use ($sender, $receiver) {
                $query->where('blocker_id', $receiver->id)
                    ->where('blocked_id', $sender->id);
            })
            ->exists();
    }

    private function notify(User $user, ?User $actor, string $type, string $title, string $message, ?string $url = null): void
    {
        AppNotification::create([
            'user_id' => $user->id,
            'actor_id' => $actor?->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'url' => $url,
        ]);
    }
}