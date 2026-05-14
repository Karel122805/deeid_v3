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
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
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

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M7 8h10M7 12h6m-6 4h8M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H9l-4 4v-4H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                        </svg>

                        Detalle del foro
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        {{ $forum->title ?? 'Foro sin título' }}
                    </h1>
                </div>

                {{-- Ficha superior tipo detalle --}}
                <div class="bg-white rounded-[2rem] shadow-xl border border-[#E8D8F2] overflow-hidden mb-8">
                    <div class="grid grid-cols-1 lg:grid-cols-5">

                        {{-- Bloque morado --}}
                        <div class="lg:col-span-2 relative min-h-[300px] bg-[#692C93] overflow-hidden">
                            <div class="absolute inset-0 opacity-20"
                                 style="background-image: radial-gradient(circle at 18px 18px, rgba(255,255,255,0.35) 2px, transparent 0); background-size: 34px 34px;">
                            </div>

                            <div class="relative h-full min-h-[300px] p-7 flex flex-col justify-between text-white">
                                <div>
                                    <div class="w-16 h-16 rounded-3xl bg-white/15 border border-white/20 flex items-center justify-center">
                                        <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.77 9.77 0 01-4-.82L3 20l1.16-3.48A7.43 7.43 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                        </svg>
                                    </div>

                                    <p class="mt-6 text-xs font-black uppercase tracking-[0.20em] text-white/75">
                                        DEEI V3
                                    </p>

                                    <h2 class="mt-2 text-2xl sm:text-3xl font-black leading-tight">
                                        Conversación del curso
                                    </h2>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div class="rounded-3xl bg-white/15 border border-white/20 p-4">
                                        <p class="text-xs text-white/70 font-bold">
                                            Comentarios
                                        </p>

                                        <p class="mt-1 text-3xl font-black">
                                            {{ $forum->comments?->whereNull('parent_id')->count() ?? 0 }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-white/15 border border-white/20 p-4">
                                        <p class="text-xs text-white/70 font-bold">
                                            Respuestas
                                        </p>

                                        <p class="mt-1 text-3xl font-black">
                                            {{ $forum->comments?->whereNotNull('parent_id')->count() ?? 0 }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Datos principales --}}
                        <div class="lg:col-span-3 p-7 sm:p-8">
                            <div class="flex flex-col xl:flex-row xl:items-start xl:justify-between gap-6">
                                <div class="flex-1">
                                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#F1E3FA] text-[#692C93] text-sm font-black mb-4">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                        </svg>

                                        Publicación principal
                                    </div>

                                    <h3 class="text-2xl sm:text-3xl font-black text-gray-900 leading-tight">
                                        {{ $forum->title ?? 'Foro sin título' }}
                                    </h3>

                                    <div class="mt-4 flex items-center gap-3">
                                        @php
                                            $forumUserImage = $forum->user?->image;
                                        @endphp

                                        @if ($forumUserImage)
                                            <img src="{{ asset('storage/' . $forumUserImage) }}"
                                                 alt="Foto de {{ $forum->user?->name }}"
                                                 class="w-12 h-12 rounded-2xl object-cover border border-[#E8D8F2]">
                                        @else
                                            <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] border border-[#E3C8F2] flex items-center justify-center text-[#692C93] font-black">
                                                {{ strtoupper(substr($forum->user?->name ?? 'U', 0, 1)) }}
                                            </div>
                                        @endif

                                        <div>
                                            <p class="text-sm font-black text-gray-900">
                                                {{ $forum->user?->name ?? 'Usuario no disponible' }}
                                                {{ $forum->user?->last_name ?? '' }}
                                            </p>

                                            <p class="text-xs text-gray-500">
                                                {{ $forum->user?->role?->name ?? 'Sin rol' }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-5 flex flex-wrap gap-2">
                                        @if ($forum->active)
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                Activo
                                            </span>
                                        @else
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                Inactivo
                                            </span>
                                        @endif

                                        <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                            {{ $forum->course?->name ?? 'Sin curso' }}
                                        </span>

                                        <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                            {{ $forum->lesson?->title ?? 'Foro general del curso' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-7 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Curso
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        {{ $forum->course?->name ?? 'Sin curso asignado' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Lección
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        {{ $forum->lesson?->title ?? 'Foro general del curso' }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-7 flex flex-wrap items-center gap-3">
                                <a href="{{ route('teacher.forums.index') }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                    Volver a foros
                                </a>

                                @if ($forum->course)
                                    <a href="{{ route('teacher.courses.show', $forum->course) }}"
                                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                        Ver curso
                                    </a>
                                @endif

                                <form action="{{ route('teacher.forums.destroy', $forum) }}"
                                      method="POST"
                                      onsubmit="return confirm('¿Seguro que deseas eliminar este foro? Esta acción no se puede deshacer.');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-rose-600 text-white text-sm font-black hover:bg-rose-700 transition">
                                        Eliminar foro
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Contenido principal --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    {{-- Columna principal --}}
                    <div class="lg:col-span-8 space-y-6">

                        {{-- Contenido del foro --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-5">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M7 8h10M7 12h6m-6 4h8M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H9l-4 4v-4H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                            Tema
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Contenido del foro
                                        </h3>
                                    </div>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                                        {{ $forum->content ?? 'Este foro no tiene contenido.' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Formulario para comentar --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#4F9F6E]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-5">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 4v16m8-8H4" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-emerald-700 uppercase tracking-[0.20em]">
                                            Participar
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
                                              class="w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                              placeholder="Escribe tu comentario..."
                                              required>{{ old('content') }}</textarea>

                                    @error('content')
                                        <p class="text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                    <div class="flex justify-end">
                                        <button type="submit"
                                                class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Publicar comentario
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        {{-- Comentarios --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M7 8h10M7 12h6m-6 4h8M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H9l-4 4v-4H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                                            </svg>
                                        </div>

                                        <div>
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                                Conversación
                                            </p>

                                            <h3 class="text-xl font-black text-gray-900">
                                                Comentarios
                                            </h3>
                                        </div>
                                    </div>

                                    <span class="inline-flex items-center px-4 py-2 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                        {{ $forum->comments?->whereNull('parent_id')->count() ?? 0 }} comentarios
                                    </span>
                                </div>

                                @php
                                    $mainComments = $forum->comments
                                        ? $forum->comments->whereNull('parent_id')
                                        : collect();
                                @endphp

                                @if ($mainComments->count() > 0)
                                    <div class="space-y-5">
                                        @foreach ($mainComments as $comment)
                                            <div class="rounded-3xl border border-[#E8D8F2] bg-[#FDFBFF] p-5"
                                                 x-data="{ editingComment{{ $comment->id }}: false }">

                                                <div class="flex items-start gap-4">
                                                    <div class="flex-shrink-0">
                                                        @php
                                                            $commentUserImage = $comment->user?->image;
                                                        @endphp

                                                        @if ($commentUserImage)
                                                            <img src="{{ asset('storage/' . $commentUserImage) }}"
                                                                 alt="Foto de {{ $comment->user?->name }}"
                                                                 class="w-12 h-12 rounded-2xl object-cover border border-[#E8D8F2]">
                                                        @else
                                                            <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] border border-[#E3C8F2] flex items-center justify-center text-[#692C93] font-black">
                                                                {{ strtoupper(substr($comment->user?->name ?? 'U', 0, 1)) }}
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <div class="flex-1 min-w-0">
                                                        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                                                            <div>
                                                                <p class="font-black text-gray-900">
                                                                    {{ $comment->user?->name ?? 'Usuario no disponible' }}
                                                                    {{ $comment->user?->last_name ?? '' }}
                                                                </p>

                                                                <p class="text-xs text-gray-500">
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

                                                            @php
                                                                $likes = $comment->reactions
                                                                    ? $comment->reactions->where('reaction', 'like')->count()
                                                                    : 0;

                                                                $dislikes = $comment->reactions
                                                                    ? $comment->reactions->where('reaction', 'dislike')->count()
                                                                    : 0;
                                                            @endphp

                                                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                                                @if ((int) $comment->user_id === (int) auth()->id())
                                                                    <button type="button"
                                                                            @click="editingComment{{ $comment->id }} = !editingComment{{ $comment->id }}"
                                                                            class="inline-flex items-center px-3 py-2 rounded-full bg-amber-100 text-amber-800 font-black hover:bg-amber-200 transition">
                                                                        Editar
                                                                    </button>

                                                                    <form action="{{ route('forum-comments.destroy', $comment) }}"
                                                                          method="POST"
                                                                          onsubmit="return confirm('¿Seguro que deseas eliminar este comentario? Si tiene respuestas, también se eliminarán.');">
                                                                        @csrf
                                                                        @method('DELETE')

                                                                        <button type="submit"
                                                                                class="inline-flex items-center px-3 py-2 rounded-full bg-rose-600 text-white font-black hover:bg-rose-700 transition">
                                                                            Eliminar
                                                                        </button>
                                                                    </form>
                                                                @endif

                                                                <form action="{{ route('forum-comments.react', $comment) }}" method="POST">
                                                                    @csrf
                                                                    <input type="hidden" name="reaction" value="like">

                                                                    <button type="submit"
                                                                            class="inline-flex items-center px-3 py-2 rounded-full bg-emerald-100 text-emerald-700 font-black hover:bg-emerald-200 transition">
                                                                        Me gusta: {{ $likes }}
                                                                    </button>
                                                                </form>

                                                                <form action="{{ route('forum-comments.react', $comment) }}" method="POST">
                                                                    @csrf
                                                                    <input type="hidden" name="reaction" value="dislike">

                                                                    <button type="submit"
                                                                            class="inline-flex items-center px-3 py-2 rounded-full bg-rose-100 text-rose-700 font-black hover:bg-rose-200 transition">
                                                                        No me gusta: {{ $dislikes }}
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>

                                                        <div class="mt-4 rounded-3xl bg-white border border-[#E8D8F2] p-4">
                                                            <p class="text-gray-700 whitespace-pre-line leading-relaxed">
                                                                {{ $comment->content ?? 'Comentario sin contenido.' }}
                                                            </p>
                                                        </div>

                                                        @if ((int) $comment->user_id === (int) auth()->id())
                                                            <div class="mt-4 rounded-3xl border border-amber-200 bg-amber-50 p-4"
                                                                 x-show="editingComment{{ $comment->id }}"
                                                                 x-cloak>
                                                                <h4 class="text-sm font-black text-amber-900 mb-2">
                                                                    Editar mi comentario
                                                                </h4>

                                                                <form action="{{ route('forum-comments.update', $comment) }}" method="POST" class="space-y-3">
                                                                    @csrf
                                                                    @method('PATCH')

                                                                    <textarea name="content"
                                                                              rows="3"
                                                                              class="w-full rounded-2xl border-amber-300 focus:border-amber-500 focus:ring-amber-500 text-sm"
                                                                              required>{{ old('content', $comment->content) }}</textarea>

                                                                    <div class="flex flex-wrap justify-end gap-2">
                                                                        <button type="button"
                                                                                @click="editingComment{{ $comment->id }} = false"
                                                                                class="inline-flex items-center justify-center px-4 py-2 rounded-2xl bg-gray-100 text-gray-700 text-xs font-black hover:bg-gray-200 transition">
                                                                            Cancelar
                                                                        </button>

                                                                        <button type="submit"
                                                                                class="inline-flex items-center justify-center px-4 py-2 rounded-2xl bg-amber-600 text-white text-xs font-black hover:bg-amber-700 transition">
                                                                            Guardar cambios
                                                                        </button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        @endif

                                                        {{-- Formulario para responder comentario --}}
                                                        <div class="mt-4">
                                                            <form action="{{ route('forums.comments.store', $forum) }}" method="POST" class="space-y-3">
                                                                @csrf

                                                                <input type="hidden" name="parent_id" value="{{ $comment->id }}">

                                                                <textarea name="content"
                                                                          rows="2"
                                                                          class="w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93] text-sm"
                                                                          placeholder="Responder a este comentario..."
                                                                          required></textarea>

                                                                <div class="flex justify-end">
                                                                    <button type="submit"
                                                                            class="inline-flex items-center justify-center px-4 py-2 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                                        Responder
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>

                                                        {{-- Respuestas --}}
                                                        @php
                                                            $replies = $comment->replies ?? collect();
                                                        @endphp

                                                        @if ($replies->count() > 0)
                                                            <div class="mt-5 space-y-3 border-l-4 border-[#D8BFE8] pl-4">
                                                                @foreach ($replies as $reply)
                                                                    <div class="bg-white border border-[#E8D8F2] rounded-3xl p-4"
                                                                         x-data="{ editingReply{{ $reply->id }}: false }">

                                                                        <div class="flex items-start gap-3">
                                                                            <div class="flex-shrink-0">
                                                                                @php
                                                                                    $replyUserImage = $reply->user?->image;
                                                                                @endphp

                                                                                @if ($replyUserImage)
                                                                                    <img src="{{ asset('storage/' . $replyUserImage) }}"
                                                                                         alt="Foto de {{ $reply->user?->name }}"
                                                                                         class="w-10 h-10 rounded-2xl object-cover border border-[#E8D8F2]">
                                                                                @else
                                                                                    <div class="w-10 h-10 rounded-2xl bg-[#F1E3FA] border border-[#E3C8F2] flex items-center justify-center text-[#692C93] font-black text-sm">
                                                                                        {{ strtoupper(substr($reply->user?->name ?? 'U', 0, 1)) }}
                                                                                    </div>
                                                                                @endif
                                                                            </div>

                                                                            <div class="flex-1 min-w-0">
                                                                                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                                                                                    <div>
                                                                                        <p class="font-black text-gray-900 text-sm">
                                                                                            {{ $reply->user?->name ?? 'Usuario no disponible' }}
                                                                                            {{ $reply->user?->last_name ?? '' }}
                                                                                        </p>

                                                                                        <p class="text-xs text-gray-500">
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

                                                                                    @php
                                                                                        $replyLikes = $reply->reactions
                                                                                            ? $reply->reactions->where('reaction', 'like')->count()
                                                                                            : 0;

                                                                                        $replyDislikes = $reply->reactions
                                                                                            ? $reply->reactions->where('reaction', 'dislike')->count()
                                                                                            : 0;
                                                                                    @endphp

                                                                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                                                                        @if ((int) $reply->user_id === (int) auth()->id())
                                                                                            <button type="button"
                                                                                                    @click="editingReply{{ $reply->id }} = !editingReply{{ $reply->id }}"
                                                                                                    class="inline-flex items-center px-3 py-1.5 rounded-full bg-amber-100 text-amber-800 font-black hover:bg-amber-200 transition">
                                                                                                Editar
                                                                                            </button>

                                                                                            <form action="{{ route('forum-comments.destroy', $reply) }}"
                                                                                                  method="POST"
                                                                                                  onsubmit="return confirm('¿Seguro que deseas eliminar esta respuesta?');">
                                                                                                @csrf
                                                                                                @method('DELETE')

                                                                                                <button type="submit"
                                                                                                        class="inline-flex items-center px-3 py-1.5 rounded-full bg-rose-600 text-white font-black hover:bg-rose-700 transition">
                                                                                                    Eliminar
                                                                                                </button>
                                                                                            </form>
                                                                                        @endif

                                                                                        <form action="{{ route('forum-comments.react', $reply) }}" method="POST">
                                                                                            @csrf
                                                                                            <input type="hidden" name="reaction" value="like">

                                                                                            <button type="submit"
                                                                                                    class="inline-flex items-center px-3 py-1.5 rounded-full bg-emerald-100 text-emerald-700 font-black hover:bg-emerald-200 transition">
                                                                                                Me gusta: {{ $replyLikes }}
                                                                                            </button>
                                                                                        </form>

                                                                                        <form action="{{ route('forum-comments.react', $reply) }}" method="POST">
                                                                                            @csrf
                                                                                            <input type="hidden" name="reaction" value="dislike">

                                                                                            <button type="submit"
                                                                                                    class="inline-flex items-center px-3 py-1.5 rounded-full bg-rose-100 text-rose-700 font-black hover:bg-rose-200 transition">
                                                                                                No me gusta: {{ $replyDislikes }}
                                                                                            </button>
                                                                                        </form>
                                                                                    </div>
                                                                                </div>

                                                                                <p class="mt-3 text-gray-700 text-sm whitespace-pre-line leading-relaxed">
                                                                                    {{ $reply->content ?? 'Respuesta sin contenido.' }}
                                                                                </p>

                                                                                @if ((int) $reply->user_id === (int) auth()->id())
                                                                                    <div class="mt-4 rounded-3xl border border-amber-200 bg-amber-50 p-4"
                                                                                         x-show="editingReply{{ $reply->id }}"
                                                                                         x-cloak>
                                                                                        <h4 class="text-sm font-black text-amber-900 mb-2">
                                                                                            Editar mi respuesta
                                                                                        </h4>

                                                                                        <form action="{{ route('forum-comments.update', $reply) }}" method="POST" class="space-y-3">
                                                                                            @csrf
                                                                                            @method('PATCH')

                                                                                            <textarea name="content"
                                                                                                      rows="3"
                                                                                                      class="w-full rounded-2xl border-amber-300 focus:border-amber-500 focus:ring-amber-500 text-sm"
                                                                                                      required>{{ old('content', $reply->content) }}</textarea>

                                                                                            <div class="flex flex-wrap justify-end gap-2">
                                                                                                <button type="button"
                                                                                                        @click="editingReply{{ $reply->id }} = false"
                                                                                                        class="inline-flex items-center justify-center px-4 py-2 rounded-2xl bg-gray-100 text-gray-700 text-xs font-black hover:bg-gray-200 transition">
                                                                                                    Cancelar
                                                                                                </button>

                                                                                                <button type="submit"
                                                                                                        class="inline-flex items-center justify-center px-4 py-2 rounded-2xl bg-amber-600 text-white text-xs font-black hover:bg-amber-700 transition">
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
                                    <div class="rounded-3xl border border-dashed border-[#D8BFE8] bg-[#FDFBFF] p-8 text-center">
                                        <div class="mx-auto w-16 h-16 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-4">
                                            <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M7 8h10M7 12h6m-6 4h8M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H9l-4 4v-4H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                                            </svg>
                                        </div>

                                        <h3 class="text-lg font-black text-gray-900">
                                            Todavía no hay comentarios
                                        </h3>

                                        <p class="text-sm text-gray-600 mt-2">
                                            Sé el primero en participar en este foro.
                                        </p>
                                    </div>
                                @endif

                            </div>
                        </div>

                    </div>

                    {{-- Panel lateral --}}
                    <div class="lg:col-span-4 space-y-6">

                        {{-- Resumen --}}
                        <div class="bg-[#4B1F69] rounded-3xl shadow-xl border border-white/10 overflow-hidden relative">
                            <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full bg-white/10"></div>
                            <div class="absolute -left-10 -bottom-10 w-36 h-36 rounded-full bg-white/10"></div>

                            <div class="relative p-6 text-white">
                                <div class="w-14 h-14 rounded-2xl bg-white/15 flex items-center justify-center mb-5">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.77 9.77 0 01-4-.82L3 20l1.16-3.48A7.43 7.43 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                </div>

                                <p class="text-sm text-white/80 font-semibold">
                                    Resumen del foro
                                </p>

                                <p class="mt-1 text-5xl font-black">
                                    {{ $forum->comments?->whereNull('parent_id')->count() ?? 0 }}
                                </p>

                                <p class="mt-3 text-sm text-white/80 leading-relaxed">
                                    Comentarios principales registrados.
                                </p>

                                <div class="mt-6 space-y-3">
                                    <div class="flex items-center justify-between border-t border-white/10 pt-3">
                                        <span class="text-sm text-white/75">
                                            Respuestas
                                        </span>

                                        <span class="text-sm font-black text-white">
                                            {{ $forum->comments?->whereNotNull('parent_id')->count() ?? 0 }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between border-t border-white/10 pt-3">
                                        <span class="text-sm text-white/75">
                                            Estado
                                        </span>

                                        <span class="text-sm font-black text-white">
                                            {{ $forum->active ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Publicado por --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-5">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                            Autor
                                        </p>

                                        <h3 class="text-lg font-black text-gray-900">
                                            Publicado por
                                        </h3>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3 rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                    @php
                                        $sideUserImage = $forum->user?->image;
                                    @endphp

                                    @if ($sideUserImage)
                                        <img src="{{ asset('storage/' . $sideUserImage) }}"
                                             alt="Foto de {{ $forum->user?->name }}"
                                             class="w-12 h-12 rounded-2xl object-cover border border-[#E8D8F2]">
                                    @else
                                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] border border-[#E3C8F2] flex items-center justify-center text-[#692C93] font-black">
                                            {{ strtoupper(substr($forum->user?->name ?? 'U', 0, 1)) }}
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <p class="text-sm font-black text-gray-900">
                                            {{ $forum->user?->name ?? 'Usuario no disponible' }}
                                            {{ $forum->user?->last_name ?? '' }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            {{ $forum->user?->role?->name ?? 'Sin rol' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Fechas --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#F59E0B]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M8 7V3m8 4V3M5 11h14M7 21h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-amber-700 uppercase tracking-[0.20em]">
                                            Registro
                                        </p>

                                        <h3 class="text-lg font-black text-gray-900">
                                            Fechas
                                        </h3>
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Creado
                                        </p>

                                        <p class="mt-1 text-sm font-bold text-gray-900">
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

                                        <p class="mt-1 text-sm font-bold text-gray-900">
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
                                <div class="flex items-center gap-3 mb-5">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                            Navegación
                                        </p>

                                        <h3 class="text-lg font-black text-gray-900">
                                            Acciones rápidas
                                        </h3>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <a href="{{ route('teacher.forums.index') }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                        Volver a foros
                                    </a>

                                    @if ($forum->course)
                                        <a href="{{ route('teacher.courses.show', $forum->course) }}"
                                           class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-white text-[#692C93] text-xs font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Ver curso
                                        </a>

                                        <a href="{{ route('teacher.courses.forums.create', $forum->course) }}"
                                           class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-white text-[#692C93] text-xs font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Crear otro foro
                                        </a>
                                    @endif

                                    <form action="{{ route('teacher.forums.destroy', $forum) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este foro? Esta acción no se puede deshacer.');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-rose-600 text-white text-xs font-black hover:bg-rose-700 transition">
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