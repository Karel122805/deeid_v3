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
                    $questions = $lesson->questions ?? collect();
                    $activeQuestions = $questions->where('active', true);
                    $activeQuestionsCount = $activeQuestions->count();

                    $questionsWithAnswersCount = $activeQuestions->filter(function ($question) {
                        return $question->answers
                            ? $question->answers->where('active', true)->count() > 0
                            : false;
                    })->count();

                    $teacherName = trim(($course->teacher?->user?->name ?? '') . ' ' . ($course->teacher?->user?->last_name ?? ''));

                    $lessonIsActive = (bool) ($lesson->active ?? true);

                    $lessonStatusLabel = $lessonIsActive ? 'Disponible' : 'No disponible';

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

                        Detalle de lección
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        {{ $lesson->title ?? 'Lección sin título' }}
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
                                        {{ $lesson->title ?? 'Lección sin título' }}
                                    </h2>

                                    <p class="mt-3 text-sm text-white/75 leading-relaxed">
                                        Curso:
                                        <span class="font-black">
                                            {{ $course->name ?? 'Curso no disponible' }}
                                        </span>
                                    </p>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-7">
                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Estado
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $lessonStatusLabel }}
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Preguntas activas
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $activeQuestionsCount }}
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Prioridad
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $lesson->priority ?? 'N/A' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Icono / video --}}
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
                                                Contenido de lección
                                            </p>

                                            <p class="mt-2 text-xs text-white/70 leading-relaxed">
                                                Revisa el material y responde las preguntas disponibles.
                                            </p>

                                            <div class="mt-5 flex flex-wrap justify-center gap-2">
                                                @if ($lessonIsActive)
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                        Disponible
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                        No disponible
                                                    </span>
                                                @endif

                                                @if (!empty($lesson->video_url))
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

                    {{-- Contenido principal --}}
                    <div class="p-7 sm:p-8">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#F1E3FA] text-[#692C93] text-sm font-black mb-5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            </svg>

                            Información de la lección
                        </div>

                        <h3 class="text-3xl font-black text-gray-900">
                            {{ $lesson->title ?? 'Lección sin título' }}
                        </h3>

                        <div class="mt-4 flex flex-wrap gap-2">
                            @if ($lessonIsActive)
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                    Disponible
                                </span>
                            @else
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                    No disponible
                                </span>
                            @endif

                            <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                {{ $activeQuestionsCount }} preguntas activas
                            </span>

                            <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                Prioridad {{ $lesson->priority ?? 'N/A' }}
                            </span>
                        </div>

                        <div class="mt-6 rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                            <p class="text-base text-gray-800 leading-relaxed whitespace-pre-line">
                                {{ $lesson->description ?? 'Esta lección no tiene descripción registrada.' }}
                            </p>
                        </div>

                        @if (!empty($lesson->video_url))
                            <div class="mt-6 rounded-3xl bg-blue-50 border border-blue-200 p-5">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div>
                                        <p class="text-xs font-black text-blue-700 uppercase tracking-wide">
                                            Video de apoyo
                                        </p>

                                        <p class="mt-1 text-sm text-blue-900 font-semibold">
                                            Esta lección tiene un video disponible.
                                        </p>
                                    </div>

                                    <a href="{{ $lesson->video_url }}"
                                       target="_blank"
                                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                        Abrir video
                                    </a>
                                </div>
                            </div>
                        @endif

                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('student.courses.lessons.index', $course) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Ver lecciones
                            </a>

                            <a href="{{ route('student.courses.show', $course) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                Volver al curso
                            </a>

                            <a href="{{ route('student.dashboard') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                Panel
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Métricas --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 4h4a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-[#692C93]">
                            Lección
                        </p>

                        <p class="text-4xl font-black text-gray-900 mt-2">
                            #{{ $lesson->id }}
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
                            {{ $activeQuestionsCount }}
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
                            Con respuestas
                        </p>

                        <p class="text-4xl font-black text-blue-800 mt-2">
                            {{ $questionsWithAnswersCount }}
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.16c.969 0 1.371 1.24.588 1.81l-3.365 2.444a1 1 0 00-.364 1.118l1.286 3.957c.3.921-.755 1.688-1.539 1.118l-3.365-2.444a1 1 0 00-1.176 0l-3.365 2.444c-.784.57-1.838-.197-1.539-1.118l1.286-3.957a1 1 0 00-.364-1.118L4.06 9.384c-.783-.57-.38-1.81.588-1.81h4.16a1 1 0 00.95-.69l1.286-3.957z" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-[#692C93]">
                            Prioridad
                        </p>

                        <p class="text-4xl font-black text-[#692C93] mt-2">
                            {{ $lesson->priority ?? 'N/A' }}
                        </p>
                    </div>
                </div>

                {{-- Preguntas --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2 bg-[#692C93]"></div>

                    <div class="p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6">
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
                                    Preguntas de la lección
                                </h3>

                                <p class="text-sm text-gray-600 mt-1">
                                    Responde las preguntas disponibles para registrar tus resultados.
                                </p>
                            </div>
                        </div>

                        @if ($activeQuestions->count())
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                @foreach ($activeQuestions as $question)
                                    @php
                                        $activeAnswersCount = $question->answers
                                            ? $question->answers->where('active', true)->count()
                                            : 0;
                                    @endphp

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <div class="flex items-start justify-between gap-4">
                                            <div class="min-w-0 flex-1">
                                                <p class="text-base font-black text-gray-900 leading-relaxed whitespace-pre-line">
                                                    {{ $question->question ?? 'Pregunta sin texto' }}
                                                </p>

                                                <p class="mt-2 text-xs text-gray-500">
                                                    Pregunta #{{ $question->id }}
                                                </p>
                                            </div>

                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700 shrink-0">
                                                Activa
                                            </span>
                                        </div>

                                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            <div class="rounded-2xl bg-white border border-[#E8D8F2] p-4">
                                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                    Respuestas disponibles
                                                </p>

                                                <p class="mt-1 text-2xl font-black text-gray-900">
                                                    {{ $activeAnswersCount }}
                                                </p>
                                            </div>

                                            <div class="rounded-2xl bg-white border border-[#E8D8F2] p-4">
                                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                    Estado
                                                </p>

                                                <p class="mt-1 text-sm font-black text-emerald-700">
                                                    Disponible
                                                </p>
                                            </div>
                                        </div>

                                        <div class="mt-5">
                                            @if ($activeAnswersCount > 0)
                                                <a href="{{ route('student.courses.lessons.questions.show', [$course, $lesson, $question]) }}"
                                                   class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                    Responder
                                                </a>
                                            @else
                                                <span class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-gray-100 text-gray-500 text-sm font-black border border-gray-200">
                                                    Sin respuestas disponibles
                                                </span>
                                            @endif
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
                                              d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.672 2.83-.767.203-1.328.89-1.328 1.684V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                    </svg>
                                </div>

                                <h3 class="text-xl font-black text-gray-900">
                                    Esta lección todavía no tiene preguntas activas
                                </h3>

                                <p class="text-gray-600 mt-2">
                                    Cuando haya preguntas disponibles, aparecerán en esta sección.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Información relacionada --}}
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
                                        Datos rápidos
                                    </h3>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Curso
                                    </p>

                                    <p class="mt-2 text-sm font-black text-gray-900">
                                        {{ $course->name ?? 'Curso no disponible' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Estado del curso
                                    </p>

                                    <p class="mt-2 text-sm font-black text-gray-900">
                                        {{ $courseStatusLabel }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Profesor --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-blue-500"></div>

                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-blue-700 uppercase tracking-[0.25em]">
                                        Profesor
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Responsable
                                    </h3>
                                </div>
                            </div>

                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-base font-black text-gray-900">
                                    {{ $teacherName !== '' ? $teacherName : 'Sin profesor' }}
                                </p>

                                <p class="mt-2 text-sm text-gray-600 break-all">
                                    {{ $course->teacher?->user?->email ?? 'Sin correo registrado' }}
                                </p>

                                <p class="mt-2 text-sm text-gray-500">
                                    {{ $course->teacher?->specialty ?? 'Sin especialidad registrada' }}
                                </p>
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
                                        Creada
                                    </p>

                                    <p class="mt-2 text-sm font-black text-gray-900">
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

                                    <p class="mt-2 text-sm font-black text-gray-900">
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
                            <a href="{{ route('student.courses.lessons.index', $course) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Ver todas las lecciones
                            </a>

                            <a href="{{ route('student.courses.show', $course) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                Volver al curso
                            </a>

                            <a href="{{ route('student.courses.my') }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                Mis cursos inscritos
                            </a>

                            <a href="{{ route('student.courses.index') }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                Cursos disponibles
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>