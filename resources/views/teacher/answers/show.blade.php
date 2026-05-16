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

                @php
                    $answerIsActive = (bool) ($answer->active ?? true);
                    $answerIsCorrect = (bool) ($answer->is_correct ?? false);

                    $answerText = $answer->answer
                        ?? $answer->content
                        ?? $answer->text
                        ?? 'Respuesta sin texto';

                    $questionText = $question->question
                        ?? $question->content
                        ?? $question->text
                        ?? 'Pregunta sin texto';
                @endphp

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 12l2 2 4-4M7 4h10a2 2 0 012 2v14l-7-3-7 3V6a2 2 0 012-2z" />
                        </svg>

                        Detalle de respuesta
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Respuesta #{{ $answer->id }}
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

                                <div class="lg:col-span-2">
                                    <p class="text-sm font-black uppercase tracking-[0.20em] text-white/80">
                                        DEEI V3
                                    </p>

                                    <h2 class="mt-3 text-3xl sm:text-4xl font-black leading-tight">
                                        Detalle de respuesta
                                    </h2>

                                    <p class="mt-3 text-sm text-white/75 leading-relaxed">
                                        Curso:
                                        <span class="font-black">
                                            {{ $course->name ?? 'Curso no disponible' }}
                                        </span>
                                    </p>

                                    <p class="mt-1 text-sm text-white/75 leading-relaxed">
                                        Lección:
                                        <span class="font-black">
                                            {{ $lesson->title ?? 'Lección no disponible' }}
                                        </span>
                                    </p>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-7">
                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Estado
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $answerIsActive ? 'Activa' : 'Inactiva' }}
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Tipo
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $answerIsCorrect ? 'Correcta' : 'Incorrecta' }}
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Prioridad
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $answer->priority ?? 'N/A' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="lg:col-span-1">
                                    <div class="h-full rounded-3xl bg-white/10 border border-white/20 p-3 shadow-xl shadow-purple-950/20">
                                        <div class="h-64 lg:h-full min-h-[260px] rounded-2xl bg-white/10 border border-white/20 flex flex-col items-center justify-center text-center px-5">
                                            <div class="w-20 h-20 rounded-3xl
                                                {{ $answerIsCorrect ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}
                                                flex items-center justify-center mb-4">
                                                @if ($answerIsCorrect)
                                                    <svg class="w-11 h-11" fill="none" stroke="currentColor" stroke-width="2"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M5 13l4 4L19 7" />
                                                    </svg>
                                                @else
                                                    <svg class="w-11 h-11" fill="none" stroke="currentColor" stroke-width="2"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                @endif
                                            </div>

                                            <p class="text-sm font-black text-white">
                                                {{ $answerIsCorrect ? 'Respuesta correcta' : 'Respuesta incorrecta' }}
                                            </p>

                                            <p class="mt-2 text-xs text-white/70 leading-relaxed">
                                                Esta respuesta pertenece a una pregunta de la lección seleccionada.
                                            </p>

                                            <div class="mt-5 flex flex-wrap justify-center gap-2">
                                                @if ($answerIsActive)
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
                    </div>

                    {{-- Contenido principal --}}
                    <div class="p-7 sm:p-8">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#F1E3FA] text-[#692C93] text-sm font-black mb-5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            </svg>

                            Información principal
                        </div>

                        <h3 class="text-2xl sm:text-3xl font-black text-gray-900 leading-relaxed">
                            {{ $answerText }}
                        </h3>

                        <div class="mt-4 flex flex-wrap gap-2">
                            @if ($answerIsCorrect)
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                    Correcta
                                </span>
                            @else
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                    Incorrecta
                                </span>
                            @endif

                            @if ($answerIsActive)
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                    Activa
                                </span>
                            @else
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-gray-100 text-gray-700">
                                    Inactiva
                                </span>
                            @endif

                            <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                Respuesta #{{ $answer->id }}
                            </span>
                        </div>

                        <div class="mt-6 rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                Pregunta relacionada
                            </p>

                            <p class="mt-2 text-base font-black text-gray-900 leading-relaxed whitespace-pre-line">
                                {{ $questionText }}
                            </p>
                        </div>

                        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Curso
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900">
                                    {{ $course->name ?? 'Curso no disponible' }}
                                </p>
                            </div>

                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Lección
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900">
                                    {{ $lesson->title ?? 'Lección no disponible' }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('teacher.courses.lessons.questions.answers.index', [$course, $lesson, $question]) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver a respuestas
                            </a>

                            <a href="{{ route('teacher.courses.lessons.questions.answers.edit', [$course, $lesson, $question, $answer]) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-amber-500 text-white text-sm font-black hover:bg-amber-600 transition">
                                Editar respuesta
                            </a>

                            <a href="{{ route('teacher.courses.lessons.questions.show', [$course, $lesson, $question]) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                Ver pregunta
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Información relacionada --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                    {{-- Datos --}}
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
                                        ID
                                    </p>

                                    <p class="mt-2 text-sm font-black text-gray-900">
                                        #{{ $answer->id }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Prioridad
                                    </p>

                                    <p class="mt-2 text-sm font-black text-gray-900">
                                        {{ $answer->priority ?? 'No registrada' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Estado --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 {{ $answerIsCorrect ? 'bg-emerald-500' : 'bg-rose-500' }}"></div>

                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl
                                    {{ $answerIsCorrect ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}
                                    flex items-center justify-center">
                                    @if ($answerIsCorrect)
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M5 13l4 4L19 7" />
                                        </svg>
                                    @else
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    @endif
                                </div>

                                <div>
                                    <p class="text-xs font-black uppercase tracking-[0.25em]
                                        {{ $answerIsCorrect ? 'text-emerald-700' : 'text-rose-700' }}">
                                        Evaluación
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Tipo de respuesta
                                    </h3>
                                </div>
                            </div>

                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-3xl font-black {{ $answerIsCorrect ? 'text-emerald-700' : 'text-rose-700' }}">
                                    {{ $answerIsCorrect ? 'Correcta' : 'Incorrecta' }}
                                </p>

                                <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                                    Esta clasificación se usa para calcular los resultados del estudiante.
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
                                        @if ($answer->created_at)
                                            <span data-local-datetime="{{ $answer->created_at->toIso8601String() }}">
                                                {{ $answer->created_at->format('d/m/Y H:i') }}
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
                                        @if ($answer->updated_at)
                                            <span data-local-datetime="{{ $answer->updated_at->toIso8601String() }}">
                                                {{ $answer->updated_at->format('d/m/Y H:i') }}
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
                            <a href="{{ route('teacher.courses.lessons.questions.answers.edit', [$course, $lesson, $question, $answer]) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-amber-500 text-white text-sm font-black hover:bg-amber-600 transition">
                                Editar respuesta
                            </a>

                            <a href="{{ route('teacher.courses.lessons.questions.answers.index', [$course, $lesson, $question]) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver a respuestas
                            </a>

                            <a href="{{ route('teacher.courses.lessons.questions.show', [$course, $lesson, $question]) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                Ver pregunta
                            </a>

                            <a href="{{ route('teacher.courses.lessons.show', [$course, $lesson]) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                Ver lección
                            </a>

                            <a href="{{ route('teacher.courses.show', $course) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                Volver al curso
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>