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

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 17v-6a2 2 0 012-2h8M9 17H5a2 2 0 01-2-2V7a2 2 0 012-2h4m0 12l4 4m0 0l4-4m-4 4V9" />
                        </svg>

                        Resultados
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Detalle del resultado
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
                                        Resultado #{{ $result->id }}
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Consulta la pregunta, respuesta elegida, respuesta correcta y desempeño relacionado del estudiante.
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        <a href="{{ route('admin.results.index') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver resultados
                                        </a>

                                        <a href="{{ route('admin.advances.index') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Ver avances
                                        </a>

                                        <a href="{{ route('admin.dashboard') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-800 text-white text-sm font-black hover:bg-gray-900 transition">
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
                                @if ($result->is_correct)
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M5 13l4 4L19 7" />
                                    </svg>
                                @else
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                @endif
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Estado de la respuesta
                            </p>

                            <p class="mt-2 text-3xl font-black leading-tight">
                                @if ($result->is_correct)
                                    Correcta
                                @else
                                    Incorrecta
                                @endif
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                Puntaje obtenido: {{ $result->score ?? 0 }}
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Contenido principal --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                    {{-- Columna principal --}}
                    <div class="lg:col-span-2 space-y-6">

                        {{-- Estudiante y contexto --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6 sm:p-8">
                                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-5">
                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                            Estudiante
                                        </p>

                                        <h3 class="mt-2 text-2xl font-black text-gray-900">
                                            {{ $result->student?->user?->name ?? 'Sin nombre' }}
                                            {{ $result->student?->user?->last_name ?? '' }}
                                        </h3>

                                        <p class="mt-2 text-sm text-gray-600 break-all">
                                            {{ $result->student?->user?->email ?? 'Sin correo' }}
                                        </p>
                                    </div>

                                    <div>
                                        @if ($result->is_correct)
                                            <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                Respuesta correcta
                                            </span>
                                        @else
                                            <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                Respuesta incorrecta
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Curso
                                        </p>

                                        <p class="mt-2 text-sm font-black text-gray-900">
                                            {{ $result->course?->name ?? 'Sin curso' }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Lección
                                        </p>

                                        <p class="mt-2 text-sm font-black text-gray-900">
                                            {{ $result->lesson?->title ?? 'Sin lección' }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Puntaje
                                        </p>

                                        <p class="mt-2 text-3xl font-black text-blue-700">
                                            {{ $result->score ?? 0 }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Pregunta --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-blue-500"></div>

                            <div class="p-6 sm:p-8">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-blue-700 uppercase tracking-[0.20em]">
                                            Pregunta
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Pregunta evaluada
                                        </h3>
                                    </div>
                                </div>

                                <div class="rounded-3xl border border-[#E8D8F2] bg-[#FDFBFF] p-5">
                                    <p class="text-lg font-black text-gray-900 leading-relaxed">
                                        {{ $result->question?->question ?? $result->question?->title ?? 'Sin pregunta registrada' }}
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
                            <div class="h-2 bg-emerald-500"></div>

                            <div class="p-6 sm:p-8">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M9 12l2 2 4-4M7 4h10a2 2 0 012 2v14l-7-3-7 3V6a2 2 0 012-2z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-emerald-700 uppercase tracking-[0.20em]">
                                            Respuestas
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Respuesta registrada
                                        </h3>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div class="rounded-3xl border p-5
                                        @if ($result->is_correct)
                                            border-emerald-200 bg-emerald-50
                                        @else
                                            border-rose-200 bg-rose-50
                                        @endif">
                                        <p class="text-xs font-black uppercase tracking-wide
                                            @if ($result->is_correct)
                                                text-emerald-700
                                            @else
                                                text-rose-700
                                            @endif">
                                            Respuesta elegida
                                        </p>

                                        <p class="mt-2 text-base font-black
                                            @if ($result->is_correct)
                                                text-emerald-900
                                            @else
                                                text-rose-900
                                            @endif">
                                            {{ $result->answer?->answer ?? $result->answer?->content ?? 'Sin respuesta registrada' }}
                                        </p>

                                        <p class="mt-2 text-sm
                                            @if ($result->is_correct)
                                                text-emerald-700
                                            @else
                                                text-rose-700
                                            @endif">
                                            Esta fue la respuesta seleccionada por el estudiante.
                                        </p>
                                    </div>

                                    <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-5">
                                        <p class="text-xs font-black text-emerald-700 uppercase tracking-wide">
                                            Respuesta correcta
                                        </p>

                                        <p class="mt-2 text-base font-black text-emerald-900">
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

                                @if ($result->question?->answers && $result->question->answers->count() > 0)
                                    <div class="mt-6">
                                        <h4 class="text-lg font-black text-gray-900 mb-4">
                                            Opciones de la pregunta
                                        </h4>

                                        <div class="space-y-3">
                                            @foreach ($result->question->answers as $answer)
                                                @php
                                                    $isSelected = (int) $answer->id === (int) $result->answer_id;
                                                    $isCorrect = (bool) $answer->is_correct;
                                                @endphp

                                                <div class="rounded-3xl border p-4
                                                    @if ($isCorrect)
                                                        border-emerald-200 bg-emerald-50
                                                    @elseif ($isSelected)
                                                        border-rose-200 bg-rose-50
                                                    @else
                                                        border-[#E8D8F2] bg-[#FDFBFF]
                                                    @endif">
                                                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                                                        <p class="text-sm font-black
                                                            @if ($isCorrect)
                                                                text-emerald-900
                                                            @elseif ($isSelected)
                                                                text-rose-900
                                                            @else
                                                                text-gray-800
                                                            @endif">
                                                            {{ $answer->answer ?? $answer->content ?? 'Respuesta sin texto' }}
                                                        </p>

                                                        <div class="flex flex-wrap items-center gap-2">
                                                            @if ($isSelected)
                                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                                                    Elegida
                                                                </span>
                                                            @endif

                                                            @if ($isCorrect)
                                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                                    Correcta
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>

                    {{-- Columna lateral --}}
                    <div class="space-y-6">

                        {{-- Resumen rápido --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-5">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M9 17v-6a2 2 0 012-2h8M9 17H5a2 2 0 01-2-2V7a2 2 0 012-2h4m0 12l4 4m0 0l4-4m-4 4V9" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                            Resumen
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Resumen rápido
                                        </h3>
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Estado
                                        </p>

                                        <div class="mt-2">
                                            @if ($result->is_correct)
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                    Correcta
                                                </span>
                                            @else
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                    Incorrecta
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Respondido
                                        </p>

                                        <p class="mt-2 text-sm font-bold text-gray-900">
                                            @if ($result->answered_at)
                                                <span data-local-datetime="{{ $result->answered_at->toIso8601String() }}">
                                                    {{ $result->answered_at->format('d/m/Y H:i') }}
                                                </span>
                                            @elseif ($result->created_at)
                                                <span data-local-datetime="{{ $result->created_at->toIso8601String() }}">
                                                    {{ $result->created_at->format('d/m/Y H:i') }}
                                                </span>
                                            @else
                                                No disponible
                                            @endif
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            ID estudiante
                                        </p>

                                        <p class="mt-2 text-sm font-black text-gray-900">
                                            {{ $result->student?->id ?? 'No disponible' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Este estudiante en este curso --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-blue-500"></div>

                            <div class="p-6">
                                <h3 class="text-xl font-black text-gray-900 mb-4">
                                    Este estudiante en este curso
                                </h3>

                                @php
                                    $studentCoursePercentage = $studentCourseSummary['percentage'] ?? 0;
                                @endphp

                                <div class="mb-5">
                                    <div class="flex items-center justify-between text-sm mb-2">
                                        <span class="font-black text-gray-700">
                                            Porcentaje
                                        </span>

                                        <span class="font-black text-[#692C93]">
                                            {{ $studentCoursePercentage }}%
                                        </span>
                                    </div>

                                    <div class="w-full h-3 bg-[#E8D8F2] rounded-full overflow-hidden">
                                        <div class="h-3 bg-[#692C93] rounded-full"
                                             style="width: {{ min($studentCoursePercentage, 100) }}%;">
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-3 gap-2 text-center">
                                    <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-3">
                                        <p class="text-xl font-black text-emerald-700">
                                            {{ $studentCourseSummary['correct'] ?? 0 }}
                                        </p>

                                        <p class="text-xs text-emerald-700">
                                            Correctas
                                        </p>
                                    </div>

                                    <div class="rounded-2xl bg-rose-50 border border-rose-200 p-3">
                                        <p class="text-xl font-black text-rose-700">
                                            {{ $studentCourseSummary['incorrect'] ?? 0 }}
                                        </p>

                                        <p class="text-xs text-rose-700">
                                            Incorrectas
                                        </p>
                                    </div>

                                    <div class="rounded-2xl bg-blue-50 border border-blue-200 p-3">
                                        <p class="text-xl font-black text-blue-700">
                                            {{ $studentCourseSummary['score'] ?? 0 }}
                                        </p>

                                        <p class="text-xs text-blue-700">
                                            Puntos
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Acciones --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <h3 class="text-xl font-black text-gray-900 mb-4">
                                    Acciones
                                </h3>

                                <div class="space-y-3">
                                    <a href="{{ route('admin.results.index') }}"
                                       class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                        Volver a resultados
                                    </a>

                                    <a href="{{ route('admin.advances.index') }}"
                                       class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                        Ver avances
                                    </a>

                                    <form action="{{ route('admin.results.destroy', $result) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este resultado?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                            Eliminar resultado
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Resúmenes inferiores --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                    {{-- Resumen del estudiante --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-[#B15CE0]"></div>

                        <div class="p-6">
                            <h3 class="text-xl font-black text-gray-900 mb-4">
                                Desempeño total del estudiante
                            </h3>

                            @php
                                $studentPercentage = $studentSummary['percentage'] ?? 0;
                            @endphp

                            <div class="mb-5">
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-black text-gray-700">
                                        Porcentaje
                                    </span>

                                    <span class="font-black text-[#692C93]">
                                        {{ $studentPercentage }}%
                                    </span>
                                </div>

                                <div class="w-full h-3 bg-[#E8D8F2] rounded-full overflow-hidden">
                                    <div class="h-3 bg-[#692C93] rounded-full"
                                         style="width: {{ min($studentPercentage, 100) }}%;">
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-2 text-center">
                                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-3">
                                    <p class="text-xl font-black text-emerald-700">
                                        {{ $studentSummary['correct'] ?? 0 }}
                                    </p>
                                    <p class="text-xs text-emerald-700">Correctas</p>
                                </div>

                                <div class="rounded-2xl bg-rose-50 border border-rose-200 p-3">
                                    <p class="text-xl font-black text-rose-700">
                                        {{ $studentSummary['incorrect'] ?? 0 }}
                                    </p>
                                    <p class="text-xs text-rose-700">Incorrectas</p>
                                </div>

                                <div class="rounded-2xl bg-blue-50 border border-blue-200 p-3">
                                    <p class="text-xl font-black text-blue-700">
                                        {{ $studentSummary['score'] ?? 0 }}
                                    </p>
                                    <p class="text-xs text-blue-700">Puntos</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Resumen del curso --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-emerald-500"></div>

                        <div class="p-6">
                            <h3 class="text-xl font-black text-gray-900 mb-4">
                                Desempeño general del curso
                            </h3>

                            @php
                                $coursePercentage = $courseSummary['percentage'] ?? 0;
                            @endphp

                            <div class="mb-5">
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-black text-gray-700">
                                        Porcentaje
                                    </span>

                                    <span class="font-black text-[#692C93]">
                                        {{ $coursePercentage }}%
                                    </span>
                                </div>

                                <div class="w-full h-3 bg-[#E8D8F2] rounded-full overflow-hidden">
                                    <div class="h-3 bg-[#692C93] rounded-full"
                                         style="width: {{ min($coursePercentage, 100) }}%;">
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-2 text-center">
                                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-3">
                                    <p class="text-xl font-black text-emerald-700">
                                        {{ $courseSummary['correct'] ?? 0 }}
                                    </p>
                                    <p class="text-xs text-emerald-700">Correctas</p>
                                </div>

                                <div class="rounded-2xl bg-rose-50 border border-rose-200 p-3">
                                    <p class="text-xl font-black text-rose-700">
                                        {{ $courseSummary['incorrect'] ?? 0 }}
                                    </p>
                                    <p class="text-xs text-rose-700">Incorrectas</p>
                                </div>

                                <div class="rounded-2xl bg-blue-50 border border-blue-200 p-3">
                                    <p class="text-xl font-black text-blue-700">
                                        {{ $courseSummary['score'] ?? 0 }}
                                    </p>
                                    <p class="text-xs text-blue-700">Puntos</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Resumen de la lección --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-amber-500"></div>

                        <div class="p-6">
                            <h3 class="text-xl font-black text-gray-900 mb-4">
                                Desempeño general de la lección
                            </h3>

                            @php
                                $lessonPercentage = $lessonSummary['percentage'] ?? 0;
                            @endphp

                            <div class="mb-5">
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-black text-gray-700">
                                        Porcentaje
                                    </span>

                                    <span class="font-black text-[#692C93]">
                                        {{ $lessonPercentage }}%
                                    </span>
                                </div>

                                <div class="w-full h-3 bg-[#E8D8F2] rounded-full overflow-hidden">
                                    <div class="h-3 bg-[#692C93] rounded-full"
                                         style="width: {{ min($lessonPercentage, 100) }}%;">
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-2 text-center">
                                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-3">
                                    <p class="text-xl font-black text-emerald-700">
                                        {{ $lessonSummary['correct'] ?? 0 }}
                                    </p>
                                    <p class="text-xs text-emerald-700">Correctas</p>
                                </div>

                                <div class="rounded-2xl bg-rose-50 border border-rose-200 p-3">
                                    <p class="text-xl font-black text-rose-700">
                                        {{ $lessonSummary['incorrect'] ?? 0 }}
                                    </p>
                                    <p class="text-xs text-rose-700">Incorrectas</p>
                                </div>

                                <div class="rounded-2xl bg-blue-50 border border-blue-200 p-3">
                                    <p class="text-xl font-black text-blue-700">
                                        {{ $lessonSummary['score'] ?? 0 }}
                                    </p>
                                    <p class="text-xs text-blue-700">Puntos</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Tabla de resultados relacionados --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-10">
                    <div class="h-2 bg-[#692C93]"></div>

                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                    Registro
                                </p>

                                <h3 class="text-xl font-black text-gray-900">
                                    Respuestas del estudiante en este curso
                                </h3>

                                <p class="text-sm text-gray-600 mt-1">
                                    Historial de respuestas de este estudiante relacionadas con el curso actual.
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
                                    @forelse ($studentCourseResults as $courseResult)
                                        <tr class="{{ $courseResult->id === $result->id ? 'bg-[#F9F5FC]' : 'hover:bg-[#FDFBFF]' }} transition">
                                            <td class="px-5 py-5 align-top">
                                                <p class="text-sm font-black text-gray-900">
                                                    {{ $courseResult->lesson?->title ?? 'Sin lección' }}
                                                </p>
                                            </td>

                                            <td class="px-5 py-5 align-top max-w-xs">
                                                <p class="text-sm text-gray-800 leading-relaxed">
                                                    {{ $courseResult->question?->question ?? $courseResult->question?->title ?? 'Sin pregunta' }}
                                                </p>
                                            </td>

                                            <td class="px-5 py-5 align-top max-w-xs">
                                                <p class="text-sm text-gray-700 leading-relaxed">
                                                    {{ $courseResult->answer?->answer ?? $courseResult->answer?->content ?? 'Sin respuesta' }}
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
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                                    {{ $courseResult->score ?? 0 }}
                                                </span>
                                            </td>

                                            <td class="px-5 py-5 align-top">
                                                <p class="text-sm text-gray-700">
                                                    @if ($courseResult->answered_at)
                                                        <span data-local-datetime="{{ $courseResult->answered_at->toIso8601String() }}">
                                                            {{ $courseResult->answered_at->format('d/m/Y H:i') }}
                                                        </span>
                                                    @elseif ($courseResult->created_at)
                                                        <span data-local-datetime="{{ $courseResult->created_at->toIso8601String() }}">
                                                            {{ $courseResult->created_at->format('d/m/Y H:i') }}
                                                        </span>
                                                    @else
                                                        Sin fecha
                                                    @endif
                                                </p>
                                            </td>

                                            <td class="px-5 py-5 align-top text-right">
                                                @if ($courseResult->id === $result->id)
                                                    <span class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#F1E3FA] text-[#692C93] text-xs font-black border border-[#E8D8F2]">
                                                        Actual
                                                    </span>
                                                @else
                                                    <a href="{{ route('admin.results.show', $courseResult) }}"
                                                       class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                        Ver
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-5 py-14 text-center">
                                                <div class="mx-auto w-20 h-20 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-5">
                                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                                    </svg>
                                                </div>

                                                <h3 class="text-xl font-black text-gray-900">
                                                    No hay más resultados registrados
                                                </h3>

                                                <p class="mt-2 text-sm text-gray-500">
                                                    No hay más respuestas para este estudiante en este curso.
                                                </p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>