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
                        Resultados de estudiantes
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
                                        Evaluación general
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Consulta respuestas, puntajes y desempeño de estudiantes en todos los cursos registrados.
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        <a href="{{ route('admin.advances.index') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver avances

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                            </svg>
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
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M9 17v-6a2 2 0 012-2h8M9 17H5a2 2 0 01-2-2V7a2 2 0 012-2h4m0 12l4 4m0 0l4-4m-4 4V9" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Porcentaje general
                            </p>

                            <p class="mt-1 text-5xl font-black">
                                {{ $summary['percentage'] ?? 0 }}%
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                {{ $summary['status'] ?? 'Sin resultados' }}
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Métricas --}}
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4 mb-8">

                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-gray-500">
                            Total de respuestas
                        </p>

                        <p class="text-4xl font-black text-gray-900 mt-2">
                            {{ $summary['total'] ?? 0 }}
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
                            Correctas
                        </p>

                        <p class="text-4xl font-black text-emerald-800 mt-2">
                            {{ $summary['correct'] ?? 0 }}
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
                            Incorrectas
                        </p>

                        <p class="text-4xl font-black text-rose-800 mt-2">
                            {{ $summary['incorrect'] ?? 0 }}
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-blue-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-blue-700">
                            Puntaje acumulado
                        </p>

                        <p class="text-4xl font-black text-blue-800 mt-2">
                            {{ $summary['score'] ?? 0 }}
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-[#692C93]">
                            Porcentaje
                        </p>

                        <p class="text-4xl font-black text-[#692C93] mt-2">
                            {{ $summary['percentage'] ?? 0 }}%
                        </p>
                    </div>

                </div>

                {{-- Desempeño general --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2 bg-[#692C93]"></div>

                    <div class="p-6">
                        @php
                            $percentage = $summary['percentage'] ?? 0;
                        @endphp

                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 17v-6a2 2 0 012-2h8M9 17H5a2 2 0 01-2-2V7a2 2 0 012-2h4m0 12l4 4m0 0l4-4m-4 4V9" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                        Desempeño
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Desempeño general
                                    </h3>
                                </div>
                            </div>

                            @if ($percentage >= 80)
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                    Buen desempeño
                                </span>
                            @elseif ($percentage >= 60)
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-amber-100 text-amber-700">
                                    En proceso
                                </span>
                            @elseif (($summary['total'] ?? 0) > 0)
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                    Requiere atención
                                </span>
                            @else
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-gray-100 text-gray-700">
                                    Sin resultados
                                </span>
                            @endif
                        </div>

                        <div class="w-full h-4 bg-[#E8D8F2] rounded-full overflow-hidden">
                            <div class="h-4 rounded-full bg-[#692C93] transition-all"
                                 style="width: {{ min($percentage, 100) }}%;">
                            </div>
                        </div>

                        <div class="mt-3 flex justify-between text-xs font-bold text-gray-500">
                            <span>0%</span>
                            <span>Meta recomendada: 80%</span>
                            <span>100%</span>
                        </div>
                    </div>
                </div>

                {{-- Resultados por curso --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2 bg-[#4F9F6E]"></div>

                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black text-emerald-700 uppercase tracking-[0.20em]">
                                    Cursos
                                </p>

                                <h3 class="text-xl font-black text-gray-900">
                                    Resultados por curso
                                </h3>
                            </div>
                        </div>

                        @if ($courseSummaries->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                                @foreach ($courseSummaries as $courseSummary)
                                    @php
                                        $course = $courseSummary['course'];
                                        $coursePercentage = $courseSummary['percentage'] ?? 0;
                                    @endphp

                                    <div class="rounded-3xl border border-[#E8D8F2] bg-[#FDFBFF] p-5">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <h4 class="text-lg font-black text-gray-900">
                                                    {{ $course?->name ?? 'Curso no disponible' }}
                                                </h4>

                                                <p class="text-sm text-gray-500 mt-1">
                                                    {{ $courseSummary['total'] }} respuestas registradas
                                                </p>
                                            </div>

                                            @if ($coursePercentage >= 80)
                                                <span class="shrink-0 inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                    Aprobado
                                                </span>
                                            @elseif ($coursePercentage >= 60)
                                                <span class="shrink-0 inline-flex px-3 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-700">
                                                    En proceso
                                                </span>
                                            @else
                                                <span class="shrink-0 inline-flex px-3 py-1 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                    Repasar
                                                </span>
                                            @endif
                                        </div>

                                        <div class="mt-5">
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

                                        <div class="mt-5 grid grid-cols-3 gap-2 text-center">
                                            <div class="rounded-2xl bg-white border border-[#E8D8F2] p-3">
                                                <p class="text-lg font-black text-emerald-700">
                                                    {{ $courseSummary['correct'] }}
                                                </p>

                                                <p class="text-xs text-gray-500">
                                                    Correctas
                                                </p>
                                            </div>

                                            <div class="rounded-2xl bg-white border border-[#E8D8F2] p-3">
                                                <p class="text-lg font-black text-rose-700">
                                                    {{ $courseSummary['incorrect'] }}
                                                </p>

                                                <p class="text-xs text-gray-500">
                                                    Incorrectas
                                                </p>
                                            </div>

                                            <div class="rounded-2xl bg-white border border-[#E8D8F2] p-3">
                                                <p class="text-lg font-black text-blue-700">
                                                    {{ $courseSummary['score'] }}
                                                </p>

                                                <p class="text-xs text-gray-500">
                                                    Puntos
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-3xl border border-dashed border-[#D8BFE8] bg-[#FDFBFF] p-8 text-center">
                                <h4 class="text-lg font-black text-gray-800">
                                    Aún no hay resultados por curso
                                </h4>

                                <p class="text-sm text-gray-500 mt-2">
                                    Cuando los estudiantes respondan preguntas, aquí aparecerá el resumen por curso.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Resultados por estudiante --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2 bg-[#B15CE0]"></div>

                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#B15CE0] flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m6-6a4 4 0 11-8 0 4 4 0 018 0zm-8 0a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black text-[#B15CE0] uppercase tracking-[0.20em]">
                                    Estudiantes
                                </p>

                                <h3 class="text-xl font-black text-gray-900">
                                    Resultados por estudiante
                                </h3>
                            </div>
                        </div>

                        @if ($studentSummaries->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full">
                                    <thead>
                                        <tr class="bg-[#F9F5FC] border border-[#E8D8F2]">
                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider rounded-l-2xl">
                                                Estudiante
                                            </th>

                                            <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Respuestas
                                            </th>

                                            <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Correctas
                                            </th>

                                            <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Incorrectas
                                            </th>

                                            <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Puntaje
                                            </th>

                                            <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Porcentaje
                                            </th>

                                            <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider rounded-r-2xl">
                                                Estado
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-[#E8D8F2]">
                                        @foreach ($studentSummaries as $studentSummary)
                                            @php
                                                $user = $studentSummary['user'];
                                                $studentPercentage = $studentSummary['percentage'] ?? 0;
                                            @endphp

                                            <tr class="hover:bg-[#FDFBFF] transition">
                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm font-black text-gray-900">
                                                        {{ $user?->name ?? 'Sin nombre' }}
                                                        {{ $user?->last_name ?? '' }}
                                                    </p>

                                                    <p class="text-xs text-gray-500 break-all">
                                                        {{ $user?->email ?? 'Sin correo' }}
                                                    </p>
                                                </td>

                                                <td class="px-5 py-5 text-center text-sm font-bold text-gray-700">
                                                    {{ $studentSummary['total'] }}
                                                </td>

                                                <td class="px-5 py-5 text-center text-sm font-black text-emerald-700">
                                                    {{ $studentSummary['correct'] }}
                                                </td>

                                                <td class="px-5 py-5 text-center text-sm font-black text-rose-700">
                                                    {{ $studentSummary['incorrect'] }}
                                                </td>

                                                <td class="px-5 py-5 text-center text-sm font-black text-blue-700">
                                                    {{ $studentSummary['score'] }}
                                                </td>

                                                <td class="px-5 py-5 text-center">
                                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                                        {{ $studentPercentage }}%
                                                    </span>
                                                </td>

                                                <td class="px-5 py-5 text-center">
                                                    @if ($studentPercentage >= 80)
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                            Aprobado
                                                        </span>
                                                    @elseif ($studentPercentage >= 60)
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-700">
                                                            En proceso
                                                        </span>
                                                    @else
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                            Repasar
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="rounded-3xl border border-dashed border-[#D8BFE8] bg-[#FDFBFF] p-8 text-center">
                                <h4 class="text-lg font-black text-gray-800">
                                    Aún no hay resultados por estudiante
                                </h4>

                                <p class="text-sm text-gray-500 mt-2">
                                    Cuando existan respuestas, aquí aparecerá el resumen por estudiante.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Historial de respuestas --}}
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
                                    Historial de respuestas
                                </h3>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="bg-[#F9F5FC] border border-[#E8D8F2]">
                                        <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider rounded-l-2xl">
                                            Estudiante
                                        </th>

                                        <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                            Curso
                                        </th>

                                        <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                            Lección
                                        </th>

                                        <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                            Pregunta
                                        </th>

                                        <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider">
                                            Resultado
                                        </th>

                                        <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider">
                                            Puntos
                                        </th>

                                        <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                            Fecha
                                        </th>

                                        <th class="px-5 py-4 text-right text-xs font-black text-[#692C93] uppercase tracking-wider rounded-r-2xl">
                                            Acciones
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-[#E8D8F2]">
                                    @forelse ($results as $result)
                                        <tr class="hover:bg-[#FDFBFF] transition">
                                            <td class="px-5 py-5 align-top">
                                                <p class="text-sm font-black text-gray-900">
                                                    {{ $result->student?->user?->name ?? 'Sin nombre' }}
                                                    {{ $result->student?->user?->last_name ?? '' }}
                                                </p>

                                                <p class="text-xs text-gray-500 break-all">
                                                    {{ $result->student?->user?->email ?? 'Sin correo' }}
                                                </p>
                                            </td>

                                            <td class="px-5 py-5 align-top">
                                                <p class="text-sm font-black text-gray-900">
                                                    {{ $result->course?->name ?? 'Sin curso' }}
                                                </p>
                                            </td>

                                            <td class="px-5 py-5 align-top">
                                                <p class="text-sm text-gray-700">
                                                    {{ $result->lesson?->title ?? 'Sin lección' }}
                                                </p>
                                            </td>

                                            <td class="px-5 py-5 align-top max-w-xs">
                                                <p class="text-sm text-gray-800 leading-relaxed">
                                                    {{ $result->question?->question ?? $result->question?->title ?? 'Sin pregunta' }}
                                                </p>
                                            </td>

                                            <td class="px-5 py-5 align-top text-center">
                                                @if ($result->is_correct)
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
                                                    {{ $result->score ?? 0 }}
                                                </span>
                                            </td>

                                            <td class="px-5 py-5 align-top">
                                                <p class="text-sm text-gray-700">
                                                    @if ($result->answered_at)
                                                        <span data-local-datetime="{{ $result->answered_at->toIso8601String() }}">
                                                            {{ $result->answered_at->format('d/m/Y H:i') }}
                                                        </span>
                                                    @elseif ($result->created_at)
                                                        <span data-local-datetime="{{ $result->created_at->toIso8601String() }}">
                                                            {{ $result->created_at->format('d/m/Y H:i') }}
                                                        </span>
                                                    @else
                                                        Sin fecha
                                                    @endif
                                                </p>
                                            </td>

                                            <td class="px-5 py-5 align-top text-right">
                                                <div class="flex flex-wrap justify-end gap-2">
                                                    <a href="{{ route('admin.results.show', $result) }}"
                                                       class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                        Ver
                                                    </a>

                                                    <form action="{{ route('admin.results.destroy', $result) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('¿Seguro que deseas eliminar este resultado?');">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-gray-900 text-white text-xs font-black hover:bg-black transition">
                                                            Eliminar
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="px-5 py-14 text-center">
                                                <div class="mx-auto w-20 h-20 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-5">
                                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                                    </svg>
                                                </div>

                                                <h3 class="text-xl font-black text-gray-900">
                                                    No hay resultados registrados
                                                </h3>

                                                <p class="mt-2 text-sm text-gray-500">
                                                    Cuando los estudiantes respondan preguntas, aparecerán en esta sección.
                                                </p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-8">
                            {{ $results->links() }}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>