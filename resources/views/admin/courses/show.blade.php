<x-app-layout>
    <div class="min-h-screen bg-[#F6F0FB]">
        <div class="relative overflow-hidden">

            {{-- Fondo superior --}}
            <div class="absolute inset-x-0 top-0 h-72 bg-[#692C93]"></div>

            {{-- Patrón decorativo --}}
            <div class="absolute inset-x-0 top-0 h-72 opacity-20"
                 style="background-image: radial-gradient(circle at 18px 18px, rgba(255,255,255,0.35) 2px, transparent 0); background-size: 34px 34px;">
            </div>

            <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

                {{-- Mensajes --}}
                @if (session('success'))
                    <div class="mb-6 rounded-3xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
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
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                </svg>
                            </div>

                            <p class="text-sm font-bold">
                                {{ session('error') }}
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>

                        Detalle de curso
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Curso #{{ $course->id }}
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

                                {{-- Información del curso --}}
                                <div class="lg:col-span-2">
                                    <p class="text-sm font-black uppercase tracking-[0.20em] text-white/80">
                                        DEEI V3
                                    </p>

                                    <h2 class="mt-3 text-3xl sm:text-4xl font-black leading-tight">
                                        {{ $course->name }}
                                    </h2>

                                    <p class="mt-3 text-sm text-white/75 break-all">
                                        {{ $course->slug }}
                                    </p>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-7">
                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Estado actual
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                @if ($course->status === 'published')
                                                    Publicado
                                                @elseif ($course->status === 'draft')
                                                    Borrador
                                                @else
                                                    Inactivo
                                                @endif
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Curso
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                #{{ $course->id }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Imagen grande del curso --}}
                                <div class="lg:col-span-1">
                                    <div class="h-full rounded-3xl bg-white/10 border border-white/20 p-3 shadow-xl shadow-purple-950/20">
                                        @if ($course->image)
                                            <div class="relative h-64 lg:h-full min-h-[260px] overflow-hidden rounded-2xl bg-[#4B1F69]">
                                                <img src="{{ asset('storage/' . $course->image) }}"
                                                     alt="{{ $course->name }}"
                                                     class="absolute inset-0 w-full h-full object-cover">

                                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                                                    <p class="text-xs font-black uppercase tracking-[0.18em] text-white/80">
                                                        Imagen del curso
                                                    </p>

                                                    <p class="mt-1 text-sm font-bold text-white">
                                                        Vista previa
                                                    </p>
                                                </div>
                                            </div>
                                        @else
                                            <div class="h-64 lg:h-full min-h-[260px] rounded-2xl bg-white/10 border border-white/20 flex flex-col items-center justify-center text-center px-5">
                                                <div class="w-16 h-16 rounded-3xl bg-white/15 border border-white/20 flex items-center justify-center mb-4">
                                                    <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                </div>

                                                <p class="text-sm font-black text-white">
                                                    Sin imagen
                                                </p>

                                                <p class="mt-2 text-xs text-white/70 leading-relaxed">
                                                    Este curso todavía no tiene imagen asignada.
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Información principal --}}
                    <div class="p-7 sm:p-8">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#F1E3FA] text-[#692C93] text-sm font-black mb-5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            </svg>

                            Información principal
                        </div>

                        <h3 class="text-3xl font-black text-gray-900">
                            {{ $course->name }}
                        </h3>

                        <p class="mt-3 text-sm text-gray-600 break-all">
                            Slug: {{ $course->slug }}
                        </p>

                        <div class="mt-5 flex flex-wrap gap-3">
                            @if ($course->status === 'published')
                                <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                    Publicado
                                </span>
                            @elseif ($course->status === 'draft')
                                <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-amber-100 text-amber-700">
                                    Borrador
                                </span>
                            @else
                                <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                    Inactivo
                                </span>
                            @endif

                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                Prioridad {{ $course->priority }}
                            </span>

                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                {{ $course->duration ?? 'Duración no definida' }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-8">
                            <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Administrador encargado
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900">
                                    @if ($course->administrator && $course->administrator->user)
                                        {{ $course->administrator->user->name }}
                                        {{ $course->administrator->user->last_name }}
                                    @else
                                        Sin administrador
                                    @endif
                                </p>
                            </div>

                            <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Profesor asignado
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900">
                                    @if ($course->teacher && $course->teacher->user)
                                        {{ $course->teacher->user->name }}
                                        {{ $course->teacher->user->last_name }}
                                    @else
                                        Sin profesor asignado
                                    @endif
                                </p>
                            </div>

                            <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Prioridad
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900">
                                    {{ $course->priority }}
                                </p>
                            </div>

                            <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Duración
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900">
                                    {{ $course->duration ?? 'No definida' }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-8 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('admin.courses.goals.index', $course) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Metas
                            </a>

                            <a href="{{ route('admin.courses.objectives.index', $course) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                Objetivos
                            </a>

                            <a href="{{ route('admin.courses.lessons.index', $course) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-emerald-600 text-white text-sm font-black hover:bg-emerald-700 transition">
                                Lecciones
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Descripción y objetivo --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2 bg-[#692C93]"></div>

                    <div class="p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.35em]">
                                    Contenido
                                </p>

                                <h3 class="text-2xl font-black text-gray-900">
                                    Descripción y objetivo
                                </h3>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5">
                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Descripción
                                </p>

                                <p class="mt-2 text-base text-gray-900 leading-relaxed">
                                    {{ $course->description ?? 'Este curso todavía no tiene descripción.' }}
                                </p>
                            </div>

                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Objetivo principal
                                </p>

                                <p class="mt-2 text-base text-gray-900 leading-relaxed">
                                    {{ $course->main_objective ?? 'Este curso todavía no tiene objetivo principal.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Resumen de módulos --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                    {{-- Metas --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-[#692C93]"></div>

                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-5">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7 4h10a2 2 0 012 2v14l-7-3-7 3V6a2 2 0 012-2z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                        Metas
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        {{ $course->goals->count() }} registradas
                                    </h3>
                                </div>
                            </div>

                            @if ($course->goals->count())
                                <div class="space-y-3">
                                    @foreach ($course->goals as $goal)
                                        <div class="rounded-2xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                            <p class="text-sm font-black text-gray-900">
                                                {{ $goal->title ?? 'Meta sin título' }}
                                            </p>

                                            @if (!empty($goal->description))
                                                <p class="mt-1 text-xs text-gray-600 leading-relaxed">
                                                    {{ $goal->description }}
                                                </p>
                                            @endif

                                            <p class="mt-2 text-xs text-gray-400">
                                                @if ($goal->created_at)
                                                    <span data-local-datetime="{{ $goal->created_at->toIso8601String() }}">
                                                        {{ $goal->created_at->format('d/m/Y H:i') }}
                                                    </span>
                                                @else
                                                    Sin fecha
                                                @endif
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500">
                                    Este curso todavía no tiene metas registradas.
                                </p>
                            @endif

                            <a href="{{ route('admin.courses.goals.index', $course) }}"
                               class="mt-5 w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Administrar metas
                            </a>
                        </div>
                    </div>

                    {{-- Objetivos --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-blue-500"></div>

                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-5">
                                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-blue-700 uppercase tracking-[0.20em]">
                                        Objetivos
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        {{ $course->objectives->count() }} registrados
                                    </h3>
                                </div>
                            </div>

                            @if ($course->objectives->count())
                                <div class="space-y-3">
                                    @foreach ($course->objectives as $objective)
                                        <div class="rounded-2xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                            <p class="text-sm font-black text-gray-900">
                                                {{ $objective->title ?? 'Objetivo sin título' }}
                                            </p>

                                            @if (!empty($objective->description))
                                                <p class="mt-1 text-xs text-gray-600 leading-relaxed">
                                                    {{ $objective->description }}
                                                </p>
                                            @endif

                                            <p class="mt-2 text-xs text-gray-400">
                                                @if ($objective->created_at)
                                                    <span data-local-datetime="{{ $objective->created_at->toIso8601String() }}">
                                                        {{ $objective->created_at->format('d/m/Y H:i') }}
                                                    </span>
                                                @else
                                                    Sin fecha
                                                @endif
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500">
                                    Este curso todavía no tiene objetivos registrados.
                                </p>
                            @endif

                            <a href="{{ route('admin.courses.objectives.index', $course) }}"
                               class="mt-5 w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                Administrar objetivos
                            </a>
                        </div>
                    </div>

                    {{-- Lecciones --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-emerald-500"></div>

                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-5">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 4h4a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-emerald-700 uppercase tracking-[0.20em]">
                                        Lecciones
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        {{ $course->lessons->count() }} registradas
                                    </h3>
                                </div>
                            </div>

                            @if ($course->lessons->count())
                                <div class="space-y-3">
                                    @foreach ($course->lessons as $lesson)
                                        <div class="rounded-2xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                            <p class="text-sm font-black text-gray-900">
                                                {{ $lesson->title ?? 'Lección sin título' }}
                                            </p>

                                            @if (!empty($lesson->description))
                                                <p class="mt-1 text-xs text-gray-600 leading-relaxed">
                                                    {{ $lesson->description }}
                                                </p>
                                            @endif

                                            @if (!empty($lesson->video_url))
                                                <a href="{{ $lesson->video_url }}"
                                                   target="_blank"
                                                   class="inline-flex mt-2 text-xs font-black text-emerald-700 hover:text-emerald-900">
                                                    Ver video →
                                                </a>
                                            @endif

                                            <p class="mt-2 text-xs text-gray-400">
                                                @if ($lesson->created_at)
                                                    <span data-local-datetime="{{ $lesson->created_at->toIso8601String() }}">
                                                        {{ $lesson->created_at->format('d/m/Y H:i') }}
                                                    </span>
                                                @else
                                                    Sin fecha
                                                @endif
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500">
                                    Este curso todavía no tiene lecciones registradas.
                                </p>
                            @endif

                            <a href="{{ route('admin.courses.lessons.index', $course) }}"
                               class="mt-5 w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-emerald-600 text-white text-sm font-black hover:bg-emerald-700 transition">
                                Administrar lecciones
                            </a>
                        </div>
                    </div>

                </div>

                {{-- Fechas --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2 bg-amber-500"></div>

                    <div class="p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M5 11h14M7 21h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black text-amber-700 uppercase tracking-[0.35em]">
                                    Registro
                                </p>

                                <h3 class="text-2xl font-black text-gray-900">
                                    Fechas
                                </h3>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Fecha de registro
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900">
                                    @if ($course->created_at)
                                        <span data-local-datetime="{{ $course->created_at->toIso8601String() }}">
                                            {{ $course->created_at->format('d/m/Y H:i') }}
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

                                <p class="mt-2 text-base font-black text-gray-900">
                                    @if ($course->updated_at)
                                        <span data-local-datetime="{{ $course->updated_at->toIso8601String() }}">
                                            {{ $course->updated_at->format('d/m/Y H:i') }}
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
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-10">
                    <div class="h-2 bg-[#692C93]"></div>

                    <div class="p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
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
                            <a href="{{ route('admin.courses.edit', $course) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-amber-500 text-white text-sm font-black hover:bg-amber-600 transition">
                                Editar curso
                            </a>

                            <a href="{{ route('admin.courses.index') }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver al listado
                            </a>

                            <form action="{{ route('admin.courses.destroy', $course) }}"
                                  method="POST"
                                  onsubmit="return confirm('¿Seguro que deseas eliminar este curso? Esta acción no se puede deshacer.');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                    Eliminar curso
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>