<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Forum;
use App\Models\ForumComment;
use App\Models\ForumCommentReaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ForumController extends Controller
{
    /**
     * Mostrar todos los foros registrados.
     */
    public function index(): View
    {
        $forums = Forum::with([
                'course',
                'lesson',
                'user.role',
                'comments',
            ])
            ->latest()
            ->paginate(10);

        return view('admin.forums.index', compact('forums'));
    }

    /**
     * Mostrar detalle de un foro.
     */
    public function show(Forum $forum): View
    {
        $forum->load([
            'course',
            'lesson',
            'user.role',
            'comments.user.role',
            'comments.reactions.user',
            'comments.replies.user.role',
            'comments.replies.reactions.user',
        ]);

        return view('admin.forums.show', compact('forum'));
    }

    /**
     * Eliminar un foro.
     */
    public function destroy(Forum $forum): RedirectResponse
    {
        $forum->delete();

        return redirect()
            ->route('admin.forums.index')
            ->with('success', 'Foro eliminado correctamente.');
    }

    /**
     * Eliminar un comentario o respuesta desde administración.
     */
    public function destroyComment(ForumComment $comment): RedirectResponse
    {
        $comment->load([
            'user.role',
            'forum',
            'forum.course',
        ]);

        $isReply = ! is_null($comment->parent_id);

        /*
        |--------------------------------------------------------------------------
        | Notificar al dueño del comentario o respuesta actual
        |--------------------------------------------------------------------------
        */
        $this->notifyCommentDeletedByAdmin($comment);

        /*
        |--------------------------------------------------------------------------
        | Si el administrador elimina un comentario principal,
        | también eliminamos sus respuestas, sus reacciones
        | y notificamos a cada dueño de respuesta.
        |--------------------------------------------------------------------------
        */
        if (! $isReply) {
            $replies = ForumComment::with([
                    'user.role',
                    'forum',
                    'forum.course',
                ])
                ->where('parent_id', $comment->id)
                ->get();

            foreach ($replies as $reply) {
                $this->notifyCommentDeletedByAdmin($reply);
            }

            $replyIds = $replies->pluck('id');

            if ($replyIds->count() > 0) {
                ForumCommentReaction::whereIn('forum_comment_id', $replyIds)->delete();

                ForumComment::whereIn('id', $replyIds)->delete();
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Eliminamos las reacciones del comentario o respuesta actual.
        |--------------------------------------------------------------------------
        */
        ForumCommentReaction::where('forum_comment_id', $comment->id)->delete();

        /*
        |--------------------------------------------------------------------------
        | Eliminamos el comentario o respuesta actual.
        |--------------------------------------------------------------------------
        */
        $comment->delete();

        return back()->with('success', $isReply
            ? 'Respuesta eliminada correctamente por el administrador.'
            : 'Comentario eliminado correctamente por el administrador.'
        );
    }

    /**
     * Crear notificación cuando el administrador elimina comentario/respuesta.
     */
    private function notifyCommentDeletedByAdmin(ForumComment $comment): void
    {
        if (! $comment->user_id) {
            return;
        }

        /*
         * Evita notificar si el administrador elimina su propio comentario.
         */
        if ((int) $comment->user_id === (int) Auth::id()) {
            return;
        }

        $forum = $comment->forum;
        $commentOwner = $comment->user;
        $commentType = $comment->parent_id ? 'respuesta' : 'comentario';

        AppNotification::create([
            'user_id' => $comment->user_id,
            'actor_id' => Auth::id(),
            'type' => 'comment_deleted',
            'title' => 'Tu ' . $commentType . ' fue eliminado',
            'message' => 'Un administrador eliminó tu ' . $commentType . ' en el foro "' . ($forum?->title ?? 'Sin título') . '".',
            'url' => $this->forumUrlForUser($commentOwner, $forum),
            'read_at' => null,
        ]);
    }

    /**
     * Generar URL del foro según el rol del usuario que recibe.
     */
    private function forumUrlForUser($user, ?Forum $forum): ?string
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