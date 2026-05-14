<x-app-layout>
    <div class="min-h-screen bg-[#F6F0FB]">
        <div class="relative overflow-hidden">

            {{-- Fondo superior --}}
            <div class="absolute inset-x-0 top-0 h-72 bg-[#692C93]"></div>

            {{-- Patrón decorativo --}}
            <div class="absolute inset-x-0 top-0 h-72 opacity-20"
                 style="background-image: radial-gradient(circle at 18px 18px, rgba(255,255,255,0.35) 2px, transparent 0); background-size: 34px 34px;">
            </div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

                {{-- Mensajes --}}
                @if (session('success'))
                    <div class="mb-6 rounded-3xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                            <p class="text-sm font-bold">
                                {{ session('success') }}
                            </p>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-3xl bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 9v2m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                </svg>
                            </div>

                            <p class="text-sm font-bold">
                                {{ session('error') }}
                            </p>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-3xl bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 shadow-sm">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 9v2m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-sm font-black mb-2">
                                    Revisa los siguientes errores:
                                </h3>

                                <ul class="list-disc list-inside text-sm space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                @php
                    $mainComments = $forum->comments
                        ? $forum->comments->whereNull('parent_id')
                        : collect();

                    $mainCommentsCount = $forum->comments
                        ? $forum->comments->whereNull('parent_id')->count()
                        : 0;

                    $repliesCount = $forum->comments
                        ? $forum->comments->whereNotNull('parent_id')->count()
                        : 0;

                    $totalCommentsCount = $forum->comments
                        ? $forum->comments->count()
                        : 0;

                    $forumUserImage = $forum->user?->image;
                    $forumUserInitial = strtoupper(substr($forum->user?->name ?? 'U', 0, 1));
                @endphp

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17 8h2a2 2 0 012 2v9a2 2 0 01-2 2H7l-4 4V10a2 2 0 012-2h2m10 0V5a2 2 0 00-2-2H9a2 2 0 00-2 2v9l4-4h4a2 2 0 002-2z" />
                        </svg>

                        Detalle del foro
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        {{ $forum->title ?? 'Foro sin título' }}
                    </h1>
                </div>

                {{-- Card principal --}}
                <div class="bg-white rounded-3xl shadow-xl border border-[#E8D8F2] overflow-hidden mb-8">

                    {{-- Parte superior morada --}}
                    <div class="relative bg-[#692C93] text-white overflow-hidden">
                        <div class="absolute inset-0 opacity-20"
                             style="background-image: radial-gradient(circle at 18px 18px, rgba(255,255,255,0.35) 2px, transparent 0); background-size: 34px 34px;">
                        </div>

                        <div class="relative p-7 sm:p-8">
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">

                                {{-- Información --}}
                                <div class="lg:col-span-2">
                                    <p class="text-sm font-black uppercase tracking-[0.20em] text-white/80">
                                        DEEI V3
                                    </p>

                                    <h2 class="mt-3 text-3xl sm:text-4xl font-black leading-tight">
                                        {{ $forum->title ?? 'Foro sin título' }}
                                    </h2>

                                    <p class="mt-3 text-sm text-white/75 leading-relaxed">
                                        Participa en la conversación, comenta, responde y reacciona a las opiniones de la comunidad.
                                    </p>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-7">
                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Estado
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $forum->active ? 'Activo' : 'Inactivo' }}
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Comentarios
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $mainCommentsCount }}
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Respuestas
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $repliesCount }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Autor --}}
                                <div class="lg:col-span-1">
                                    <div class="h-full rounded-3xl bg-white/10 border border-white/20 p-3 shadow-xl shadow-purple-950/20">
                                        <div class="h-64 lg:h-full min-h-[260px] rounded-2xl bg-white/10 border border-white/20 flex flex-col items-center justify-center text-center px-5">
                                            <div class="w-24 h-24 rounded-3xl bg-white/15 border border-white/20 flex items-center justify-center overflow-hidden mb-4">
                                                @if ($forumUserImage)
                                                    <img src="{{ asset('storage/' . $forumUserImage) }}"
                                                         alt="Foto de {{ $forum->user?->name }}"
                                                         class="w-full h-full object-cover">
                                                @else
                                                    <span class="text-3xl font-black">
                                                        {{ $forumUserInitial }}
                                                    </span>
                                                @endif
                                            </div>

                                            <p class="text-sm font-black text-white">
                                                {{ $forum->user?->name ?? 'Usuario no disponible' }}
                                                {{ $forum->user?->last_name ?? '' }}
                                            </p>

                                            <p class="mt-1 text-xs text-white/70">
                                                {{ $forum->user?->role?->name ?? 'Sin rol' }}
                                            </p>

                                            <div class="mt-5 flex flex-wrap justify-center gap-2">
                                                @if ($forum->active)
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                        Activo
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                        Inactivo
                                                    </span>
                                                @endif

                                                @if ($forum->lesson)
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                                        Lección
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                                        General
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Contenido principal --}}
                    <div class="p-7 sm:p-8">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#F1E3FA] text-[#692C93] text-sm font-black mb-5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>

                            Publicación
                        </div>

                        <h3 class="text-3xl font-black text-gray-900">
                            {{ $forum->title ?? 'Foro sin título' }}
                        </h3>

                        <div class="mt-4 flex flex-wrap gap-2">
                            @if ($forum->active)
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                    Activo
                                </span>
                            @else
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                    Inactivo
                                </span>
                            @endif

                            @if ($forum->created_at)
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                    <span data-local-datetime="{{ $forum->created_at->toIso8601String() }}">
                                        {{ $forum->created_at->format('d/m/Y H:i') }}
                                    </span>
                                </span>
                            @endif
                        </div>

                        <div class="mt-6 rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                            <p class="text-base text-gray-800 leading-relaxed whitespace-pre-line">
                                {{ $forum->content ?? 'Este foro no tiene contenido.' }}
                            </p>
                        </div>

                        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Curso
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900">
                                    {{ $forum->course?->name ?? 'Sin curso asignado' }}
                                </p>
                            </div>

                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Lección
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900">
                                    {{ $forum->lesson?->title ?? 'Foro general del curso' }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('student.forums.index') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver a foros
                            </a>

                            @if ($forum->course)
                                <a href="{{ route('student.courses.show', $forum->course) }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                    Ver curso
                                </a>

                                <a href="{{ route('student.courses.forums.index', $forum->course) }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Foros del curso
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Formulario para comentar --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2 bg-[#692C93]"></div>

                    <div class="p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 4v16m8-8H4" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.35em]">
                                    Participar
                                </p>

                                <h3 class="text-2xl font-black text-gray-900">
                                    Agregar comentario
                                </h3>
                            </div>
                        </div>

                        <form action="{{ route('forums.comments.store', $forum) }}" method="POST" class="space-y-4">
                            @csrf

                            <textarea name="content"
                                      rows="4"
                                      class="block w-full rounded-2xl border-[#E3C8F2] bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                      placeholder="Escribe tu comentario..."
                                      required>{{ old('content') }}</textarea>

                            @error('content')
                                <p class="text-sm font-semibold text-rose-600">
                                    {{ $message }}
                                </p>
                            @enderror

                            <div class="flex justify-end">
                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                    Publicar comentario
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Comentarios --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2 bg-blue-500"></div>

                    <div class="p-6 sm:p-8">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-blue-700 uppercase tracking-[0.35em]">
                                        Comunidad
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Comentarios
                                    </h3>

                                    <p class="text-sm text-gray-600 mt-1">
                                        Puedes comentar, responder, reaccionar y administrar solo tus publicaciones.
                                    </p>
                                </div>
                            </div>

                            <span class="inline-flex items-center justify-center px-4 py-2 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                {{ $mainCommentsCount }} comentarios principales
                            </span>
                        </div>

                        @if ($mainComments->count() > 0)
                            <div class="space-y-6">
                                @foreach ($mainComments as $comment)
                                    @php
                                        $commentUserImage = $comment->user?->image;
                                        $commentInitial = strtoupper(substr($comment->user?->name ?? 'U', 0, 1));

                                        $likes = $comment->reactions
                                            ? $comment->reactions->where('reaction', 'like')->count()
                                            : 0;

                                        $dislikes = $comment->reactions
                                            ? $comment->reactions->where('reaction', 'dislike')->count()
                                            : 0;

                                        $replies = $comment->replies ?? collect();
                                    @endphp

                                    <div class="rounded-3xl border border-[#E8D8F2] bg-[#FDFBFF] p-5"
                                         x-data="{ editingComment{{ $comment->id }}: false }">

                                        <div class="flex items-start gap-4">
                                            <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center overflow-hidden shrink-0">
                                                @if ($commentUserImage)
                                                    <img src="{{ asset('storage/' . $commentUserImage) }}"
                                                         alt="Foto de {{ $comment->user?->name }}"
                                                         class="w-full h-full object-cover">
                                                @else
                                                    <span class="text-sm font-black">
                                                        {{ $commentInitial }}
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="flex-1 min-w-0">
                                                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-3">
                                                    <div>
                                                        <p class="font-black text-gray-900">
                                                            {{ $comment->user?->name ?? 'Usuario no disponible' }}
                                                            {{ $comment->user?->last_name ?? '' }}
                                                        </p>

                                                        <p class="text-xs text-gray-500 mt-1">
                                                            @if ($comment->user?->role)
                                                                {{ $comment->user->role->name }} ·
                                                            @endif

                                                            @if ($comment->created_at)
                                                                <span data-local-datetime="{{ $comment->created_at->toIso8601String() }}">
                                                                    {{ $comment->created_at->format('d/m/Y H:i') }}
                                                                </span>
                                                            @else
                                                                Sin fecha
                                                            @endif

                                                            @if ($comment->updated_at && $comment->created_at && $comment->updated_at->gt($comment->created_at))
                                                                · Editado
                                                            @endif
                                                        </p>
                                                    </div>

                                                    <div class="flex flex-wrap items-center gap-2">
                                                        @if ((int) $comment->user_id === (int) auth()->id())
                                                            <button type="button"
                                                                    @click="editingComment{{ $comment->id }} = !editingComment{{ $comment->id }}"
                                                                    class="inline-flex items-center px-3 py-2 rounded-2xl bg-amber-100 text-amber-700 text-xs font-black hover:bg-amber-200 transition">
                                                                Editar
                                                            </button>

                                                            <form action="{{ route('forum-comments.destroy', $comment) }}"
                                                                  method="POST"
                                                                  onsubmit="return confirm('¿Seguro que deseas eliminar este comentario? Si tiene respuestas, también se eliminarán.');">
                                                                @csrf
                                                                @method('DELETE')

                                                                <button type="submit"
                                                                        class="inline-flex items-center px-3 py-2 rounded-2xl bg-rose-600 text-white text-xs font-black hover:bg-rose-700 transition">
                                                                    Eliminar
                                                                </button>
                                                            </form>
                                                        @endif

                                                        <form action="{{ route('forum-comments.react', $comment) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="reaction" value="like">

                                                            <button type="submit"
                                                                    class="inline-flex items-center px-3 py-2 rounded-2xl bg-emerald-100 text-emerald-700 text-xs font-black hover:bg-emerald-200 transition">
                                                                Me gusta: {{ $likes }}
                                                            </button>
                                                        </form>

                                                        <form action="{{ route('forum-comments.react', $comment) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="reaction" value="dislike">

                                                            <button type="submit"
                                                                    class="inline-flex items-center px-3 py-2 rounded-2xl bg-rose-100 text-rose-700 text-xs font-black hover:bg-rose-200 transition">
                                                                No me gusta: {{ $dislikes }}
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>

                                                <p class="mt-4 text-gray-800 leading-relaxed whitespace-pre-line">
                                                    {{ $comment->content ?? 'Comentario sin contenido.' }}
                                                </p>

                                                @if ((int) $comment->user_id === (int) auth()->id())
                                                    <div class="mt-4 rounded-3xl border border-amber-200 bg-amber-50 p-5"
                                                         x-show="editingComment{{ $comment->id }}"
                                                         x-cloak>
                                                        <h4 class="text-sm font-black text-amber-900 mb-3">
                                                            Editar mi comentario
                                                        </h4>

                                                        <form action="{{ route('forum-comments.update', $comment) }}" method="POST" class="space-y-3">
                                                            @csrf
                                                            @method('PATCH')

                                                            <textarea name="content"
                                                                      rows="3"
                                                                      class="block w-full rounded-2xl border-amber-300 bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-amber-500 focus:ring-amber-500"
                                                                      required>{{ old('content', $comment->content) }}</textarea>

                                                            <div class="flex flex-wrap justify-end gap-2">
                                                                <button type="button"
                                                                        @click="editingComment{{ $comment->id }} = false"
                                                                        class="inline-flex items-center px-4 py-2.5 rounded-2xl bg-white text-gray-700 text-xs font-black border border-gray-200 hover:bg-gray-50 transition">
                                                                    Cancelar
                                                                </button>

                                                                <button type="submit"
                                                                        class="inline-flex items-center px-4 py-2.5 rounded-2xl bg-amber-500 text-white text-xs font-black hover:bg-amber-600 transition">
                                                                    Guardar cambios
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                @endif

                                                {{-- Responder --}}
                                                <div class="mt-5 rounded-3xl bg-white border border-[#E8D8F2] p-4">
                                                    <form action="{{ route('forums.comments.store', $forum) }}" method="POST" class="space-y-3">
                                                        @csrf

                                                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">

                                                        <textarea name="content"
                                                                  rows="2"
                                                                  class="block w-full rounded-2xl border-[#E3C8F2] bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                                                  placeholder="Responder a este comentario..."
                                                                  required></textarea>

                                                        <div class="flex justify-end">
                                                            <button type="submit"
                                                                    class="inline-flex items-center px-4 py-2.5 rounded-2xl bg-blue-600 text-white text-xs font-black hover:bg-blue-700 transition">
                                                                Responder
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>

                                                {{-- Respuestas --}}
                                                @if ($replies->count() > 0)
                                                    <div class="mt-5 space-y-4 border-l-4 border-[#E3C8F2] pl-4">
                                                        @foreach ($replies as $reply)
                                                            @php
                                                                $replyUserImage = $reply->user?->image;
                                                                $replyInitial = strtoupper(substr($reply->user?->name ?? 'U', 0, 1));

                                                                $replyLikes = $reply->reactions
                                                                    ? $reply->reactions->where('reaction', 'like')->count()
                                                                    : 0;

                                                                $replyDislikes = $reply->reactions
                                                                    ? $reply->reactions->where('reaction', 'dislike')->count()
                                                                    : 0;
                                                            @endphp

                                                            <div class="rounded-3xl bg-white border border-[#E8D8F2] p-4"
                                                                 x-data="{ editingReply{{ $reply->id }}: false }">

                                                                <div class="flex items-start gap-3">
                                                                    <div class="w-10 h-10 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center overflow-hidden shrink-0">
                                                                        @if ($replyUserImage)
                                                                            <img src="{{ asset('storage/' . $replyUserImage) }}"
                                                                                 alt="Foto de {{ $reply->user?->name }}"
                                                                                 class="w-full h-full object-cover">
                                                                        @else
                                                                            <span class="text-xs font-black">
                                                                                {{ $replyInitial }}
                                                                            </span>
                                                                        @endif
                                                                    </div>

                                                                    <div class="flex-1 min-w-0">
                                                                        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-3">
                                                                            <div>
                                                                                <p class="font-black text-gray-900 text-sm">
                                                                                    {{ $reply->user?->name ?? 'Usuario no disponible' }}
                                                                                    {{ $reply->user?->last_name ?? '' }}
                                                                                </p>

                                                                                <p class="text-xs text-gray-500 mt-1">
                                                                                    @if ($reply->user?->role)
                                                                                        {{ $reply->user->role->name }} ·
                                                                                    @endif

                                                                                    @if ($reply->created_at)
                                                                                        <span data-local-datetime="{{ $reply->created_at->toIso8601String() }}">
                                                                                            {{ $reply->created_at->format('d/m/Y H:i') }}
                                                                                        </span>
                                                                                    @else
                                                                                        Sin fecha
                                                                                    @endif

                                                                                    @if ($reply->updated_at && $reply->created_at && $reply->updated_at->gt($reply->created_at))
                                                                                        · Editado
                                                                                    @endif
                                                                                </p>
                                                                            </div>

                                                                            <div class="flex flex-wrap items-center gap-2">
                                                                                @if ((int) $reply->user_id === (int) auth()->id())
                                                                                    <button type="button"
                                                                                            @click="editingReply{{ $reply->id }} = !editingReply{{ $reply->id }}"
                                                                                            class="inline-flex items-center px-3 py-2 rounded-2xl bg-amber-100 text-amber-700 text-xs font-black hover:bg-amber-200 transition">
                                                                                        Editar
                                                                                    </button>

                                                                                    <form action="{{ route('forum-comments.destroy', $reply) }}"
                                                                                          method="POST"
                                                                                          onsubmit="return confirm('¿Seguro que deseas eliminar esta respuesta?');">
                                                                                        @csrf
                                                                                        @method('DELETE')

                                                                                        <button type="submit"
                                                                                                class="inline-flex items-center px-3 py-2 rounded-2xl bg-rose-600 text-white text-xs font-black hover:bg-rose-700 transition">
                                                                                            Eliminar
                                                                                        </button>
                                                                                    </form>
                                                                                @endif

                                                                                <form action="{{ route('forum-comments.react', $reply) }}" method="POST">
                                                                                    @csrf
                                                                                    <input type="hidden" name="reaction" value="like">

                                                                                    <button type="submit"
                                                                                            class="inline-flex items-center px-3 py-2 rounded-2xl bg-emerald-100 text-emerald-700 text-xs font-black hover:bg-emerald-200 transition">
                                                                                        Me gusta: {{ $replyLikes }}
                                                                                    </button>
                                                                                </form>

                                                                                <form action="{{ route('forum-comments.react', $reply) }}" method="POST">
                                                                                    @csrf
                                                                                    <input type="hidden" name="reaction" value="dislike">

                                                                                    <button type="submit"
                                                                                            class="inline-flex items-center px-3 py-2 rounded-2xl bg-rose-100 text-rose-700 text-xs font-black hover:bg-rose-200 transition">
                                                                                        No me gusta: {{ $replyDislikes }}
                                                                                    </button>
                                                                                </form>
                                                                            </div>
                                                                        </div>

                                                                        <p class="mt-3 text-sm text-gray-800 leading-relaxed whitespace-pre-line">
                                                                            {{ $reply->content ?? 'Respuesta sin contenido.' }}
                                                                        </p>

                                                                        @if ((int) $reply->user_id === (int) auth()->id())
                                                                            <div class="mt-4 rounded-3xl border border-amber-200 bg-amber-50 p-5"
                                                                                 x-show="editingReply{{ $reply->id }}"
                                                                                 x-cloak>
                                                                                <h4 class="text-sm font-black text-amber-900 mb-3">
                                                                                    Editar mi respuesta
                                                                                </h4>

                                                                                <form action="{{ route('forum-comments.update', $reply) }}" method="POST" class="space-y-3">
                                                                                    @csrf
                                                                                    @method('PATCH')

                                                                                    <textarea name="content"
                                                                                              rows="3"
                                                                                              class="block w-full rounded-2xl border-amber-300 bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-amber-500 focus:ring-amber-500"
                                                                                              required>{{ old('content', $reply->content) }}</textarea>

                                                                                    <div class="flex flex-wrap justify-end gap-2">
                                                                                        <button type="button"
                                                                                                @click="editingReply{{ $reply->id }} = false"
                                                                                                class="inline-flex items-center px-4 py-2.5 rounded-2xl bg-white text-gray-700 text-xs font-black border border-gray-200 hover:bg-gray-50 transition">
                                                                                            Cancelar
                                                                                        </button>

                                                                                        <button type="submit"
                                                                                                class="inline-flex items-center px-4 py-2.5 rounded-2xl bg-amber-500 text-white text-xs font-black hover:bg-amber-600 transition">
                                                                                            Guardar cambios
                                                                                        </button>
                                                                                    </div>
                                                                                </form>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-3xl border border-dashed border-[#D8BFE8] bg-[#FDFBFF] p-10 text-center">
                                <div class="mx-auto w-20 h-20 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-5">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                    </svg>
                                </div>

                                <h3 class="text-xl font-black text-gray-900">
                                    Todavía no hay comentarios
                                </h3>

                                <p class="text-gray-600 mt-2">
                                    Sé el primero en participar en este foro.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Panel inferior de resumen --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                    {{-- Resumen --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-[#692C93]"></div>

                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.25em]">
                                        Resumen
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Datos del foro
                                    </h3>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Curso
                                    </p>

                                    <p class="mt-2 text-sm font-black text-gray-900">
                                        {{ $forum->course?->name ?? 'Sin curso' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Lección
                                    </p>

                                    <p class="mt-2 text-sm font-black text-gray-900">
                                        {{ $forum->lesson?->title ?? 'Foro general del curso' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Estadísticas --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-blue-500"></div>

                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 19v-6a2 2 0 012-2h2a2 2 0 012 2v6m-8 0h8m-8 0H5a2 2 0 01-2-2V7a2 2 0 012-2h2m10 14h2a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-blue-700 uppercase tracking-[0.25em]">
                                        Actividad
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Participación
                                    </h3>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="rounded-2xl bg-[#F1E3FA] border border-[#E3C8F2] p-4 text-center">
                                    <p class="text-3xl font-black text-[#692C93]">
                                        {{ $mainCommentsCount }}
                                    </p>

                                    <p class="text-xs font-bold text-[#692C93]">
                                        Comentarios
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-blue-50 border border-blue-200 p-4 text-center">
                                    <p class="text-3xl font-black text-blue-800">
                                        {{ $repliesCount }}
                                    </p>

                                    <p class="text-xs font-bold text-blue-700">
                                        Respuestas
                                    </p>
                                </div>

                                <div class="col-span-2 rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-center">
                                    <p class="text-3xl font-black text-emerald-800">
                                        {{ $totalCommentsCount }}
                                    </p>

                                    <p class="text-xs font-bold text-emerald-700">
                                        Total de interacciones
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Fechas --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-amber-500"></div>

                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M8 7V3m8 4V3M5 11h14M7 21h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-amber-700 uppercase tracking-[0.25em]">
                                        Registro
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Fechas
                                    </h3>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Creado
                                    </p>

                                    <p class="mt-2 text-sm font-black text-gray-900">
                                        @if ($forum->created_at)
                                            <span data-local-datetime="{{ $forum->created_at->toIso8601String() }}">
                                                {{ $forum->created_at->format('d/m/Y H:i') }}
                                            </span>
                                        @else
                                            Sin fecha
                                        @endif
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Última actualización
                                    </p>

                                    <p class="mt-2 text-sm font-black text-gray-900">
                                        @if ($forum->updated_at)
                                            <span data-local-datetime="{{ $forum->updated_at->toIso8601String() }}">
                                                {{ $forum->updated_at->format('d/m/Y H:i') }}
                                            </span>
                                        @else
                                            Sin fecha
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Acciones rápidas --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-10">
                    <div class="h-2 bg-[#692C93]"></div>

                    <div class="p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.35em]">
                                    Navegación
                                </p>

                                <h3 class="text-2xl font-black text-gray-900">
                                    Acciones rápidas
                                </h3>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <a href="{{ route('student.forums.index') }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver a foros
                            </a>

                            @if ($forum->course)
                                <a href="{{ route('student.courses.show', $forum->course) }}"
                                   class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                    Ver curso
                                </a>

                                <a href="{{ route('student.courses.forums.index', $forum->course) }}"
                                   class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Foros del curso
                                </a>
                            @endif

                            <a href="{{ route('student.courses.my') }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                Mis cursos
                            </a>

                            <a href="{{ route('student.dashboard') }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                Volver al panel
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>