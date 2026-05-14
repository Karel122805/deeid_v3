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

                    $replyComments = $forum->comments
                        ? $forum->comments->whereNotNull('parent_id')
                        : collect();

                    $totalReactions = $forum->comments
                        ? $forum->comments->sum(function ($comment) {
                            return $comment->reactions ? $comment->reactions->count() : 0;
                        })
                        : 0;

                    $forumUserImage = $forum->user?->image;
                @endphp

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17 8h2a2 2 0 012 2v8a2 2 0 01-2 2h-7l-4 4v-4H5a2 2 0 01-2-2v-8a2 2 0 012-2h2m2-6h8a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4v-4H9a2 2 0 01-2-2V4a2 2 0 012-2z" />
                        </svg>

                        Detalle de foro
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Foro #{{ $forum->id }}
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

                                {{-- Información del foro --}}
                                <div class="lg:col-span-2">
                                    <p class="text-sm font-black uppercase tracking-[0.20em] text-white/80">
                                        DEEI V3
                                    </p>

                                    <h2 class="mt-3 text-3xl sm:text-4xl font-black leading-tight">
                                        {{ $forum->title ?? 'Sin título' }}
                                    </h2>

                                    <p class="mt-3 text-sm text-white/75 break-all">
                                        {{ $forum->slug ?? 'Sin slug' }}
                                    </p>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-7">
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
                                                {{ $mainComments->count() }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Autor con foto mejorada --}}
                                <div class="lg:col-span-1">
                                    <div class="h-full rounded-3xl bg-white/10 border border-white/20 p-4 shadow-xl shadow-purple-950/20">
                                        <div class="h-full min-h-[300px] rounded-3xl bg-white/10 border border-white/20 flex flex-col items-center justify-center text-center px-5 py-6">

                                            @if ($forumUserImage)
                                                <div class="relative w-40 h-40 sm:w-48 sm:h-48 rounded-[2rem] overflow-hidden border-4 border-white/25 bg-white/10 shadow-2xl shadow-purple-950/30">
                                                    <img src="{{ asset('storage/' . $forumUserImage) }}"
                                                         alt="Foto de {{ $forum->user?->name }}"
                                                         class="absolute inset-0 w-full h-full object-cover">
                                                </div>
                                            @else
                                                <div class="w-40 h-40 sm:w-48 sm:h-48 rounded-[2rem] bg-white/15 border-4 border-white/25 flex items-center justify-center shadow-2xl shadow-purple-950/30">
                                                    <span class="text-6xl font-black text-white">
                                                        {{ strtoupper(mb_substr($forum->user?->name ?? 'U', 0, 1)) }}
                                                    </span>
                                                </div>
                                            @endif

                                            <div class="mt-5">
                                                <p class="text-lg font-black text-white leading-tight">
                                                    {{ $forum->user?->name ?? 'Usuario no disponible' }}
                                                    {{ $forum->user?->last_name ?? '' }}
                                                </p>

                                                <p class="mt-2 text-sm text-white/75">
                                                    {{ $forum->user?->role?->name ?? 'Sin rol' }}
                                                </p>
                                            </div>

                                            <div class="mt-5">
                                                @if ($forum->active)
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                        Foro activo
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                        Foro inactivo
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Información principal --}}
                    <div class="p-7 sm:p-8">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#F1E3FA] text-[#692C93] text-sm font-black mb-5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>

                            Publicación principal
                        </div>

                        <h3 class="text-3xl font-black text-gray-900">
                            {{ $forum->title ?? 'Sin título' }}
                        </h3>

                        <div class="mt-5 rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                            <p class="text-base text-gray-800 leading-relaxed whitespace-pre-line">
                                {{ $forum->content ?? 'Este foro no tiene contenido.' }}
                            </p>
                        </div>

                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('admin.forums.index') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver a foros
                            </a>

                            @if ($forum->course)
                                <a href="{{ route('admin.courses.show', $forum->course) }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                    Ver curso
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Métricas --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="bg-white rounded-3xl border border-blue-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-blue-700">
                            Comentarios principales
                        </p>

                        <p class="text-4xl font-black text-blue-800 mt-2">
                            {{ $mainComments->count() }}
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-purple-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-[#692C93]">
                            Respuestas
                        </p>

                        <p class="text-4xl font-black text-[#692C93] mt-2">
                            {{ $replyComments->count() }}
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-emerald-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M14 9l-3 3m0 0l-3-3m3 3V4m0 16a9 9 0 100-18 9 9 0 000 18z" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-emerald-700">
                            Reacciones
                        </p>

                        <p class="text-4xl font-black text-emerald-800 mt-2">
                            {{ $totalReactions }}
                        </p>
                    </div>
                </div>

                {{-- Contenido principal --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                    {{-- Columna principal --}}
                    <div class="lg:col-span-2 space-y-6">

                        {{-- Formulario para comentar --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-emerald-500"></div>

                            <div class="p-6 sm:p-8">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 4v16m8-8H4" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-emerald-700 uppercase tracking-[0.20em]">
                                            Participación
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Agregar comentario
                                        </h3>
                                    </div>
                                </div>

                                <form action="{{ route('forums.comments.store', $forum) }}" method="POST" class="space-y-4">
                                    @csrf

                                    <textarea name="content"
                                              rows="4"
                                              class="w-full rounded-3xl border-[#E3C8F2] bg-[#FDFBFF] px-5 py-4 text-sm text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                              placeholder="Escribe tu comentario..."
                                              required>{{ old('content') }}</textarea>

                                    @error('content')
                                        <p class="text-sm font-semibold text-rose-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                    <div class="flex justify-end">
                                        <button type="submit"
                                                class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-emerald-600 text-white text-sm font-black hover:bg-emerald-700 transition">
                                            Publicar comentario
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        {{-- Comentarios --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6 sm:p-8">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                            </svg>
                                        </div>

                                        <div>
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                                Comunidad
                                            </p>

                                            <h3 class="text-xl font-black text-gray-900">
                                                Comentarios
                                            </h3>

                                            <p class="text-sm text-gray-600 mt-1">
                                                Como administrador puedes eliminar comentarios o respuestas inapropiadas.
                                            </p>
                                        </div>
                                    </div>

                                    <span class="inline-flex items-center px-4 py-2 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                        {{ $mainComments->count() }} comentarios
                                    </span>
                                </div>

                                @if ($mainComments->count() > 0)
                                    <div class="space-y-5">
                                        @foreach ($mainComments as $comment)
                                            @php
                                                $commentUserImage = $comment->user?->image;

                                                $likes = $comment->reactions
                                                    ? $comment->reactions->where('reaction', 'like')->count()
                                                    : 0;

                                                $dislikes = $comment->reactions
                                                    ? $comment->reactions->where('reaction', 'dislike')->count()
                                                    : 0;

                                                $replies = $comment->replies ?? collect();
                                            @endphp

                                            <div class="rounded-3xl border border-[#E8D8F2] bg-[#FDFBFF] p-5">
                                                <div class="flex items-start gap-4">
                                                    <div class="shrink-0">
                                                        @if ($commentUserImage)
                                                            <img src="{{ asset('storage/' . $commentUserImage) }}"
                                                                 alt="Foto de {{ $comment->user?->name }}"
                                                                 class="w-12 h-12 rounded-2xl object-cover border border-[#E8D8F2]">
                                                        @else
                                                            <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] border border-[#E8D8F2] flex items-center justify-center text-[#692C93] font-black">
                                                                {{ strtoupper(mb_substr($comment->user?->name ?? 'U', 0, 1)) }}
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <div class="flex-1 min-w-0">
                                                        <div class="flex flex-col xl:flex-row xl:items-start xl:justify-between gap-3">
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

                                                                    @if ($comment->updated_at && $comment->updated_at->gt($comment->created_at))
                                                                        · Editado
                                                                    @endif
                                                                </p>
                                                            </div>

                                                            <div class="flex flex-wrap items-center gap-2">
                                                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-black">
                                                                    Me gusta: {{ $likes }}
                                                                </span>

                                                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-xs font-black">
                                                                    No me gusta: {{ $dislikes }}
                                                                </span>

                                                                <form action="{{ route('admin.forum-comments.destroy', $comment) }}"
                                                                      method="POST"
                                                                      onsubmit="return confirm('¿Seguro que deseas eliminar este comentario? Si tiene respuestas, también se eliminarán.');">
                                                                    @csrf
                                                                    @method('DELETE')

                                                                    <button type="submit"
                                                                            class="inline-flex items-center px-3 py-1 rounded-full bg-gray-900 text-white text-xs font-black hover:bg-black transition">
                                                                        Eliminar
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>

                                                        <p class="mt-4 text-gray-800 leading-relaxed whitespace-pre-line">
                                                            {{ $comment->content ?? 'Comentario sin contenido.' }}
                                                        </p>

                                                        {{-- Formulario respuesta --}}
                                                        <div class="mt-5 rounded-3xl bg-white border border-[#E8D8F2] p-4">
                                                            <form action="{{ route('forums.comments.store', $forum) }}" method="POST" class="space-y-3">
                                                                @csrf

                                                                <input type="hidden" name="parent_id" value="{{ $comment->id }}">

                                                                <textarea name="content"
                                                                          rows="2"
                                                                          class="w-full rounded-2xl border-[#E3C8F2] bg-[#FDFBFF] px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                                                          placeholder="Responder a este comentario..."
                                                                          required></textarea>

                                                                <div class="flex justify-end">
                                                                    <button type="submit"
                                                                            class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                                        Responder
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>

                                                        {{-- Respuestas --}}
                                                        @if ($replies->count() > 0)
                                                            <div class="mt-5 space-y-3 border-l-4 border-[#D8BFE8] pl-4">
                                                                @foreach ($replies as $reply)
                                                                    @php
                                                                        $replyUserImage = $reply->user?->image;

                                                                        $replyLikes = $reply->reactions
                                                                            ? $reply->reactions->where('reaction', 'like')->count()
                                                                            : 0;

                                                                        $replyDislikes = $reply->reactions
                                                                            ? $reply->reactions->where('reaction', 'dislike')->count()
                                                                            : 0;
                                                                    @endphp

                                                                    <div class="rounded-3xl bg-white border border-[#E8D8F2] p-4">
                                                                        <div class="flex items-start gap-3">
                                                                            <div class="shrink-0">
                                                                                @if ($replyUserImage)
                                                                                    <img src="{{ asset('storage/' . $replyUserImage) }}"
                                                                                         alt="Foto de {{ $reply->user?->name }}"
                                                                                         class="w-10 h-10 rounded-2xl object-cover border border-[#E8D8F2]">
                                                                                @else
                                                                                    <div class="w-10 h-10 rounded-2xl bg-[#F1E3FA] border border-[#E8D8F2] flex items-center justify-center text-[#692C93] text-sm font-black">
                                                                                        {{ strtoupper(mb_substr($reply->user?->name ?? 'U', 0, 1)) }}
                                                                                    </div>
                                                                                @endif
                                                                            </div>

                                                                            <div class="flex-1 min-w-0">
                                                                                <div class="flex flex-col xl:flex-row xl:items-start xl:justify-between gap-3">
                                                                                    <div>
                                                                                        <p class="text-sm font-black text-gray-900">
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

                                                                                            @if ($reply->updated_at && $reply->updated_at->gt($reply->created_at))
                                                                                                · Editado
                                                                                            @endif
                                                                                        </p>
                                                                                    </div>

                                                                                    <div class="flex flex-wrap items-center gap-2">
                                                                                        <span class="inline-flex items-center px-2 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-black">
                                                                                            Me gusta: {{ $replyLikes }}
                                                                                        </span>

                                                                                        <span class="inline-flex items-center px-2 py-1 rounded-full bg-rose-100 text-rose-700 text-xs font-black">
                                                                                            No me gusta: {{ $replyDislikes }}
                                                                                        </span>

                                                                                        <form action="{{ route('admin.forum-comments.destroy', $reply) }}"
                                                                                              method="POST"
                                                                                              onsubmit="return confirm('¿Seguro que deseas eliminar esta respuesta?');">
                                                                                            @csrf
                                                                                            @method('DELETE')

                                                                                            <button type="submit"
                                                                                                    class="inline-flex items-center px-2 py-1 rounded-full bg-gray-900 text-white text-xs font-black hover:bg-black transition">
                                                                                                Eliminar
                                                                                            </button>
                                                                                        </form>
                                                                                    </div>
                                                                                </div>

                                                                                <p class="mt-3 text-sm text-gray-800 leading-relaxed whitespace-pre-line">
                                                                                    {{ $reply->content ?? 'Respuesta sin contenido.' }}
                                                                                </p>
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
                                    <div class="rounded-3xl border border-dashed border-[#D8BFE8] bg-[#FDFBFF] p-8 text-center">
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

                                        <p class="text-sm text-gray-500 mt-2">
                                            Este foro todavía no tiene participación.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Panel lateral --}}
                    <div class="space-y-6">

                        {{-- Resumen --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <h3 class="text-xl font-black text-gray-900 mb-5">
                                    Resumen
                                </h3>

                                <div class="space-y-4">
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Curso
                                        </p>

                                        <p class="mt-2 text-sm font-bold text-gray-900">
                                            {{ $forum->course?->name ?? 'Sin curso' }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Lección
                                        </p>

                                        <p class="mt-2 text-sm font-bold text-gray-900">
                                            {{ $forum->lesson?->title ?? 'Foro general del curso' }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Estado
                                        </p>

                                        <div class="mt-2">
                                            @if ($forum->active)
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                    Activo
                                                </span>
                                            @else
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                    Inactivo
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="rounded-3xl bg-blue-50 border border-blue-200 p-4 text-center">
                                            <p class="text-3xl font-black text-blue-700">
                                                {{ $mainComments->count() }}
                                            </p>

                                            <p class="text-xs font-bold text-blue-700 mt-1">
                                                Comentarios
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-[#F1E3FA] border border-[#E8D8F2] p-4 text-center">
                                            <p class="text-3xl font-black text-[#692C93]">
                                                {{ $replyComments->count() }}
                                            </p>

                                            <p class="text-xs font-bold text-[#692C93] mt-1">
                                                Respuestas
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Publicado por --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-blue-500"></div>

                            <div class="p-6">
                                <h3 class="text-xl font-black text-gray-900 mb-5">
                                    Publicado por
                                </h3>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5 text-center">
                                    @if ($forumUserImage)
                                        <div class="mx-auto w-32 h-32 rounded-[1.75rem] overflow-hidden border-4 border-white shadow-lg bg-white">
                                            <img src="{{ asset('storage/' . $forumUserImage) }}"
                                                 alt="Foto de {{ $forum->user?->name }}"
                                                 class="w-full h-full object-cover">
                                        </div>
                                    @else
                                        <div class="mx-auto w-32 h-32 rounded-[1.75rem] bg-[#F1E3FA] border border-[#E8D8F2] flex items-center justify-center text-[#692C93] shadow-lg">
                                            <span class="text-5xl font-black">
                                                {{ strtoupper(mb_substr($forum->user?->name ?? 'U', 0, 1)) }}
                                            </span>
                                        </div>
                                    @endif

                                    <p class="mt-4 text-base font-black text-gray-900">
                                        {{ $forum->user?->name ?? 'Usuario no disponible' }}
                                        {{ $forum->user?->last_name ?? '' }}
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $forum->user?->role?->name ?? 'Sin rol' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Fechas --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-amber-500"></div>

                            <div class="p-6">
                                <h3 class="text-xl font-black text-gray-900 mb-5">
                                    Fechas
                                </h3>

                                <div class="space-y-4">
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Creado
                                        </p>

                                        <p class="mt-2 text-sm text-gray-800">
                                            @if ($forum->created_at)
                                                <span data-local-datetime="{{ $forum->created_at->toIso8601String() }}">
                                                    {{ $forum->created_at->format('d/m/Y H:i') }}
                                                </span>
                                            @else
                                                Sin fecha
                                            @endif
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Última actualización
                                        </p>

                                        <p class="mt-2 text-sm text-gray-800">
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

                        {{-- Acciones rápidas --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <h3 class="text-xl font-black text-gray-900 mb-5">
                                    Acciones rápidas
                                </h3>

                                <div class="space-y-3">
                                    <a href="{{ route('admin.forums.index') }}"
                                       class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                        Volver a foros
                                    </a>

                                    @if ($forum->course)
                                        <a href="{{ route('admin.courses.show', $forum->course) }}"
                                           class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                            Ver curso
                                        </a>
                                    @endif

                                    <form action="{{ route('admin.forums.destroy', $forum) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este foro? Esta acción no se puede deshacer.');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                            Eliminar foro
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>