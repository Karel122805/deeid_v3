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
                    $correctAnswer = $correctAnswer ?? null;
                    $courseSummary = $courseSummary ?? [];
                    $lessonSummary = $lessonSummary ?? [];
                    $courseResults = $courseResults ?? collect();

                    $coursePercentage = $courseSummary['percentage'] ?? 0;
                    $lessonPercentage = $lessonSummary['percentage'] ?? 0;

                    $answeredAt = $result->answered_at ?? $result->created_at;
                @endphp

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 12l2 2 4-4M7 4h10a2 2 0 012 2v14l-7-3-7 3V6a2 2 0 012-2z" />
                        </svg>

                        Detalle de resultado
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Resultado #{{ $result->id }}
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
                                        Resultado de pregunta
                                    </h2>

                                    <p class="mt-3 text-sm text-white/75 leading-relaxed">
                                        Aquí puedes revisar tu respuesta, la respuesta correcta y tu desempeño relacionado.
                                    </p>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-7">
                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Estado
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $result->is_correct ? 'Correcta' : 'Incorrecta' }}
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Puntaje
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $result->score ?? 0 }}
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Resultado
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                #{{ $result->id }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Estado visual --}}
                                <div class="lg:col-span-1">
                                    <div class="h-full rounded-3xl bg-white/10 border border-white/20 p-3 shadow-xl shadow-purple-950/20">
                                        <div class="h-64 lg:h-full min-h-[260px] rounded-2xl bg-white/10 border border-white/20 flex flex-col items-center justify-center text-center px-5">
                                            <div class="w-20 h-20 rounded-3xl {{ $result->is_correct ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }} flex items-center justify-center mb-4">
                                                @if ($result->is_correct)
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
                                                {{ $result->is_correct ? 'Respuesta correcta' : 'Respuesta incorrecta' }}
                                            </p>

                                            <p class="mt-2 text-xs text-white/70 leading-relaxed">
                                                Estado de la respuesta que registraste.
                                            </p>

                                            <div class="mt-5">
                                                @if ($result->is_correct)
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                        Correcta
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                        Incorrecta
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
                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                            </svg>

                            Información académica
                        </div>

                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                            <div>
                                <h3 class="text-3xl font-black text-gray-900">
                                    {{ $result->course?->name ?? 'Curso no disponible' }}
                                </h3>

                                <p class="mt-2 text-sm text-gray-600">
                                    Lección:
                                    <span class="font-black text-gray-900">
                                        {{ $result->lesson?->title ?? 'Lección no disponible' }}
                                    </span>
                                </p>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                @if ($result->is_correct)
                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                        Correcta
                                    </span>
                                @else
                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                        Incorrecta
                                    </span>
                                @endif

                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                    {{ $result->score ?? 0 }} puntos
                                </span>

                                @if ($answeredAt)
                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                        <span data-local-datetime="{{ $answeredAt->toIso8601String() }}">
                                            {{ $answeredAt->format('d/m/Y H:i') }}
                                        </span>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('student.results.index') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver a mis resultados
                            </a>

                            <a href="{{ route('student.advances.index') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                Ver mi avance
                            </a>

                            <a href="{{ route('student.dashboard') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                Panel
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Pregunta y respuestas --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

                    {{-- Pregunta --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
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
                                        Pregunta
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Pregunta respondida
                                    </h3>
                                </div>
                            </div>

                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-base font-black text-gray-900 leading-relaxed whitespace-pre-line">
                                    {{ $result->question?->question ?? $result->question?->title ?? 'Pregunta no disponible' }}
                                </p>

                                @if (!empty($result->question?->description))
                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        {{ $result->question->description }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Respuestas --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 {{ $result->is_correct ? 'bg-emerald-500' : 'bg-rose-500' }}"></div>

                        <div class="p-6 sm:p-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl {{ $result->is_correct ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }} flex items-center justify-center">
                                    @if ($result->is_correct)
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
                                    <p class="text-xs font-black {{ $result->is_correct ? 'text-emerald-700' : 'text-rose-700' }} uppercase tracking-[0.35em]">
                                        Respuesta
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Respuesta registrada
                                    </h3>
                                </div>
                            </div>

                            <div class="space-y-5">
                                <div class="rounded-3xl border {{ $result->is_correct ? 'border-emerald-200 bg-emerald-50' : 'border-rose-200 bg-rose-50' }} p-5">
                                    <p class="text-xs font-black {{ $result->is_correct ? 'text-emerald-700' : 'text-rose-700' }} uppercase tracking-wide">
                                        Tu respuesta
                                    </p>

                                    <p class="mt-2 text-base font-black {{ $result->is_correct ? 'text-emerald-900' : 'text-rose-900' }} leading-relaxed">
                                        {{ $result->answer?->answer ?? $result->answer?->content ?? 'Respuesta no disponible' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-5">
                                    <p class="text-xs font-black text-emerald-700 uppercase tracking-wide">
                                        Respuesta correcta
                                    </p>

                                    <p class="mt-2 text-base font-black text-emerald-900 leading-relaxed">
                                        @if ($correctAnswer)
                                            {{ $correctAnswer->answer ?? $correctAnswer->content ?? 'Respuesta correcta no disponible' }}
                                        @elseif ($result->is_correct)
                                            {{ $result->answer?->answer ?? $result->answer?->content ?? 'Respuesta correcta no disponible' }}
                                        @else
                                            No se encontró la respuesta correcta registrada.
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Opciones de la pregunta --}}
                @if ($result->question?->answers && $result->question->answers->count() > 0)
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                        <div class="h-2 bg-blue-500"></div>

                        <div class="p-6 sm:p-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M5 13l4 4L19 7M9 5h10a2 2 0 012 2v12a2 2 0 01-2 2H9a2 2 0 01-2-2v-2M5 7h.01M5 11h.01" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-blue-700 uppercase tracking-[0.35em]">
                                        Opciones
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Opciones de la pregunta
                                    </h3>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                @foreach ($result->question->answers as $answer)
                                    @php
                                        $isSelected = (int) $answer->id === (int) $result->answer_id;
                                        $isCorrect = (bool) $answer->is_correct;
                                    @endphp

                                    <div class="rounded-3xl border p-5
                                        @if ($isCorrect)
                                            border-emerald-200 bg-emerald-50
                                        @elseif ($isSelected)
                                            border-rose-200 bg-rose-50
                                        @else
                                            border-[#E8D8F2] bg-[#FDFBFF]
                                        @endif">
                                        <p class="text-base font-black leading-relaxed
                                            @if ($isCorrect)
                                                text-emerald-900
                                            @elseif ($isSelected)
                                                text-rose-900
                                            @else
                                                text-gray-900
                                            @endif">
                                            {{ $answer->answer ?? $answer->content ?? 'Respuesta sin texto' }}
                                        </p>

                                        <div class="mt-4 flex flex-wrap gap-2">
                                            @if ($isSelected)
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                                    Tu elección
                                                </span>
                                            @endif

                                            @if ($isCorrect)
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                    Correcta
                                                </span>
                                            @endif

                                            @if (! $isSelected && ! $isCorrect)
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-gray-100 text-gray-700">
                                                    Opción
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Resumen curso y lección --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

                    {{-- Resumen del curso --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-[#692C93]"></div>

                        <div class="p-6 sm:p-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.35em]">
                                        Curso
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Resumen del curso
                                    </h3>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-black text-gray-700">
                                        Porcentaje
                                    </span>

                                    <span class="font-black text-[#692C93]">
                                        {{ $coursePercentage }}%
                                    </span>
                                </div>

                                <div class="w-full h-3 bg-[#F1E3FA] rounded-full overflow-hidden">
                                    <div class="h-3 bg-[#692C93] rounded-full"
                                         style="width: {{ min($coursePercentage, 100) }}%;">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 grid grid-cols-3 gap-2 text-center">
                                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-3">
                                    <p class="text-2xl font-black text-emerald-800">
                                        {{ $courseSummary['correct'] ?? 0 }}
                                    </p>

                                    <p class="text-xs font-bold text-emerald-700">
                                        Correctas
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-rose-50 border border-rose-200 p-3">
                                    <p class="text-2xl font-black text-rose-800">
                                        {{ $courseSummary['incorrect'] ?? 0 }}
                                    </p>

                                    <p class="text-xs font-bold text-rose-700">
                                        Incorrectas
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-blue-50 border border-blue-200 p-3">
                                    <p class="text-2xl font-black text-blue-800">
                                        {{ $courseSummary['score'] ?? 0 }}
                                    </p>

                                    <p class="text-xs font-bold text-blue-700">
                                        Puntos
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Resumen de la lección --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-blue-500"></div>

                        <div class="p-6 sm:p-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 4h4a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-blue-700 uppercase tracking-[0.35em]">
                                        Lección
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Resumen de la lección
                                    </h3>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-black text-gray-700">
                                        Porcentaje
                                    </span>

                                    <span class="font-black text-blue-700">
                                        {{ $lessonPercentage }}%
                                    </span>
                                </div>

                                <div class="w-full h-3 bg-blue-100 rounded-full overflow-hidden">
                                    <div class="h-3 bg-blue-600 rounded-full"
                                         style="width: {{ min($lessonPercentage, 100) }}%;">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 grid grid-cols-3 gap-2 text-center">
                                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-3">
                                    <p class="text-2xl font-black text-emerald-800">
                                        {{ $lessonSummary['correct'] ?? 0 }}
                                    </p>

                                    <p class="text-xs font-bold text-emerald-700">
                                        Correctas
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-rose-50 border border-rose-200 p-3">
                                    <p class="text-2xl font-black text-rose-800">
                                        {{ $lessonSummary['incorrect'] ?? 0 }}
                                    </p>

                                    <p class="text-xs font-bold text-rose-700">
                                        Incorrectas
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-blue-50 border border-blue-200 p-3">
                                    <p class="text-2xl font-black text-blue-800">
                                        {{ $lessonSummary['score'] ?? 0 }}
                                    </p>

                                    <p class="text-xs font-bold text-blue-700">
                                        Puntos
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Historial del mismo curso --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2 bg-[#692C93]"></div>

                    <div class="p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M9 17v-6a2 2 0 012-2h8M9 17H5a2 2 0 01-2-2V5a2 2 0 012-2h8a2 2 0 012 2v4" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.35em]">
                                    Historial
                                </p>

                                <h3 class="text-2xl font-black text-gray-900">
                                    Respuestas registradas en este curso
                                </h3>

                                <p class="text-sm text-gray-600 mt-1">
                                    Historial de respuestas relacionadas con el curso actual.
                                </p>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="bg-[#F9F5FC] border border-[#E8D8F2]">
                                        <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider rounded-l-2xl">
                                            Lección
                                        </th>

                                        <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                            Pregunta
                                        </th>

                                        <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                            Respuesta
                                        </th>

                                        <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider">
                                            Estado
                                        </th>

                                        <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider">
                                            Puntos
                                        </th>

                                        <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                            Fecha
                                        </th>

                                        <th class="px-5 py-4 text-right text-xs font-black text-[#692C93] uppercase tracking-wider rounded-r-2xl">
                                            Acción
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-[#E8D8F2]">
                                    @forelse ($courseResults as $courseResult)
                                        @php
                                            $courseResultDate = $courseResult->answered_at ?? $courseResult->created_at;
                                        @endphp

                                        <tr class="{{ $courseResult->id === $result->id ? 'bg-[#F8F0FC]' : 'hover:bg-[#FDFBFF]' }} transition">
                                            <td class="px-5 py-5 align-top">
                                                <p class="text-sm font-black text-gray-900">
                                                    {{ $courseResult->lesson?->title ?? 'Lección no disponible' }}
                                                </p>
                                            </td>

                                            <td class="px-5 py-5 align-top max-w-xs">
                                                <p class="text-sm text-gray-800 leading-relaxed">
                                                    {{ $courseResult->question?->question ?? $courseResult->question?->title ?? 'Pregunta no disponible' }}
                                                </p>
                                            </td>

                                            <td class="px-5 py-5 align-top max-w-xs">
                                                <p class="text-sm text-gray-700 leading-relaxed">
                                                    {{ $courseResult->answer?->answer ?? $courseResult->answer?->content ?? 'Respuesta no disponible' }}
                                                </p>
                                            </td>

                                            <td class="px-5 py-5 align-top text-center">
                                                @if ($courseResult->is_correct)
                                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                        Correcta
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                        Incorrecta
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-5 py-5 align-top text-center">
                                                <span class="inline-flex items-center justify-center min-w-10 px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-black">
                                                    {{ $courseResult->score ?? 0 }}
                                                </span>
                                            </td>

                                            <td class="px-5 py-5 align-top">
                                                <p class="text-sm text-gray-700">
                                                    @if ($courseResultDate)
                                                        <span data-local-datetime="{{ $courseResultDate->toIso8601String() }}">
                                                            {{ $courseResultDate->format('d/m/Y H:i') }}
                                                        </span>
                                                    @else
                                                        Sin fecha
                                                    @endif
                                                </p>
                                            </td>

                                            <td class="px-5 py-5 align-top text-right">
                                                @if ($courseResult->id === $result->id)
                                                    <span class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#F1E3FA] text-[#692C93] text-xs font-black border border-[#E3C8F2]">
                                                        Actual
                                                    </span>
                                                @else
                                                    <a href="{{ route('student.results.show', $courseResult) }}"
                                                       class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                        Ver
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-5 py-10 text-center text-sm text-gray-500">
                                                No hay más resultados registrados para este curso.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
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
                            <a href="{{ route('student.results.index') }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver a mis resultados
                            </a>

                            <a href="{{ route('student.advances.index') }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                Ver mi avance
                            </a>

                            <a href="{{ route('student.courses.my') }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                Mis cursos inscritos
                            </a>

                            <a href="{{ route('student.dashboard') }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                Volver al panel
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>