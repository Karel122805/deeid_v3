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
                    $questionsCount = $lesson->questions ? $lesson->questions->count() : 0;
                    $activeQuestionsCount = $lesson->questions ? $lesson->questions->where('active', true)->count() : 0;
                    $inactiveQuestionsCount = $lesson->questions ? $lesson->questions->where('active', false)->count() : 0;
                @endphp

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 4h4a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>

                        Detalle de lección
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Lección #{{ $lesson->id }}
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
                                        {{ $lesson->title }}
                                    </h2>

                                    <p class="mt-3 text-sm text-white/75 break-all">
                                        {{ $lesson->slug ?? 'Sin slug' }}
                                    </p>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-7">
                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Estado actual
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $lesson->active ? 'Activa' : 'Inactiva' }}
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Prioridad
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $lesson->priority }}
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Preguntas
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $questionsCount }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Icono --}}
                                <div class="lg:col-span-1">
                                    <div class="h-full rounded-3xl bg-white/10 border border-white/20 p-3 shadow-xl shadow-purple-950/20">
                                        <div class="h-64 lg:h-full min-h-[260px] rounded-2xl bg-white/10 border border-white/20 flex flex-col items-center justify-center text-center px-5">
                                            <div class="w-20 h-20 rounded-3xl bg-white/15 border border-white/20 flex items-center justify-center mb-4">
                                                <svg class="w-11 h-11" fill="none" stroke="currentColor" stroke-width="2"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 4h4a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                </svg>
                                            </div>

                                            <p class="text-sm font-black text-white">
                                                Lección académica
                                            </p>

                                            <p class="mt-2 text-xs text-white/70 leading-relaxed">
                                                Contenido educativo registrado dentro del curso.
                                            </p>

                                            <div class="mt-5 flex flex-wrap justify-center gap-2">
                                                @if ($lesson->active)
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                        Activa
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                        Inactiva
                                                    </span>
                                                @endif

                                                @if ($lesson->video_url)
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                                        Con video
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-gray-100 text-gray-700">
                                                        Sin video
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
                                      d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            </svg>

                            Información principal
                        </div>

                        <h3 class="text-3xl font-black text-gray-900">
                            {{ $lesson->title }}
                        </h3>

                        <div class="mt-5 rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                            <p class="text-base text-gray-800 leading-relaxed whitespace-pre-line">
                                {{ $lesson->description ?? 'Esta lección no tiene descripción registrada.' }}
                            </p>
                        </div>

                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('admin.courses.lessons.index', $course) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver a lecciones
                            </a>

                            <a href="{{ route('admin.courses.lessons.edit', [$course, $lesson]) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-amber-500 text-white text-sm font-black hover:bg-amber-600 transition">
                                Editar lección
                            </a>

                            <a href="{{ route('admin.lessons.questions.index', $lesson) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                Preguntas
                            </a>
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
                                      d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.672 2.83-.767.203-1.328.89-1.328 1.684V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-blue-700">
                            Preguntas totales
                        </p>

                        <p class="text-4xl font-black text-blue-800 mt-2">
                            {{ $questionsCount }}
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
                            Preguntas activas
                        </p>

                        <p class="text-4xl font-black text-emerald-800 mt-2">
                            {{ $activeQuestionsCount }}
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-rose-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-rose-700">
                            Preguntas inactivas
                        </p>

                        <p class="text-4xl font-black text-rose-800 mt-2">
                            {{ $inactiveQuestionsCount }}
                        </p>
                    </div>
                </div>

                {{-- Detalles --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

                    {{-- Datos de la lección --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-[#692C93]"></div>

                        <div class="p-6 sm:p-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 4h4a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.35em]">
                                        Lección
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Datos de la lección
                                    </h3>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Título
                                    </p>

                                    <p class="mt-2 text-base font-black text-gray-900">
                                        {{ $lesson->title }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Slug
                                    </p>

                                    <p class="mt-2 text-base text-gray-900 break-all">
                                        {{ $lesson->slug ?? 'Sin slug' }}
                                    </p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Prioridad
                                        </p>

                                        <p class="mt-2 text-3xl font-black text-[#692C93]">
                                            {{ $lesson->priority }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Estado
                                        </p>

                                        <div class="mt-2">
                                            @if ($lesson->active)
                                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                    Activa
                                                </span>
                                            @else
                                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                    Inactiva
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Curso y video --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-blue-500"></div>

                        <div class="p-6 sm:p-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-blue-700 uppercase tracking-[0.35em]">
                                        Curso y video
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Relación académica
                                    </h3>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Curso
                                    </p>

                                    <p class="mt-2 text-base font-black text-gray-900">
                                        {{ $course->name }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Video
                                    </p>

                                    @if ($lesson->video_url)
                                        <a href="{{ $lesson->video_url }}"
                                           target="_blank"
                                           class="mt-2 inline-flex text-base font-black text-blue-700 hover:text-blue-900 break-all">
                                            {{ $lesson->video_url }}
                                        </a>
                                    @else
                                        <p class="mt-2 text-base text-gray-600">
                                            Sin video registrado.
                                        </p>
                                    @endif
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Descripción del curso
                                    </p>

                                    <p class="mt-2 text-sm text-gray-700 leading-relaxed">
                                        {{ $course->description ?? 'El curso no tiene descripción registrada.' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Preguntas relacionadas --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2 bg-[#692C93]"></div>

                    <div class="p-6 sm:p-8">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.672 2.83-.767.203-1.328.89-1.328 1.684V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.35em]">
                                        Evaluación
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Preguntas relacionadas
                                    </h3>

                                    <p class="text-sm text-gray-600 mt-1">
                                        Administra las preguntas asignadas a esta lección.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('admin.lessons.questions.index', $lesson) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                Administrar preguntas
                            </a>
                        </div>

                        @if ($lesson->questions->count())
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                @foreach ($lesson->questions as $question)
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <div class="flex items-start justify-between gap-4">
                                            <div class="min-w-0 flex-1">
                                                <p class="text-base font-black text-gray-900 leading-relaxed">
                                                    {{ $question->question ?? 'Pregunta sin texto' }}
                                                </p>

                                                <p class="mt-2 text-xs text-gray-500">
                                                    Prioridad: {{ $question->priority ?? 'N/A' }}
                                                </p>

                                                <p class="mt-1 text-xs text-gray-500">
                                                    Registrada:
                                                    @if ($question->created_at)
                                                        <span data-local-datetime="{{ $question->created_at->toIso8601String() }}">
                                                            {{ $question->created_at->format('d/m/Y H:i') }}
                                                        </span>
                                                    @else
                                                        Sin fecha
                                                    @endif
                                                </p>
                                            </div>

                                            @if ($question->active)
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700 shrink-0">
                                                    Activa
                                                </span>
                                            @else
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-rose-100 text-rose-700 shrink-0">
                                                    Inactiva
                                                </span>
                                            @endif
                                        </div>

                                        <div class="mt-4">
                                            <a href="{{ route('admin.lessons.questions.show', [$lesson, $question]) }}"
                                               class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                Ver pregunta
                                            </a>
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
                                              d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.672 2.83-.767.203-1.328.89-1.328 1.684V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                    </svg>
                                </div>

                                <h3 class="text-xl font-black text-gray-900">
                                    Esta lección todavía no tiene preguntas
                                </h3>

                                <p class="text-sm text-gray-500 mt-2">
                                    Cuando registres preguntas, aparecerán en esta sección.
                                </p>

                                <div class="mt-6">
                                    <a href="{{ route('admin.lessons.questions.index', $lesson) }}"
                                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                        Administrar preguntas
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Fechas --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2 bg-amber-500"></div>

                    <div class="p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M8 7V3m8 4V3M5 11h14M7 21h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2z" />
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
                                    Creada
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900">
                                    @if ($lesson->created_at)
                                        <span data-local-datetime="{{ $lesson->created_at->toIso8601String() }}">
                                            {{ $lesson->created_at->format('d/m/Y H:i') }}
                                        </span>
                                    @else
                                        No disponible
                                    @endif
                                </p>
                            </div>

                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Última actualización
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900">
                                    @if ($lesson->updated_at)
                                        <span data-local-datetime="{{ $lesson->updated_at->toIso8601String() }}">
                                            {{ $lesson->updated_at->format('d/m/Y H:i') }}
                                        </span>
                                    @else
                                        No disponible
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
                            <a href="{{ route('admin.courses.lessons.edit', [$course, $lesson]) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-amber-500 text-white text-sm font-black hover:bg-amber-600 transition">
                                Editar lección
                            </a>

                            <a href="{{ route('admin.lessons.questions.index', $lesson) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                Administrar preguntas
                            </a>

                            <a href="{{ route('admin.courses.lessons.index', $course) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver a lecciones
                            </a>

                            <a href="{{ route('admin.courses.show', $course) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                Volver al curso
                            </a>

                            <form action="{{ route('admin.courses.lessons.destroy', [$course, $lesson]) }}"
                                  method="POST"
                                  onsubmit="return confirm('¿Seguro que deseas eliminar esta lección? Esta acción no se puede deshacer.');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                    Eliminar lección
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>