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
                    $summary = $summary ?? [];
                    $courseSummary = $courseSummary ?? [];
                    $courseAdvances = $courseAdvances ?? collect();

                    $progress = (int) ($advance->progress_percentage ?? 0);

                    $averageProgress = (int) ($summary['average_progress'] ?? 0);
                    $summaryCompleted = $summary['completed'] ?? 0;
                    $summaryInProgress = $summary['in_progress'] ?? 0;
                    $summaryTotal = $summary['total'] ?? 0;

                    $courseAverage = (int) ($courseSummary['average_progress'] ?? 0);
                    $courseCompleted = $courseSummary['completed'] ?? 0;
                    $courseInProgress = $courseSummary['in_progress'] ?? 0;
                    $courseTotal = $courseSummary['total'] ?? 0;

                    $advanceStatus = $advanceStatus ?? null;

                    if (! $advanceStatus) {
                        if ($advance->completed || $progress >= 100) {
                            $advanceStatus = 'Completado';
                        } elseif ($progress >= 80) {
                            $advanceStatus = 'Casi terminado';
                        } elseif ($progress >= 50) {
                            $advanceStatus = 'En progreso';
                        } elseif ($progress > 0) {
                            $advanceStatus = 'Iniciado';
                        } else {
                            $advanceStatus = 'Sin iniciar';
                        }
                    }
                @endphp

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 19v-6a2 2 0 012-2h2a2 2 0 012 2v6m-8 0h8m-8 0H5a2 2 0 01-2-2V7a2 2 0 012-2h2m10 14h2a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                        </svg>

                        Detalle de avance
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Avance #{{ $advance->id }}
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
                                        {{ $advance->course?->name ?? 'Curso no disponible' }}
                                    </h2>

                                    <p class="mt-3 text-sm text-white/75 leading-relaxed">
                                        Lección:
                                        <span class="font-black">
                                            {{ $advance->lesson?->title ?? 'Sin lección específica' }}
                                        </span>
                                    </p>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-7">
                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Progreso
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $progress }}%
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Estado
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $advanceStatus }}
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Curso
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                #{{ $advance->course?->id ?? 'N/A' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Estado visual --}}
                                <div class="lg:col-span-1">
                                    <div class="h-full rounded-3xl bg-white/10 border border-white/20 p-3 shadow-xl shadow-purple-950/20">
                                        <div class="h-64 lg:h-full min-h-[260px] rounded-2xl bg-white/10 border border-white/20 flex flex-col items-center justify-center text-center px-5">
                                            <div class="w-20 h-20 rounded-3xl
                                                @if ($advance->completed || $progress >= 100) bg-emerald-100 text-emerald-700
                                                @elseif ($progress >= 80) bg-[#F1E3FA] text-[#692C93]
                                                @elseif ($progress >= 50) bg-amber-100 text-amber-700
                                                @elseif ($progress > 0) bg-blue-100 text-blue-700
                                                @else bg-gray-100 text-gray-700
                                                @endif
                                                flex items-center justify-center mb-4">
                                                <svg class="w-11 h-11" fill="none" stroke="currentColor" stroke-width="2"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M9 19v-6a2 2 0 012-2h2a2 2 0 012 2v6m-8 0h8m-8 0H5a2 2 0 01-2-2V7a2 2 0 012-2h2m10 14h2a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                                                </svg>
                                            </div>

                                            <p class="text-sm font-black text-white">
                                                {{ $advanceStatus }}
                                            </p>

                                            <p class="mt-2 text-xs text-white/70 leading-relaxed">
                                                Estado actual del avance registrado para este curso.
                                            </p>

                                            <div class="mt-5 w-full">
                                                <div class="w-full h-3 bg-white/20 rounded-full overflow-hidden">
                                                    <div class="h-3 bg-white rounded-full"
                                                         style="width: {{ min($progress, 100) }}%;">
                                                    </div>
                                                </div>

                                                <p class="mt-2 text-xs font-black text-white">
                                                    {{ $progress }}%
                                                </p>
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

                            Progreso actual
                        </div>

                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                            <div>
                                <h3 class="text-3xl font-black text-gray-900">
                                    {{ $progress }}% completado
                                </h3>

                                <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                                    Revisa el estado actual de tu progreso y continúa con tus lecciones para aumentar tu avance.
                                </p>
                            </div>

                            <div>
                                @if ($advance->completed || $progress >= 100)
                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                        Completado
                                    </span>
                                @elseif ($progress >= 80)
                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                        Casi terminado
                                    </span>
                                @elseif ($progress >= 50)
                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-amber-100 text-amber-700">
                                        En progreso
                                    </span>
                                @elseif ($progress > 0)
                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                        Iniciado
                                    </span>
                                @else
                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-gray-100 text-gray-700">
                                        Sin iniciar
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-7">
                            <div class="flex items-center justify-between text-sm mb-2">
                                <span class="font-black text-gray-700">
                                    Progreso del avance
                                </span>

                                <span class="font-black text-[#692C93]">
                                    {{ $progress }}%
                                </span>
                            </div>

                            <div class="w-full h-4 bg-[#F1E3FA] rounded-full overflow-hidden">
                                <div class="h-4 bg-[#692C93] rounded-full transition-all"
                                     style="width: {{ min($progress, 100) }}%;">
                                </div>
                            </div>

                            <div class="mt-2 flex justify-between text-xs font-bold text-gray-500">
                                <span>0%</span>
                                <span>Meta: 100%</span>
                                <span>100%</span>
                            </div>
                        </div>

                        <div class="mt-6">
                            @if ($advance->completed || $progress >= 100)
                                <div class="rounded-3xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 text-sm font-semibold leading-relaxed">
                                    Este avance está completado. Continúa revisando tus resultados y el resto de tus cursos.
                                </div>
                            @elseif ($progress >= 80)
                                <div class="rounded-3xl bg-[#F8F0FC] border border-[#E3C8F2] text-[#692C93] px-5 py-4 text-sm font-semibold leading-relaxed">
                                    Vas muy cerca de terminar este avance. Sigue con las lecciones pendientes.
                                </div>
                            @elseif ($progress >= 50)
                                <div class="rounded-3xl bg-amber-50 border border-amber-200 text-amber-800 px-5 py-4 text-sm font-semibold leading-relaxed">
                                    Ya llevas más de la mitad del avance. Revisa tus lecciones y resultados para mejorar.
                                </div>
                            @elseif ($progress > 0)
                                <div class="rounded-3xl bg-blue-50 border border-blue-200 text-blue-800 px-5 py-4 text-sm font-semibold leading-relaxed">
                                    Ya iniciaste este avance. Continúa con el curso para aumentar tu progreso.
                                </div>
                            @else
                                <div class="rounded-3xl bg-gray-50 border border-gray-200 text-gray-700 px-5 py-4 text-sm font-semibold leading-relaxed">
                                    Este avance aún no ha iniciado. Entra al curso para comenzar.
                                </div>
                            @endif
                        </div>

                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('student.advances.index') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver a mi avance
                            </a>

                            <a href="{{ route('student.results.index') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                Ver mis resultados
                            </a>

                            <a href="{{ route('student.dashboard') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                Panel
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Resúmenes rápidos --}}
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">

                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 19v-6a2 2 0 012-2h2a2 2 0 012 2v6m-8 0h8m-8 0H5a2 2 0 01-2-2V7a2 2 0 012-2h2m10 14h2a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-[#692C93]">
                            Este avance
                        </p>

                        <p class="text-4xl font-black text-gray-900 mt-2">
                            {{ $progress }}%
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
                            Completado
                        </p>

                        <p class="text-3xl font-black text-emerald-800 mt-2">
                            {{ $advance->completed || $progress >= 100 ? 'Sí' : 'No' }}
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-blue-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-blue-700">
                            Promedio general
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
                            Total avances
                        </p>

                        <p class="text-4xl font-black text-gray-900 mt-2">
                            {{ $summaryTotal }}
                        </p>
                    </div>
                </div>

                {{-- Información relacionada --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

                    {{-- Curso --}}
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
                                        Información del curso
                                    </h3>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Nombre del curso
                                    </p>

                                    <p class="mt-2 text-base font-black text-gray-900">
                                        {{ $advance->course?->name ?? 'Curso no disponible' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Descripción
                                    </p>

                                    <p class="mt-2 text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                                        {{ $advance->course?->description ?? 'Sin descripción disponible.' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Lección --}}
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
                                        Información de la lección
                                    </h3>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Título
                                    </p>

                                    <p class="mt-2 text-base font-black text-gray-900">
                                        {{ $advance->lesson?->title ?? 'Sin lección específica' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Descripción
                                    </p>

                                    <p class="mt-2 text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                                        {{ $advance->lesson?->description ?? 'Sin descripción disponible.' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Fechas y resumen general --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

                    {{-- Fechas --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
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

                            <div class="space-y-4">
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Inicio
                                    </p>

                                    <p class="mt-2 text-base font-black text-gray-900">
                                        @if ($advance->started_at)
                                            <span data-local-datetime="{{ $advance->started_at->toIso8601String() }}">
                                                {{ $advance->started_at->format('d/m/Y H:i') }}
                                            </span>
                                        @else
                                            No disponible
                                        @endif
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Finalización
                                    </p>

                                    <p class="mt-2 text-base font-black text-gray-900">
                                        @if ($advance->completed_at)
                                            <span data-local-datetime="{{ $advance->completed_at->toIso8601String() }}">
                                                {{ $advance->completed_at->format('d/m/Y H:i') }}
                                            </span>
                                        @else
                                            Pendiente
                                        @endif
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Última actualización
                                    </p>

                                    <p class="mt-2 text-base font-black text-gray-900">
                                        @if ($advance->updated_at)
                                            <span data-local-datetime="{{ $advance->updated_at->toIso8601String() }}">
                                                {{ $advance->updated_at->format('d/m/Y H:i') }}
                                            </span>
                                        @else
                                            No disponible
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Resumen general --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-blue-500"></div>

                        <div class="p-6 sm:p-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 19v-6a2 2 0 012-2h2a2 2 0 012 2v6m-8 0h8m-8 0H5a2 2 0 01-2-2V7a2 2 0 012-2h2m10 14h2a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-blue-700 uppercase tracking-[0.35em]">
                                        General
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Resumen general
                                    </h3>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-black text-gray-700">
                                        Promedio general
                                    </span>

                                    <span class="font-black text-blue-700">
                                        {{ $averageProgress }}%
                                    </span>
                                </div>

                                <div class="w-full h-3 bg-blue-100 rounded-full overflow-hidden">
                                    <div class="h-3 bg-blue-600 rounded-full"
                                         style="width: {{ min($averageProgress, 100) }}%;">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 grid grid-cols-2 gap-3 text-center">
                                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4">
                                    <p class="text-2xl font-black text-emerald-800">
                                        {{ $summaryCompleted }}
                                    </p>

                                    <p class="text-xs font-bold text-emerald-700">
                                        Completados
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4">
                                    <p class="text-2xl font-black text-amber-800">
                                        {{ $summaryInProgress }}
                                    </p>

                                    <p class="text-xs font-bold text-amber-700">
                                        En proceso
                                    </p>
                                </div>
                            </div>

                            <div class="mt-5 rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Estado general
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900">
                                    {{ $summary['status'] ?? 'Sin avances' }}
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Avances del mismo curso --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2 bg-[#692C93]"></div>

                    <div class="p-6 sm:p-8">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 17v-6a2 2 0 012-2h8M9 17H5a2 2 0 01-2-2V5a2 2 0 012-2h8a2 2 0 012 2v4" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.35em]">
                                        Curso
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Avances del mismo curso
                                    </h3>

                                    <p class="text-sm text-gray-600 mt-1">
                                        Lista de avances relacionados con este curso.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-3xl border border-[#E3C8F2] bg-[#F8F0FC] p-5 mb-6">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                <div>
                                    <h4 class="text-lg font-black text-[#692C93]">
                                        Promedio del curso: {{ $courseAverage }}%
                                    </h4>

                                    <p class="text-sm text-[#692C93] mt-1">
                                        {{ $courseCompleted }} completados,
                                        {{ $courseInProgress }} en proceso,
                                        {{ $courseTotal }} registros en total.
                                    </p>
                                </div>

                                <div class="w-full md:w-72">
                                    <div class="w-full h-3 bg-[#E3C8F2] rounded-full overflow-hidden">
                                        <div class="h-3 bg-[#692C93] rounded-full"
                                             style="width: {{ min($courseAverage, 100) }}%;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if ($courseAdvances->count())
                            {{-- Cards móvil/tablet --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 xl:hidden gap-6 mb-8">
                                @foreach ($courseAdvances as $courseAdvance)
                                    @php
                                        $courseProgress = (int) ($courseAdvance->progress_percentage ?? 0);
                                    @endphp

                                    <div class="group bg-white rounded-3xl border border-[#E8D8F2] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden">
                                        <div class="h-2 {{ $courseAdvance->completed || $courseProgress >= 100 ? 'bg-emerald-500' : 'bg-[#692C93]' }}"></div>

                                        <div class="p-6">
                                            <h4 class="text-lg font-black text-gray-900">
                                                {{ $courseAdvance->lesson?->title ?? 'Sin lección específica' }}
                                            </h4>

                                            <p class="mt-2 text-xs font-bold text-gray-400">
                                                Avance #{{ $courseAdvance->id }}
                                            </p>

                                            <div class="mt-5">
                                                <div class="flex items-center justify-between text-sm mb-2">
                                                    <span class="font-black text-gray-700">
                                                        Progreso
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

                                            <div class="mt-5 flex flex-wrap gap-2">
                                                @if ($courseAdvance->completed || $courseProgress >= 100)
                                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                        Completado
                                                    </span>
                                                @elseif ($courseProgress >= 80)
                                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                                        Casi terminado
                                                    </span>
                                                @elseif ($courseProgress >= 50)
                                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-700">
                                                        En progreso
                                                    </span>
                                                @elseif ($courseProgress > 0)
                                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                                        Iniciado
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-gray-100 text-gray-700">
                                                        Sin iniciar
                                                    </span>
                                                @endif

                                                @if ($courseAdvance->id === $advance->id)
                                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                                        Actual
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="mt-5 grid grid-cols-1 gap-3">
                                                <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                        Inicio
                                                    </p>

                                                    <p class="mt-1 text-sm text-gray-700">
                                                        @if ($courseAdvance->started_at)
                                                            <span data-local-datetime="{{ $courseAdvance->started_at->toIso8601String() }}">
                                                                {{ $courseAdvance->started_at->format('d/m/Y H:i') }}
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
                                                        @if ($courseAdvance->completed_at)
                                                            <span data-local-datetime="{{ $courseAdvance->completed_at->toIso8601String() }}">
                                                                {{ $courseAdvance->completed_at->format('d/m/Y H:i') }}
                                                            </span>
                                                        @else
                                                            Pendiente
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="mt-6">
                                                @if ($courseAdvance->id === $advance->id)
                                                    <span class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-[#F1E3FA] text-[#692C93] text-sm font-black border border-[#E3C8F2]">
                                                        Avance actual
                                                    </span>
                                                @else
                                                    <a href="{{ route('student.advances.show', $courseAdvance) }}"
                                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                        Ver avance
                                                    </a>
                                                @endif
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
                                                Acción
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-[#E8D8F2]">
                                        @forelse ($courseAdvances as $courseAdvance)
                                            @php
                                                $courseProgress = (int) ($courseAdvance->progress_percentage ?? 0);
                                            @endphp

                                            <tr class="{{ $courseAdvance->id === $advance->id ? 'bg-[#F8F0FC]' : 'hover:bg-[#FDFBFF]' }} transition">
                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm font-black text-gray-900">
                                                        {{ $courseAdvance->lesson?->title ?? 'Sin lección específica' }}
                                                    </p>
                                                </td>

                                                <td class="px-5 py-5 align-top text-center min-w-52">
                                                    <div class="flex items-center justify-center gap-3">
                                                        <div class="w-32 h-3 bg-[#F1E3FA] rounded-full overflow-hidden">
                                                            <div class="h-3 bg-[#692C93] rounded-full"
                                                                 style="width: {{ min($courseProgress, 100) }}%;">
                                                            </div>
                                                        </div>

                                                        <span class="text-sm font-black text-[#692C93]">
                                                            {{ $courseProgress }}%
                                                        </span>
                                                    </div>
                                                </td>

                                                <td class="px-5 py-5 align-top text-center">
                                                    @if ($courseAdvance->completed || $courseProgress >= 100)
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                            Completado
                                                        </span>
                                                    @elseif ($courseProgress >= 80)
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                                            Casi terminado
                                                        </span>
                                                    @elseif ($courseProgress >= 50)
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-700">
                                                            En progreso
                                                        </span>
                                                    @elseif ($courseProgress > 0)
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
                                                        @if ($courseAdvance->started_at)
                                                            <span data-local-datetime="{{ $courseAdvance->started_at->toIso8601String() }}">
                                                                {{ $courseAdvance->started_at->format('d/m/Y H:i') }}
                                                            </span>
                                                        @else
                                                            No disponible
                                                        @endif
                                                    </p>
                                                </td>

                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm text-gray-700">
                                                        @if ($courseAdvance->completed_at)
                                                            <span data-local-datetime="{{ $courseAdvance->completed_at->toIso8601String() }}">
                                                                {{ $courseAdvance->completed_at->format('d/m/Y H:i') }}
                                                            </span>
                                                        @else
                                                            Pendiente
                                                        @endif
                                                    </p>
                                                </td>

                                                <td class="px-5 py-5 align-top text-right">
                                                    @if ($courseAdvance->id === $advance->id)
                                                        <span class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#F1E3FA] text-[#692C93] text-xs font-black border border-[#E3C8F2]">
                                                            Actual
                                                        </span>
                                                    @else
                                                        <a href="{{ route('student.advances.show', $courseAdvance) }}"
                                                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                            Ver
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="px-5 py-10 text-center text-sm text-gray-500">
                                                    No hay más avances registrados para este curso.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="rounded-3xl border border-dashed border-[#D8BFE8] bg-[#FDFBFF] p-8 text-center">
                                <div class="mx-auto w-20 h-20 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-5">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 19v-6a2 2 0 012-2h2a2 2 0 012 2v6m-8 0h8m-8 0H5a2 2 0 01-2-2V7a2 2 0 012-2h2m10 14h2a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                                    </svg>
                                </div>

                                <h3 class="text-xl font-black text-gray-900">
                                    No hay más avances registrados
                                </h3>

                                <p class="text-sm text-gray-500 mt-2">
                                    Cuando existan otros avances de este curso, aparecerán en esta sección.
                                </p>
                            </div>
                        @endif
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
                            @if ($advance->course)
                                <a href="{{ route('student.courses.show', $advance->course) }}"
                                   class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                    Ver curso
                                </a>
                            @endif

                            @if ($advance->course && $advance->lesson)
                                <a href="{{ route('student.courses.lessons.show', [$advance->course, $advance->lesson]) }}"
                                   class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                    Ver lección
                                </a>
                            @endif

                            <a href="{{ route('student.results.index') }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                Ver resultados
                            </a>

                            <a href="{{ route('student.advances.index') }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                Volver a mi avance
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>