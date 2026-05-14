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

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                        </svg>

                        Detalle del curso
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        {{ $course->name }}
                    </h1>
                </div>

                {{-- Hero tipo ficha --}}
                <div class="bg-white rounded-[2rem] shadow-xl border border-[#E8D8F2] overflow-hidden mb-8">
                    <div class="grid grid-cols-1 lg:grid-cols-5">

                        {{-- Portada --}}
                        <div class="lg:col-span-2 relative min-h-[280px] bg-[#692C93] overflow-hidden">
                            @if ($course->image)
                                <img src="{{ asset('storage/' . $course->image) }}"
                                     alt="{{ $course->name }}"
                                     class="absolute inset-0 w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#321044]/90 via-[#692C93]/35 to-transparent"></div>
                            @else
                                <div class="absolute inset-0 opacity-20"
                                     style="background-image: radial-gradient(circle at 18px 18px, rgba(255,255,255,0.35) 2px, transparent 0); background-size: 34px 34px;">
                                </div>

                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="w-40 h-28 rounded-3xl bg-white/15 border border-white/20 flex items-center justify-center p-4">
                                        <img src="{{ asset('img/deei.png') }}"
                                             alt="Logo DEEI"
                                             class="max-w-full max-h-full object-contain">
                                    </div>
                                </div>
                            @endif

                            <div class="absolute left-6 top-6">
                                @if ($course->status === 'published')
                                    <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-emerald-100 text-emerald-700 shadow-sm">
                                        Publicado
                                    </span>
                                @elseif ($course->status === 'draft')
                                    <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-amber-100 text-amber-700 shadow-sm">
                                        Borrador
                                    </span>
                                @else
                                    <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-white/90 text-gray-700 shadow-sm">
                                        {{ $course->status ?? 'Sin estado' }}
                                    </span>
                                @endif
                            </div>

                            <div class="absolute left-6 right-6 bottom-6">
                                <p class="text-xs font-black uppercase tracking-[0.20em] text-white/75">
                                    DEEI V3
                                </p>

                                <h2 class="mt-2 text-2xl font-black text-white leading-tight">
                                    Ficha académica del curso
                                </h2>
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

                                        Información general
                                    </div>

                                    <h3 class="text-3xl font-black text-gray-900 leading-tight">
                                        {{ $course->name }}
                                    </h3>

                                    <p class="mt-4 text-sm text-gray-600 leading-relaxed">
                                        {{ $course->description ?? 'Este curso no tiene descripción registrada.' }}
                                    </p>
                                </div>

                                <div class="grid grid-cols-2 gap-3 shrink-0">
                                    <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-4 text-center">
                                        <p class="text-3xl font-black text-[#692C93]">
                                            {{ $course->lessons->count() }}
                                        </p>
                                        <p class="text-xs font-bold text-gray-500">
                                            Lecciones
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-4 text-center">
                                        <p class="text-3xl font-black text-[#692C93]">
                                            {{ $course->files->count() }}
                                        </p>
                                        <p class="text-xs font-bold text-gray-500">
                                            Archivos
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-7 grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="rounded-3xl bg-white border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Duración
                                    </p>
                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        {{ $course->duration ?? 'No registrada' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-white border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Prioridad
                                    </p>
                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        {{ $course->priority ?? 'No registrada' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-white border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Estado
                                    </p>

                                    @if ($course->status === 'published')
                                        <span class="inline-flex mt-2 px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                            Publicado
                                        </span>
                                    @elseif ($course->status === 'draft')
                                        <span class="inline-flex mt-2 px-3 py-1 text-xs font-black rounded-full bg-amber-100 text-amber-700">
                                            Borrador
                                        </span>
                                    @else
                                        <span class="inline-flex mt-2 px-3 py-1 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                            {{ $course->status ?? 'Sin estado' }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-7 flex flex-wrap items-center gap-3">
                                <a href="{{ route('teacher.courses.lessons.index', $course) }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                    Lecciones

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                    </svg>
                                </a>

                                <a href="{{ route('teacher.courses.forums.create', $course) }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Crear foro

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 4v16m8-8H4" />
                                    </svg>
                                </a>

                                <a href="{{ route('teacher.forums.index') }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Ver foros
                                </a>

                                <a href="{{ route('teacher.courses.index') }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-800 text-white text-sm font-black hover:bg-gray-900 transition">
                                    Volver
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Contenido principal --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    {{-- Columna principal --}}
                    <div class="lg:col-span-8 space-y-6">

                        {{-- Objetivo principal --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M9 12l2 2 4-4M12 3a9 9 0 100 18 9 9 0 000-18z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                            Propósito
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Objetivo principal
                                        </h3>
                                    </div>
                                </div>

                                <p class="text-sm text-gray-600 leading-relaxed">
                                    {{ $course->main_objective ?? 'No hay objetivo principal registrado.' }}
                                </p>
                            </div>
                        </div>

                        {{-- Metas --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#4F9F6E]"></div>

                            <div class="p-6">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>

                                        <div>
                                            <p class="text-xs font-black text-emerald-700 uppercase tracking-[0.20em]">
                                                Metas
                                            </p>

                                            <h3 class="text-xl font-black text-gray-900">
                                                Metas del curso
                                            </h3>
                                        </div>
                                    </div>

                                    <span class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-emerald-100 text-emerald-700 text-xs font-black">
                                        {{ $course->goals->count() }} registradas
                                    </span>
                                </div>

                                @if ($course->goals->count())
                                    <div class="space-y-3">
                                        @foreach ($course->goals as $goal)
                                            <div class="rounded-3xl border border-[#E8D8F2] bg-[#FDFBFF] p-5">
                                                <div class="flex items-start justify-between gap-4">
                                                    <div class="min-w-0">
                                                        <h4 class="font-black text-gray-900">
                                                            {{ $goal->title }}
                                                        </h4>

                                                        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                                                            {{ $goal->description ?? 'Sin descripción.' }}
                                                        </p>
                                                    </div>

                                                    @if ($goal->active)
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700 shrink-0">
                                                            Activa
                                                        </span>
                                                    @else
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-rose-100 text-rose-700 shrink-0">
                                                            Inactiva
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="rounded-3xl border border-dashed border-[#D8BFE8] bg-[#FDFBFF] p-6 text-center">
                                        <p class="text-sm font-bold text-gray-500">
                                            Este curso todavía no tiene metas registradas.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Objetivos --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#B15CE0]"></div>

                            <div class="p-6">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#B15CE0] flex items-center justify-center">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                                            </svg>
                                        </div>

                                        <div>
                                            <p class="text-xs font-black text-[#B15CE0] uppercase tracking-[0.20em]">
                                                Objetivos
                                            </p>

                                            <h3 class="text-xl font-black text-gray-900">
                                                Objetivos del curso
                                            </h3>
                                        </div>
                                    </div>

                                    <span class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-[#F1E3FA] text-[#692C93] text-xs font-black">
                                        {{ $course->objectives->count() }} registrados
                                    </span>
                                </div>

                                @if ($course->objectives->count())
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        @foreach ($course->objectives as $objective)
                                            <div class="rounded-3xl border border-[#E8D8F2] bg-[#FDFBFF] p-5">
                                                <div class="flex items-start justify-between gap-4">
                                                    <div class="min-w-0">
                                                        <h4 class="font-black text-gray-900">
                                                            {{ $objective->title }}
                                                        </h4>

                                                        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                                                            {{ $objective->description ?? 'Sin descripción.' }}
                                                        </p>
                                                    </div>

                                                    @if ($objective->active)
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700 shrink-0">
                                                            Activo
                                                        </span>
                                                    @else
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-rose-100 text-rose-700 shrink-0">
                                                            Inactivo
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="rounded-3xl border border-dashed border-[#D8BFE8] bg-[#FDFBFF] p-6 text-center">
                                        <p class="text-sm font-bold text-gray-500">
                                            Este curso todavía no tiene objetivos registrados.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Lecciones --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4 mb-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                            </svg>
                                        </div>

                                        <div>
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                                Contenido
                                            </p>

                                            <h3 class="text-xl font-black text-gray-900">
                                                Lecciones
                                            </h3>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('teacher.courses.lessons.index', $course) }}"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver todas
                                        </a>

                                        <a href="{{ route('teacher.courses.forums.create', $course) }}"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-white text-[#692C93] text-xs font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Crear foro
                                        </a>
                                    </div>
                                </div>

                                @if ($course->lessons->count())
                                    <div class="space-y-5">
                                        @foreach ($course->lessons as $lesson)
                                            <div class="rounded-[1.7rem] border border-[#E8D8F2] bg-[#FDFBFF] overflow-hidden">
                                                <div class="p-5">
                                                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                                                        <div class="min-w-0">
                                                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                                                @if ($lesson->active)
                                                                    <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                                        Activa
                                                                    </span>
                                                                @else
                                                                    <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                                        Inactiva
                                                                    </span>
                                                                @endif

                                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                                                    Prioridad {{ $lesson->priority ?? 'N/A' }}
                                                                </span>
                                                            </div>

                                                            <h4 class="text-lg font-black text-gray-900">
                                                                {{ $lesson->title }}
                                                            </h4>

                                                            <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                                                                {{ $lesson->description ?? 'Sin descripción.' }}
                                                            </p>

                                                            @if ($lesson->video_url)
                                                                <a href="{{ $lesson->video_url }}"
                                                                   target="_blank"
                                                                   class="mt-3 inline-flex items-center gap-2 text-sm font-black text-[#692C93] hover:text-[#57247A]">
                                                                    Ver video

                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                                         viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                                              d="M14.752 11.168l-4.586-2.65A1 1 0 009 9.384v5.232a1 1 0 001.166.986l4.586-2.65a1 1 0 000-1.784z" />
                                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                                              d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                    </svg>
                                                                </a>
                                                            @endif
                                                        </div>

                                                        <div class="flex flex-wrap md:flex-col gap-2 shrink-0">
                                                            <a href="{{ route('teacher.courses.lessons.show', [$course, $lesson]) }}"
                                                               class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                                Ver lección
                                                            </a>

                                                            <a href="{{ route('teacher.courses.forums.create', $course) }}"
                                                               class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-white text-[#692C93] text-xs font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                                                Crear foro
                                                            </a>
                                                        </div>
                                                    </div>

                                                    <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-3">
                                                        <div class="bg-white border border-[#E8D8F2] rounded-2xl p-4">
                                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                                Preguntas
                                                            </p>
                                                            <p class="mt-1 text-2xl font-black text-gray-900">
                                                                {{ $lesson->questions->count() }}
                                                            </p>
                                                        </div>

                                                        <div class="bg-white border border-[#E8D8F2] rounded-2xl p-4">
                                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                                Prioridad
                                                            </p>
                                                            <p class="mt-1 text-2xl font-black text-gray-900">
                                                                {{ $lesson->priority ?? 'N/A' }}
                                                            </p>
                                                        </div>
                                                    </div>

                                                    @if ($lesson->questions->count())
                                                        <div class="mt-5">
                                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em] mb-3">
                                                                Preguntas registradas
                                                            </p>

                                                            <div class="space-y-2">
                                                                @foreach ($lesson->questions as $question)
                                                                    <div class="bg-white border border-[#E8D8F2] rounded-2xl p-4">
                                                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                                                            <p class="text-sm font-black text-gray-900">
                                                                                {{ $question->question ?? $question->title ?? 'Pregunta sin texto' }}
                                                                            </p>

                                                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93] shrink-0">
                                                                                Respuestas: {{ $question->answers->count() }}
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="rounded-3xl border border-dashed border-[#D8BFE8] bg-[#FDFBFF] p-6 text-center">
                                        <p class="text-sm font-bold text-gray-500">
                                            Este curso todavía no tiene lecciones registradas.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>

                    {{-- Columna lateral --}}
                    <div class="lg:col-span-4 space-y-6">

                        {{-- Resumen --}}
                        <div class="bg-[#4B1F69] rounded-3xl shadow-xl border border-white/10 overflow-hidden relative sticky top-28">
                            <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full bg-white/10"></div>
                            <div class="absolute -left-10 -bottom-10 w-36 h-36 rounded-full bg-white/10"></div>

                            <div class="relative p-6 text-white">
                                <div class="w-14 h-14 rounded-2xl bg-white/15 flex items-center justify-center mb-5">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 17v-6a2 2 0 012-2h8M9 17H5a2 2 0 01-2-2V7a2 2 0 012-2h4m0 12l4 4m0 0l4-4m-4 4V9" />
                                    </svg>
                                </div>

                                <p class="text-sm text-white/80 font-semibold">
                                    Resumen del curso
                                </p>

                                <p class="mt-1 text-5xl font-black">
                                    {{ $course->lessons->count() }}
                                </p>

                                <p class="mt-3 text-sm text-white/80 leading-relaxed">
                                    Lecciones registradas dentro de este curso.
                                </p>

                                <div class="mt-6 space-y-3">
                                    <div class="flex items-center justify-between border-t border-white/10 pt-3">
                                        <span class="text-sm text-white/75">
                                            Metas
                                        </span>
                                        <span class="text-sm font-black text-white">
                                            {{ $course->goals->count() }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between border-t border-white/10 pt-3">
                                        <span class="text-sm text-white/75">
                                            Objetivos
                                        </span>
                                        <span class="text-sm font-black text-white">
                                            {{ $course->objectives->count() }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between border-t border-white/10 pt-3">
                                        <span class="text-sm text-white/75">
                                            Lecciones
                                        </span>
                                        <span class="text-sm font-black text-white">
                                            {{ $course->lessons->count() }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between border-t border-white/10 pt-3">
                                        <span class="text-sm text-white/75">
                                            Archivos
                                        </span>
                                        <span class="text-sm font-black text-white">
                                            {{ $course->files->count() }}
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-6 grid grid-cols-1 gap-2">
                                    <a href="{{ route('teacher.courses.lessons.index', $course) }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-white text-[#692C93] text-xs font-black hover:bg-[#F6F0FB] transition">
                                        Ver lecciones
                                    </a>

                                    <a href="{{ route('teacher.courses.forums.create', $course) }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-white/15 text-white text-xs font-black border border-white/20 hover:bg-white/20 transition">
                                        Crear foro
                                    </a>

                                    <a href="{{ route('teacher.forums.index') }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-white/15 text-white text-xs font-black border border-white/20 hover:bg-white/20 transition">
                                        Ver foros
                                    </a>

                                    <a href="{{ route('teacher.courses.index') }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-white/15 text-white text-xs font-black border border-white/20 hover:bg-white/20 transition">
                                        Mis cursos
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Administrador --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                            Responsable
                                        </p>

                                        <h3 class="text-lg font-black text-gray-900">
                                            Administrador
                                        </h3>
                                    </div>
                                </div>

                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <p class="text-sm font-black text-gray-900">
                                        {{ $course->administrator?->user?->name ?? 'Sin administrador' }}
                                        {{ $course->administrator?->user?->last_name ?? '' }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500 break-all">
                                        {{ $course->administrator?->user?->email ?? 'Sin correo registrado' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Archivos --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#EC4899]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-pink-100 text-pink-700 flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-pink-700 uppercase tracking-[0.20em]">
                                            Materiales
                                        </p>

                                        <h3 class="text-lg font-black text-gray-900">
                                            Archivos del curso
                                        </h3>
                                    </div>
                                </div>

                                @if ($course->files->count())
                                    <div class="space-y-3">
                                        @foreach ($course->files as $file)
                                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                                <p class="text-sm font-black text-gray-900">
                                                    {{ $file->name }}
                                                </p>

                                                <p class="mt-1 text-xs text-gray-500">
                                                    {{ strtoupper($file->extension ?? 'Archivo') }}
                                                </p>

                                                <a href="{{ route('admin.files.download', $file) }}"
                                                   class="inline-flex mt-3 items-center gap-2 text-sm font-black text-[#692C93] hover:text-[#57247A]">
                                                    Descargar

                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                                                    </svg>
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="rounded-3xl border border-dashed border-[#D8BFE8] bg-[#FDFBFF] p-5 text-center">
                                        <p class="text-sm font-bold text-gray-500">
                                            Este curso todavía no tiene archivos registrados.
                                        </p>
                                    </div>
                                @endif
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
                                            @if ($course->created_at)
                                                <span data-local-datetime="{{ $course->created_at->toIso8601String() }}">
                                                    {{ $course->created_at->format('d/m/Y H:i') }}
                                                </span>
                                            @else
                                                No disponible
                                            @endif
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Última actualización
                                        </p>

                                        <p class="mt-1 text-sm font-bold text-gray-900">
                                            @if ($course->updated_at)
                                                <span data-local-datetime="{{ $course->updated_at->toIso8601String() }}">
                                                    {{ $course->updated_at->format('d/m/Y H:i') }}
                                                </span>
                                            @else
                                                No disponible
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>