<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Forum;
use App\Models\ForumComment;
use App\Models\ForumCommentReaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForumInteractionController extends Controller
{
    /**
     * Guardar un comentario o respuesta en un foro.
     */
    public function storeComment(Request $request, Forum $forum): RedirectResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:3000'],
            'parent_id' => ['nullable', 'exists:forum_comments,id'],
        ], [
            'content.required' => 'Escribe un comentario antes de publicarlo.',
            'content.max' => 'El comentario no puede superar los 3000 caracteres.',
            'parent_id.exists' => 'El comentario al que intentas responder no existe.',
        ]);

        if (! $forum->active) {
            return back()->with('error', 'Este foro no está activo.');
        }

        $parentId = $validated['parent_id'] ?? null;
        $parentComment = null;

        if ($parentId) {
            $parentComment = ForumComment::with('user')
                ->where('id', $parentId)
                ->where('forum_id', $forum->id)
                ->whereNull('parent_id')
                ->where('active', true)
                ->first();

            if (! $parentComment) {
                return back()->with('error', 'No se puede responder a ese comentario.');
            }
        }

        $comment = ForumComment::create([
            'forum_id' => $forum->id,
            'user_id' => Auth::id(),
            'parent_id' => $parentId,
            'content' => $validated['content'],
            'active' => true,
        ]);

        $comment->load([
            'user.role',
            'forum.course.teacher.user',
            'forum.user',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Notificaciones al comentar o responder
        |--------------------------------------------------------------------------
        */

        if ($parentComment) {
            $this->notifyReplyToComment($parentComment, $comment);
        } else {
            $this->notifyNewCommentInForum($forum, $comment);
        }

        return back()->with('success', $parentId
            ? 'Respuesta publicada correctamente.'
            : 'Comentario publicado correctamente.'
        );
    }

    /**
     * Actualizar un comentario o respuesta propia.
     */
    public function updateComment(Request $request, ForumComment $comment): RedirectResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:3000'],
        ], [
            'content.required' => 'El comentario no puede quedar vacío.',
            'content.max' => 'El comentario no puede superar los 3000 caracteres.',
        ]);

        if ((int) $comment->user_id !== (int) Auth::id()) {
            return back()->with('error', 'Solo puedes editar los comentarios que tú publicaste.');
        }

        if (! $comment->active) {
            return back()->with('error', 'No puedes editar un comentario inactivo.');
        }

        if (! $comment->forum || ! $comment->forum->active) {
            return back()->with('error', 'No puedes editar comentarios de un foro inactivo.');
        }

        $comment->update([
            'content' => $validated['content'],
        ]);

        return back()->with('success', $comment->parent_id
            ? 'Respuesta actualizada correctamente.'
            : 'Comentario actualizado correctamente.'
        );
    }

    /**
     * Eliminar un comentario o respuesta propia.
     */
    public function destroyComment(ForumComment $comment): RedirectResponse
    {
        if ((int) $comment->user_id !== (int) Auth::id()) {
            return back()->with('error', 'Solo puedes eliminar los comentarios que tú publicaste.');
        }

        if (! $comment->forum || ! $comment->forum->active) {
            return back()->with('error', 'No puedes eliminar comentarios de un foro inactivo.');
        }

        $isReply = ! is_null($comment->parent_id);

        /*
         * Si el usuario elimina un comentario principal,
         * también eliminamos sus respuestas y sus reacciones.
         */
        if (! $isReply) {
            $replyIds = ForumComment::where('parent_id', $comment->id)
                ->pluck('id');

            if ($replyIds->count() > 0) {
                ForumCommentReaction::whereIn('forum_comment_id', $replyIds)->delete();

                ForumComment::whereIn('id', $replyIds)->delete();
            }
        }

        ForumCommentReaction::where('forum_comment_id', $comment->id)->delete();

        $comment->delete();

        return back()->with('success', $isReply
            ? 'Respuesta eliminada correctamente.'
            : 'Comentario eliminado correctamente.'
        );
    }

    /**
     * Reaccionar a un comentario con like o dislike.
     */
    public function react(Request $request, ForumComment $comment): RedirectResponse
    {
        $validated = $request->validate([
            'reaction' => ['required', 'in:like,dislike'],
        ], [
            'reaction.required' => 'Selecciona una reacción.',
            'reaction.in' => 'La reacción seleccionada no es válida.',
        ]);

        if (! $comment->active) {
            return back()->with('error', 'No puedes reaccionar a un comentario inactivo.');
        }

        if (! $comment->forum || ! $comment->forum->active) {
            return back()->with('error', 'No puedes reaccionar en un foro inactivo.');
        }

        $userId = Auth::id();

        $existingReaction = ForumCommentReaction::where('forum_comment_id', $comment->id)
            ->where('user_id', $userId)
            ->first();

        if ($existingReaction) {
            if ($existingReaction->reaction === $validated['reaction']) {
                $existingReaction->delete();

                return back()->with('success', 'Reacción eliminada.');
            }

            $existingReaction->update([
                'reaction' => $validated['reaction'],
            ]);

            $this->notifyReactionToComment($comment, $existingReaction);

            return back()->with('success', 'Reacción actualizada.');
        }

        $reaction = ForumCommentReaction::create([
            'forum_comment_id' => $comment->id,
            'user_id' => $userId,
            'reaction' => $validated['reaction'],
        ]);

        $this->notifyReactionToComment($comment, $reaction);

        return back()->with('success', 'Reacción guardada.');
    }

    /**
     * Notificar cuando alguien responde a un comentario.
     */
    private function notifyReplyToComment(ForumComment $parentComment, ForumComment $reply): void
    {
        $parentComment->loadMissing([
            'user.role',
            'forum.course.teacher.user',
            'forum.user',
        ]);

        $reply->loadMissing([
            'user.role',
            'forum',
        ]);

        $forum = $reply->forum;
        $actor = $reply->user;

        $actorName = $actor?->fullName() ?: $actor?->name ?: 'Alguien';
        $forumTitle = $forum?->title ?? 'Sin título';

        /*
         * Notificar al dueño del comentario principal.
         */
        $this->createNotification(
            userId: $parentComment->user_id,
            actorId: $reply->user_id,
            type: 'forum_reply',
            title: 'Respondieron a tu comentario',
            message: $actorName . ' respondió a tu comentario en el foro "' . $forumTitle . '".',
            url: $this->forumUrlForUser($parentComment->user, $forum)
        );

        /*
         * Notificar al creador del foro si no es el mismo actor.
         */
        if ($forum && $forum->user_id) {
            $this->createNotification(
                userId: $forum->user_id,
                actorId: $reply->user_id,
                type: 'forum_activity',
                title: 'Nueva respuesta en tu foro',
                message: $actorName . ' respondió un comentario en tu foro "' . $forumTitle . '".',
                url: $this->forumUrlForUser($forum->user, $forum)
            );
        }

        /*
         * Notificar al profesor del curso si existe.
         */
        $teacherUser = $forum?->course?->teacher?->user;

        if ($teacherUser) {
            $this->createNotification(
                userId: $teacherUser->id,
                actorId: $reply->user_id,
                type: 'forum_course_activity',
                title: 'Nueva respuesta en un foro de tu curso',
                message: $actorName . ' respondió en el foro "' . $forumTitle . '".',
                url: $this->forumUrlForUser($teacherUser, $forum)
            );
        }

        /*
         * Notificar a administradores.
         */
        $this->notifyAdmins(
            actorId: $reply->user_id,
            type: 'forum_reply_admin',
            title: 'Nueva respuesta en foro',
            message: $actorName . ' respondió en el foro "' . $forumTitle . '".',
            url: $forum ? route('admin.forums.show', $forum) : null
        );
    }

    /**
     * Notificar cuando alguien comenta directamente en un foro.
     */
    private function notifyNewCommentInForum(Forum $forum, ForumComment $comment): void
    {
        $forum->loadMissing([
            'user.role',
            'course.teacher.user',
        ]);

        $comment->loadMissing([
            'user.role',
        ]);

        $actor = $comment->user;
        $actorName = $actor?->fullName() ?: $actor?->name ?: 'Alguien';
        $forumTitle = $forum->title ?? 'Sin título';

        /*
         * Notificar al creador del foro.
         */
        if ($forum->user_id) {
            $this->createNotification(
                userId: $forum->user_id,
                actorId: $comment->user_id,
                type: 'forum_comment',
                title: 'Nuevo comentario en tu foro',
                message: $actorName . ' comentó en tu foro "' . $forumTitle . '".',
                url: $this->forumUrlForUser($forum->user, $forum)
            );
        }

        /*
         * Notificar al profesor del curso.
         */
        $teacherUser = $forum->course?->teacher?->user;

        if ($teacherUser) {
            $this->createNotification(
                userId: $teacherUser->id,
                actorId: $comment->user_id,
                type: 'forum_course_activity',
                title: 'Nuevo comentario en un foro de tu curso',
                message: $actorName . ' comentó en el foro "' . $forumTitle . '".',
                url: $this->forumUrlForUser($teacherUser, $forum)
            );
        }

        /*
         * Notificar a administradores.
         */
        $this->notifyAdmins(
            actorId: $comment->user_id,
            type: 'forum_comment_admin',
            title: 'Nuevo comentario en foro',
            message: $actorName . ' comentó en el foro "' . $forumTitle . '".',
            url: route('admin.forums.show', $forum)
        );
    }

    /**
     * Notificar cuando alguien reacciona a un comentario o respuesta.
     */
    private function notifyReactionToComment(ForumComment $comment, ForumCommentReaction $reaction): void
    {
        $comment->loadMissing([
            'user.role',
            'forum',
        ]);

        $reaction->loadMissing([
            'user.role',
        ]);

        $forum = $comment->forum;
        $actor = $reaction->user;

        $actorName = $actor?->fullName() ?: $actor?->name ?: 'Alguien';
        $forumTitle = $forum?->title ?? 'Sin título';

        $reactionText = $reaction->reaction === 'like'
            ? 'Me gusta'
            : 'No me gusta';

        $commentType = $comment->parent_id
            ? 'respuesta'
            : 'comentario';

        $this->createNotification(
            userId: $comment->user_id,
            actorId: $reaction->user_id,
            type: 'comment_reaction',
            title: 'Reaccionaron a tu ' . $commentType,
            message: $actorName . ' reaccionó con "' . $reactionText . '" a tu ' . $commentType . ' en el foro "' . $forumTitle . '".',
            url: $this->forumUrlForUser($comment->user, $forum)
        );
    }

    /**
     * Crear notificación evitando notificarse a uno mismo.
     */
    private function createNotification(
        ?int $userId,
        ?int $actorId,
        string $type,
        string $title,
        ?string $message = null,
        ?string $url = null
    ): void {
        if (! $userId) {
            return;
        }

        if ($actorId && (int) $userId === (int) $actorId) {
            return;
        }

        AppNotification::create([
            'user_id' => $userId,
            'actor_id' => $actorId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'url' => $url,
            'read_at' => null,
        ]);
    }

    /**
     * Notificar a todos los administradores.
     */
    private function notifyAdmins(
        ?int $actorId,
        string $type,
        string $title,
        ?string $message = null,
        ?string $url = null
    ): void {
        $admins = User::whereHas('role', function ($query) {
                $query->where('slug', 'admin');
            })
            ->get();

        foreach ($admins as $admin) {
            $this->createNotification(
                userId: $admin->id,
                actorId: $actorId,
                type: $type,
                title: $title,
                message: $message,
                url: $url
            );
        }
    }

    /**
     * Generar URL del foro según el rol del usuario que recibe.
     */
    private function forumUrlForUser(?User $user, ?Forum $forum): ?string
    {
        if (! $user || ! $forum) {
            return null;
        }

        if ($user->isAdmin()) {
            return route('admin.forums.show', $forum);
        }

        if ($user->isTeacher()) {
            return route('teacher.forums.show', $forum);
        }

        if ($user->isStudent()) {
            return route('student.forums.show', $forum);
        }

        return null;
    }
}