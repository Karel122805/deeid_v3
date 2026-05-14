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
                    $summary = $summary ?? [];
                    $courseSummaries = collect($courseSummaries ?? []);
                    $advances = $advances ?? collect();

                    $totalAdvances = $summary['total'] ?? 0;
                    $completedAdvances = $summary['completed'] ?? 0;
                    $inProgressAdvances = $summary['in_progress'] ?? 0;
                    $averageProgress = (int) ($summary['average_progress'] ?? 0);
                    $generalStatus = $summary['status'] ?? 'Sin avances';
                @endphp

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 19v-6a2 2 0 012-2h2a2 2 0 012 2v6m-8 0h8m-8 0H5a2 2 0 01-2-2V7a2 2 0 012-2h2m10 14h2a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                        </svg>

                        Estudiante
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Mi avance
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
                                        Avance del estudiante
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Consulta tu progreso general, cursos en proceso, lecciones completadas y el historial de avances registrados.
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        <a href="{{ route('student.results.index') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver mis resultados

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
                                          d="M9 19v-6a2 2 0 012-2h2a2 2 0 012 2v6m-8 0h8m-8 0H5a2 2 0 01-2-2V7a2 2 0 012-2h2m10 14h2a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Promedio general
                            </p>

                            <p class="mt-1 text-5xl font-black">
                                {{ $averageProgress }}%
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                Estado: <span class="font-black">{{ $generalStatus }}</span>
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
                                Seguimiento de progreso
                            </h3>

                            <p class="mt-2 text-sm leading-relaxed">
                                El avance se actualiza conforme revisas lecciones y respondes preguntas dentro de tus cursos inscritos.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Resumen rápido --}}
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4 mb-8">

                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-[#692C93]">
                            Avances
                        </p>

                        <p class="text-4xl font-black text-gray-900 mt-2">
                            {{ $totalAdvances }}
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
                            Completados
                        </p>

                        <p class="text-4xl font-black text-emerald-800 mt-2">
                            {{ $completedAdvances }}
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-amber-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-amber-700">
                            En proceso
                        </p>

                        <p class="text-4xl font-black text-amber-800 mt-2">
                            {{ $inProgressAdvances }}
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-blue-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 19v-6a2 2 0 012-2h2a2 2 0 012 2v6m-8 0h8m-8 0H5a2 2 0 01-2-2V7a2 2 0 012-2h2m10 14h2a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-blue-700">
                            Promedio
                        </p>

                        <p class="text-4xl font-black text-blue-800 mt-2">
                            {{ $averageProgress }}%
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 12l2 2 4-4M7 4h10a2 2 0 012 2v14l-7-3-7 3V6a2 2 0 012-2z" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-[#692C93]">
                            Estado
                        </p>

                        <p class="text-xl font-black text-gray-900 mt-2">
                            {{ $generalStatus }}
                        </p>
                    </div>
                </div>

                {{-- Barra de progreso general --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2 bg-[#692C93]"></div>

                    <div class="p-6 sm:p-8">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
                            <div>
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.25em]">
                                    Progreso
                                </p>

                                <h3 class="text-2xl font-black text-gray-900 mt-1">
                                    Progreso general
                                </h3>

                                <p class="text-sm text-gray-600 mt-2">
                                    Esta barra representa el promedio de tus avances registrados.
                                </p>
                            </div>

                            @if ($averageProgress >= 100)
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                    Todo completado
                                </span>
                            @elseif ($averageProgress >= 80)
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                    Avance alto
                                </span>
                            @elseif ($averageProgress >= 50)
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-amber-100 text-amber-700">
                                    Avance medio
                                </span>
                            @elseif ($averageProgress > 0)
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                    Avance inicial
                                </span>
                            @else
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-gray-100 text-gray-700">
                                    Sin iniciar
                                </span>
                            @endif
                        </div>

                        <div class="w-full h-4 bg-[#F1E3FA] rounded-full overflow-hidden">
                            <div class="h-4 bg-[#692C93] rounded-full transition-all"
                                 style="width: {{ min($averageProgress, 100) }}%;">
                            </div>
                        </div>

                        <div class="mt-2 flex justify-between text-xs font-bold text-gray-500">
                            <span>0%</span>
                            <span>{{ $averageProgress }}%</span>
                            <span>100%</span>
                        </div>
                    </div>
                </div>

                {{-- Resumen por curso --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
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
                                    Cursos
                                </p>

                                <h3 class="text-2xl font-black text-gray-900">
                                    Avance por curso
                                </h3>

                                <p class="text-sm text-gray-600 mt-1">
                                    Revisión rápida de tu progreso agrupado por curso.
                                </p>
                            </div>
                        </div>

                        @if ($courseSummaries->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                                @foreach ($courseSummaries as $courseSummary)
                                    @php
                                        $course = $courseSummary['course'] ?? null;
                                        $courseProgress = (int) ($courseSummary['average_progress'] ?? 0);
                                        $courseTotal = $courseSummary['total'] ?? 0;
                                        $courseCompleted = $courseSummary['completed'] ?? 0;
                                        $courseInProgress = $courseSummary['in_progress'] ?? 0;
                                        $courseHighest = $courseSummary['highest_progress'] ?? 0;
                                    @endphp

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0 flex-1">
                                                <h4 class="text-lg font-black text-gray-900 leading-tight">
                                                    {{ $course?->name ?? 'Curso no disponible' }}
                                                </h4>

                                                <p class="text-sm text-gray-500 mt-1">
                                                    {{ $courseTotal }} avances registrados
                                                </p>
                                            </div>

                                            @if ($courseProgress >= 100)
                                                <span class="shrink-0 inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                    Completado
                                                </span>
                                            @elseif ($courseProgress >= 80)
                                                <span class="shrink-0 inline-flex px-3 py-1 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                                    Alto
                                                </span>
                                            @elseif ($courseProgress >= 50)
                                                <span class="shrink-0 inline-flex px-3 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-700">
                                                    Medio
                                                </span>
                                            @elseif ($courseProgress > 0)
                                                <span class="shrink-0 inline-flex px-3 py-1 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                                    Inicial
                                                </span>
                                            @else
                                                <span class="shrink-0 inline-flex px-3 py-1 rounded-full text-xs font-black bg-gray-100 text-gray-700">
                                                    Sin iniciar
                                                </span>
                                            @endif
                                        </div>

                                        <div class="mt-5">
                                            <div class="flex items-center justify-between text-sm mb-2">
                                                <span class="font-black text-gray-700">
                                                    Progreso promedio
                                                </span>

                                                <span class="font-black text-[#692C93]">
                                                    {{ $courseProgress }}%
                                                </span>
                                            </div>

                                            <div class="w-full h-3 bg-[#F1E3FA] rounded-full overflow-hidden">
                                                <div class="h-3 bg-[#692C93] rounded-full"
                                                     style="width: {{ min($courseProgress, 100) }}%;">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-5 grid grid-cols-3 gap-2 text-center">
                                            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-3">
                                                <p class="text-xl font-black text-emerald-800">
                                                    {{ $courseCompleted }}
                                                </p>

                                                <p class="text-xs font-bold text-emerald-700">
                                                    Completados
                                                </p>
                                            </div>

                                            <div class="rounded-2xl bg-amber-50 border border-amber-200 p-3">
                                                <p class="text-xl font-black text-amber-800">
                                                    {{ $courseInProgress }}
                                                </p>

                                                <p class="text-xs font-bold text-amber-700">
                                                    En proceso
                                                </p>
                                            </div>

                                            <div class="rounded-2xl bg-blue-50 border border-blue-200 p-3">
                                                <p class="text-xl font-black text-blue-800">
                                                    {{ $courseHighest }}%
                                                </p>

                                                <p class="text-xs font-bold text-blue-700">
                                                    Mayor avance
                                                </p>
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
                                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>

                                <h4 class="text-xl font-black text-gray-900">
                                    Aún no tienes avances por curso
                                </h4>

                                <p class="text-sm text-gray-500 mt-2">
                                    Cuando empieces a responder preguntas o avanzar en lecciones, tus avances aparecerán aquí.
                                </p>

                                <div class="mt-6">
                                    <a href="{{ route('student.courses.my') }}"
                                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                        Ir a mis cursos
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Historial de avances --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-10">
                    <div class="h-2 bg-[#692C93]"></div>

                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M9 17v-6a2 2 0 012-2h8M9 17H5a2 2 0 01-2-2V5a2 2 0 012-2h8a2 2 0 012 2v4" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                    Historial
                                </p>

                                <h3 class="text-xl font-black text-gray-900">
                                    Historial de avances
                                </h3>

                                <p class="text-sm text-gray-600 mt-1">
                                    Lista de tus avances registrados por curso y lección.
                                </p>
                            </div>
                        </div>

                        @if ($advances->count())
                            {{-- Cards móviles --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 xl:hidden gap-6 mb-8">
                                @foreach ($advances as $advance)
                                    @php
                                        $progress = (int) ($advance->progress_percentage ?? 0);
                                    @endphp

                                    <div class="group bg-white rounded-3xl border border-[#E8D8F2] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden">
                                        <div class="h-2
                                            @if ($advance->completed || $progress >= 100) bg-emerald-500
                                            @elseif ($progress > 0) bg-blue-500
                                            @else bg-gray-300
                                            @endif">
                                        </div>

                                        <div class="p-6">
                                            <div class="flex items-start gap-4">
                                                <div class="w-14 h-14 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center shrink-0 group-hover:scale-110 transition">
                                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M9 19v-6a2 2 0 012-2h2a2 2 0 012 2v6m-8 0h8m-8 0H5a2 2 0 01-2-2V7a2 2 0 012-2h2m10 14h2a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                                                    </svg>
                                                </div>

                                                <div class="min-w-0 flex-1">
                                                    <h3 class="text-lg font-black text-gray-900 leading-tight">
                                                        {{ $advance->course?->name ?? 'Curso no disponible' }}
                                                    </h3>

                                                    <p class="mt-1 text-sm text-gray-500">
                                                        {{ $advance->lesson?->title ?? 'Sin lección específica' }}
                                                    </p>

                                                    <p class="mt-2 text-xs font-bold text-gray-400">
                                                        Avance #{{ $advance->id }}
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="mt-5">
                                                <div class="flex items-center justify-between text-sm mb-2">
                                                    <span class="font-black text-gray-700">
                                                        Progreso
                                                    </span>

                                                    <span class="font-black text-[#692C93]">
                                                        {{ $progress }}%
                                                    </span>
                                                </div>

                                                <div class="w-full h-3 bg-[#F1E3FA] rounded-full overflow-hidden">
                                                    <div class="h-3 bg-[#692C93] rounded-full"
                                                         style="width: {{ min($progress, 100) }}%;">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mt-5 flex flex-wrap gap-2">
                                                @if ($advance->completed || $progress >= 100)
                                                    <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                        Completado
                                                    </span>
                                                @elseif ($progress >= 80)
                                                    <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                                        Casi terminado
                                                    </span>
                                                @elseif ($progress >= 50)
                                                    <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-amber-100 text-amber-700">
                                                        En progreso
                                                    </span>
                                                @elseif ($progress > 0)
                                                    <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-blue-100 text-blue-700">
                                                        Iniciado
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                                        Sin iniciar
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="mt-5 space-y-3">
                                                <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                        Inicio
                                                    </p>

                                                    <p class="mt-1 text-sm text-gray-700">
                                                        @if ($advance->started_at)
                                                            <span data-local-datetime="{{ $advance->started_at->toIso8601String() }}">
                                                                {{ $advance->started_at->format('d/m/Y H:i') }}
                                                            </span>
                                                        @else
                                                            No disponible
                                                        @endif
                                                    </p>
                                                </div>

                                                <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                        Finalización
                                                    </p>

                                                    <p class="mt-1 text-sm text-gray-700">
                                                        @if ($advance->completed_at)
                                                            <span data-local-datetime="{{ $advance->completed_at->toIso8601String() }}">
                                                                {{ $advance->completed_at->format('d/m/Y H:i') }}
                                                            </span>
                                                        @else
                                                            Pendiente
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="mt-6">
                                                <a href="{{ route('student.advances.show', $advance) }}"
                                                   class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                    Ver detalle
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Tabla escritorio --}}
                            <div class="hidden xl:block overflow-x-auto">
                                <table class="min-w-full">
                                    <thead>
                                        <tr class="bg-[#F9F5FC] border border-[#E8D8F2]">
                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider rounded-l-2xl">
                                                Curso
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Lección
                                            </th>

                                            <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Progreso
                                            </th>

                                            <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Estado
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Inicio
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Finalización
                                            </th>

                                            <th class="px-5 py-4 text-right text-xs font-black text-[#692C93] uppercase tracking-wider rounded-r-2xl">
                                                Acciones
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-[#E8D8F2]">
                                        @foreach ($advances as $advance)
                                            @php
                                                $progress = (int) ($advance->progress_percentage ?? 0);
                                            @endphp

                                            <tr class="hover:bg-[#FDFBFF] transition">
                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm font-black text-gray-900">
                                                        {{ $advance->course?->name ?? 'Curso no disponible' }}
                                                    </p>
                                                </td>

                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm text-gray-700">
                                                        {{ $advance->lesson?->title ?? 'Sin lección específica' }}
                                                    </p>
                                                </td>

                                                <td class="px-5 py-5 align-top text-center min-w-52">
                                                    <div class="flex items-center justify-center gap-3">
                                                        <div class="w-32 h-3 bg-[#F1E3FA] rounded-full overflow-hidden">
                                                            <div class="h-3 bg-[#692C93] rounded-full"
                                                                 style="width: {{ min($progress, 100) }}%;">
                                                            </div>
                                                        </div>

                                                        <span class="text-sm font-black text-[#692C93]">
                                                            {{ $progress }}%
                                                        </span>
                                                    </div>
                                                </td>

                                                <td class="px-5 py-5 align-top text-center">
                                                    @if ($advance->completed || $progress >= 100)
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                            Completado
                                                        </span>
                                                    @elseif ($progress >= 80)
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                                            Casi terminado
                                                        </span>
                                                    @elseif ($progress >= 50)
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-700">
                                                            En progreso
                                                        </span>
                                                    @elseif ($progress > 0)
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                                            Iniciado
                                                        </span>
                                                    @else
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-gray-100 text-gray-700">
                                                            Sin iniciar
                                                        </span>
                                                    @endif
                                                </td>

                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm text-gray-700">
                                                        @if ($advance->started_at)
                                                            <span data-local-datetime="{{ $advance->started_at->toIso8601String() }}">
                                                                {{ $advance->started_at->format('d/m/Y H:i') }}
                                                            </span>
                                                        @else
                                                            No disponible
                                                        @endif
                                                    </p>
                                                </td>

                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm text-gray-700">
                                                        @if ($advance->completed_at)
                                                            <span data-local-datetime="{{ $advance->completed_at->toIso8601String() }}">
                                                                {{ $advance->completed_at->format('d/m/Y H:i') }}
                                                            </span>
                                                        @else
                                                            Pendiente
                                                        @endif
                                                    </p>
                                                </td>

                                                <td class="px-5 py-5 align-top text-right">
                                                    <a href="{{ route('student.advances.show', $advance) }}"
                                                       class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                        Ver detalle
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- Paginación --}}
                            @if (method_exists($advances, 'links'))
                                <div class="mt-8">
                                    {{ $advances->links() }}
                                </div>
                            @endif
                        @else
                            <div class="bg-white rounded-3xl border border-dashed border-[#D8BFE8] shadow-sm p-10 text-center">
                                <div class="mx-auto w-20 h-20 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-5">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 19v-6a2 2 0 012-2h2a2 2 0 012 2v6m-8 0h8m-8 0H5a2 2 0 01-2-2V7a2 2 0 012-2h2m10 14h2a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                                    </svg>
                                </div>

                                <h3 class="text-xl font-black text-gray-900">
                                    Todavía no tienes avances registrados
                                </h3>

                                <p class="text-gray-600 mt-2 max-w-xl mx-auto">
                                    Cuando comiences a responder preguntas o avanzar en tus lecciones, tu progreso aparecerá aquí.
                                </p>

                                <div class="mt-6 flex flex-col sm:flex-row justify-center gap-3">
                                    <a href="{{ route('student.courses.my') }}"
                                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                        Ir a mis cursos
                                    </a>

                                    <a href="{{ route('student.dashboard') }}"
                                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                        Volver al panel
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>