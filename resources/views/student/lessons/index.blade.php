<x-app-layout>
    <div class="min-h-screen bg-[#F6F0FB]">
        <div class="relative overflow-hidden">

            {{-- Fondo superior --}}
            <div class="absolute inset-x-0 top-0 h-64 bg-[#692C93]"></div>

            {{-- Patrón decorativo --}}
            <div class="absolute inset-x-0 top-0 h-64 opacity-20"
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

                @php
                    $lessonsList = $lessons ?? collect();

                    $lessonsTotal = method_exists($lessonsList, 'total')
                        ? $lessonsList->total()
                        : $lessonsList->count();

                    $lessonsCurrent = method_exists($lessonsList, 'getCollection')
                        ? $lessonsList->getCollection()
                        : collect($lessonsList);

                    $activeLessonsCount = $lessonsCurrent->filter(function ($lesson) {
                        return (bool) ($lesson->active ?? false);
                    })->count();

                    $inactiveLessonsCount = $lessonsCurrent->filter(function ($lesson) {
                        return ! (bool) ($lesson->active ?? false);
                    })->count();

                    $questionsCount = $lessonsCurrent->sum(function ($lesson) {
                        return $lesson->questions ? $lesson->questions->count() : 0;
                    });

                    $teacherName = trim(($course->teacher?->user?->name ?? '') . ' ' . ($course->teacher?->user?->last_name ?? ''));

                    $courseStatusLabel = match ($course->status ?? null) {
                        'published' => 'Publicado',
                        'draft' => 'Borrador',
                        'inactive' => 'Inactivo',
                        default => $course->status ?? 'Sin estado',
                    };
                @endphp

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 4h4a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>

                        Lecciones
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Lecciones del curso
                    </h1>
                </div>

                {{-- Resumen superior --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                    <div class="lg:col-span-2 bg-white rounded-3xl shadow-xl border border-[#E8D8F2] overflow-hidden">
                        <div class="p-7 sm:p-8">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-6">
                                <div class="w-24 h-24 rounded-3xl bg-[#F1E3FA] border border-[#E3C8F2] flex items-center justify-center p-3 shrink-0">
                                    <img src="{{ asset('img/deei.png') }}"
                                         alt="Logo DEEI"
                                         class="w-full h-full object-contain rounded-2xl">
                                </div>

                                <div class="flex-1">
                                    <p class="text-sm font-black uppercase tracking-[0.20em] text-[#692C93]">
                                        DEEI V3
                                    </p>

                                    <h2 class="mt-2 text-2xl sm:text-3xl font-black text-gray-900">
                                        {{ $course->name }}
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Consulta las lecciones disponibles de este curso, revisa su contenido y responde las preguntas correspondientes.
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        <a href="{{ route('student.courses.show', $course) }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver curso

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('student.courses.my') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Mis cursos
                                        </a>

                                        <a href="{{ route('student.dashboard') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                            Panel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#4B1F69] rounded-3xl shadow-xl border border-white/10 overflow-hidden relative">
                        <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full bg-white/10"></div>
                        <div class="absolute -left-10 -bottom-10 w-36 h-36 rounded-full bg-white/10"></div>

                        <div class="relative p-7 sm:p-8 text-white">
                            <div class="w-14 h-14 rounded-2xl bg-white/15 flex items-center justify-center mb-5">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 4h4a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Total de lecciones
                            </p>

                            <p class="mt-1 text-5xl font-black">
                                {{ $lessonsTotal }}
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                Lecciones disponibles para este curso.
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Aviso --}}
                <div class="mb-8 rounded-3xl bg-blue-50 border border-blue-200 text-blue-900 px-5 py-5 shadow-sm">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M13 16h-1v-4h-1m1-4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-sm font-black">
                                Contenido del curso
                            </h3>

                            <p class="mt-2 text-sm leading-relaxed">
                                Entra a cada lección para revisar el material disponible. Si la lección tiene preguntas activas, podrás responderlas desde su detalle.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Resumen rápido --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">

                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-[#692C93]">
                            Curso
                        </p>

                        <p class="text-base font-black text-gray-900 mt-2 leading-tight">
                            {{ $course->name }}
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-emerald-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 13l4 4L19 7" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-emerald-700">
                            Activas
                        </p>

                        <p class="text-4xl font-black text-emerald-800 mt-2">
                            {{ $activeLessonsCount }}
                        </p>

                        <p class="mt-2 text-xs font-bold text-gray-400">
                            En esta página
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-blue-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.672 2.83-.767.203-1.328.89-1.328 1.684V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-blue-700">
                            Preguntas
                        </p>

                        <p class="text-4xl font-black text-blue-800 mt-2">
                            {{ $questionsCount }}
                        </p>

                        <p class="mt-2 text-xs font-bold text-gray-400">
                            En esta página
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-[#692C93]">
                            Profesor
                        </p>

                        <p class="text-base font-black text-gray-900 mt-2 leading-tight">
                            {{ $teacherName !== '' ? $teacherName : 'Sin profesor' }}
                        </p>
                    </div>
                </div>

                {{-- Información del curso --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2 bg-[#692C93]"></div>

                    <div class="p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                    Curso
                                </p>

                                <h3 class="text-xl font-black text-gray-900">
                                    Información rápida
                                </h3>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Estado
                                </p>

                                <p class="mt-2 text-sm font-black text-gray-900">
                                    {{ $courseStatusLabel }}
                                </p>
                            </div>

                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Duración
                                </p>

                                <p class="mt-2 text-sm font-black text-gray-900">
                                    {{ $course->duration ?? 'No registrada' }}
                                </p>
                            </div>

                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Lecciones
                                </p>

                                <p class="mt-2 text-sm font-black text-gray-900">
                                    {{ $lessonsTotal }}
                                </p>
                            </div>

                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Inscripción
                                </p>

                                <span class="mt-2 inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                    Inscrito
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Contenido --}}
                @if ($lessonsList->count())

                    {{-- Cards para móvil/tablet --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:hidden gap-6 mb-8">
                        @foreach ($lessonsList as $lesson)
                            @php
                                $lessonQuestionsCount = $lesson->questions ? $lesson->questions->count() : 0;
                                $activeQuestionsCount = $lesson->questions ? $lesson->questions->where('active', true)->count() : 0;
                                $lessonProgress = $lesson->advance?->progress_percentage ?? null;
                            @endphp

                            <div class="group bg-white rounded-3xl border border-[#E8D8F2] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden">
                                <div class="h-2 {{ $lesson->active ? 'bg-emerald-500' : 'bg-rose-500' }}"></div>

                                <div class="p-6">
                                    <div class="flex items-start gap-4">
                                        <div class="w-14 h-14 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center shrink-0 group-hover:scale-110 transition">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 4h4a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                            </svg>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <h3 class="text-lg font-black text-gray-900 leading-tight">
                                                {{ $lesson->title ?? 'Lección sin título' }}
                                            </h3>

                                            <p class="mt-1 text-sm text-gray-500">
                                                Prioridad: {{ $lesson->priority ?? 'N/A' }}
                                            </p>

                                            <p class="mt-2 text-xs font-bold text-gray-400">
                                                Lección #{{ $lesson->id }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-5 flex flex-wrap gap-2">
                                        @if ($lesson->active)
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                Disponible
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                No disponible
                                            </span>
                                        @endif

                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-blue-100 text-blue-700">
                                            {{ $lessonQuestionsCount }} preguntas
                                        </span>

                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                            {{ $activeQuestionsCount }} activas
                                        </span>
                                    </div>

                                    @if (!is_null($lessonProgress))
                                        <div class="mt-5">
                                            <div class="flex items-center justify-between text-sm mb-2">
                                                <span class="font-black text-gray-700">
                                                    Progreso
                                                </span>

                                                <span class="font-black text-[#692C93]">
                                                    {{ (int) $lessonProgress }}%
                                                </span>
                                            </div>

                                            <div class="w-full h-3 bg-[#F1E3FA] rounded-full overflow-hidden">
                                                <div class="h-3 bg-[#692C93] rounded-full"
                                                     style="width: {{ min((int) $lessonProgress, 100) }}%;">
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="mt-5 space-y-3">
                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Descripción
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700 leading-relaxed">
                                                {{ $lesson->description ? \Illuminate\Support\Str::limit($lesson->description, 160) : 'Esta lección no tiene descripción registrada.' }}
                                            </p>
                                        </div>

                                        @if (!empty($lesson->video_url))
                                            <div class="rounded-2xl bg-blue-50 border border-blue-200 p-4">
                                                <p class="text-xs font-black text-blue-700 uppercase tracking-wide">
                                                    Video
                                                </p>

                                                <a href="{{ $lesson->video_url }}"
                                                   target="_blank"
                                                   class="mt-2 inline-flex text-sm font-black text-blue-700 hover:text-blue-900">
                                                    Abrir video
                                                </a>
                                            </div>
                                        @endif

                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Registro
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700">
                                                @if ($lesson->created_at)
                                                    <span data-local-datetime="{{ $lesson->created_at->toIso8601String() }}">
                                                        {{ $lesson->created_at->format('d/m/Y H:i') }}
                                                    </span>
                                                @else
                                                    Sin fecha
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-6">
                                        @if ($lesson->active)
                                            <a href="{{ route('student.courses.lessons.show', [$course, $lesson]) }}"
                                               class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                Ver lección
                                            </a>
                                        @else
                                            <span class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-gray-100 text-gray-500 text-sm font-black border border-gray-200">
                                                Lección no disponible
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Tabla moderna para escritorio --}}
                    <div class="hidden xl:block bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-[#692C93]"></div>

                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 4h4a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                        Contenido
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Lista de lecciones
                                    </h3>
                                </div>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="min-w-full">
                                    <thead>
                                        <tr class="bg-[#F9F5FC] border border-[#E8D8F2]">
                                            <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider rounded-l-2xl">
                                                Prioridad
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Lección
                                            </th>

                                            <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Preguntas
                                            </th>

                                            <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Estado
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Video
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Registro
                                            </th>

                                            <th class="px-5 py-4 text-right text-xs font-black text-[#692C93] uppercase tracking-wider rounded-r-2xl">
                                                Acción
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-[#E8D8F2]">
                                        @foreach ($lessonsList as $lesson)
                                            @php
                                                $lessonQuestionsCount = $lesson->questions ? $lesson->questions->count() : 0;
                                                $activeQuestionsCount = $lesson->questions ? $lesson->questions->where('active', true)->count() : 0;
                                            @endphp

                                            <tr class="hover:bg-[#FDFBFF] transition">
                                                {{-- Prioridad --}}
                                                <td class="px-5 py-5 align-top text-center">
                                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                                        {{ $lesson->priority ?? 'N/A' }}
                                                    </span>
                                                </td>

                                                {{-- Lección --}}
                                                <td class="px-5 py-5 align-top">
                                                    <div class="flex items-start gap-3">
                                                        <div class="w-11 h-11 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center shrink-0">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                                                 viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                      d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 4h4a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                            </svg>
                                                        </div>

                                                        <div class="max-w-xl">
                                                            <p class="text-sm font-black text-gray-900">
                                                                {{ $lesson->title ?? 'Lección sin título' }}
                                                            </p>

                                                            <p class="mt-1 text-sm text-gray-700 leading-relaxed">
                                                                {{ $lesson->description ? \Illuminate\Support\Str::limit($lesson->description, 130) : 'Esta lección no tiene descripción registrada.' }}
                                                            </p>

                                                            <p class="mt-2 text-xs text-gray-500">
                                                                Lección #{{ $lesson->id }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>

                                                {{-- Preguntas --}}
                                                <td class="px-5 py-5 align-top text-center">
                                                    <div class="flex flex-col items-center gap-2">
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                                            {{ $lessonQuestionsCount }} preguntas
                                                        </span>

                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                            {{ $activeQuestionsCount }} activas
                                                        </span>
                                                    </div>
                                                </td>

                                                {{-- Estado --}}
                                                <td class="px-5 py-5 align-top text-center">
                                                    @if ($lesson->active)
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                            Disponible
                                                        </span>
                                                    @else
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                            No disponible
                                                        </span>
                                                    @endif
                                                </td>

                                                {{-- Video --}}
                                                <td class="px-5 py-5 align-top">
                                                    @if (!empty($lesson->video_url))
                                                        <a href="{{ $lesson->video_url }}"
                                                           target="_blank"
                                                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-blue-100 text-blue-700 text-xs font-black hover:bg-blue-200 transition">
                                                            Ver video
                                                        </a>
                                                    @else
                                                        <span class="text-sm text-gray-500">
                                                            Sin video
                                                        </span>
                                                    @endif
                                                </td>

                                                {{-- Registro --}}
                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm text-gray-700">
                                                        @if ($lesson->created_at)
                                                            <span data-local-datetime="{{ $lesson->created_at->toIso8601String() }}">
                                                                {{ $lesson->created_at->format('d/m/Y H:i') }}
                                                            </span>
                                                        @else
                                                            Sin fecha
                                                        @endif
                                                    </p>
                                                </td>

                                                {{-- Acción --}}
                                                <td class="px-5 py-5 align-top text-right">
                                                    @if ($lesson->active)
                                                        <a href="{{ route('student.courses.lessons.show', [$course, $lesson]) }}"
                                                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                            Ver lección
                                                        </a>
                                                    @else
                                                        <span class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-gray-100 text-gray-500 text-xs font-black border border-gray-200">
                                                            No disponible
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Paginación --}}
                    @if (method_exists($lessonsList, 'links'))
                        <div class="mt-8">
                            {{ $lessonsList->links() }}
                        </div>
                    @endif
                @else
                    <div class="bg-white rounded-3xl border border-dashed border-[#D8BFE8] shadow-sm p-10 text-center">
                        <div class="mx-auto w-20 h-20 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-5">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 4h4a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-black text-gray-900">
                            No hay lecciones disponibles
                        </h3>

                        <p class="text-gray-600 mt-2 max-w-xl mx-auto">
                            Este curso todavía no tiene lecciones activas para estudiantes.
                        </p>

                        <div class="mt-6 flex flex-col sm:flex-row justify-center gap-3">
                            <a href="{{ route('student.courses.show', $course) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Ver curso
                            </a>

                            <a href="{{ route('student.courses.my') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                Mis cursos
                            </a>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>