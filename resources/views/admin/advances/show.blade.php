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
                    $progress = (int) ($advance->progress_percentage ?? 0);
                @endphp

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6m6 0h6m-6 0H3m12 0h6m-6 0v-8a2 2 0 012-2h2a2 2 0 012 2v8m-6 0V5a2 2 0 012-2h2a2 2 0 012 2v14" />
                        </svg>

                        Avances
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Detalle del avance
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
                                        Avance #{{ $advance->id }}
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Consulta el progreso específico del estudiante, su curso, lección relacionada y estado actual.
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        <a href="{{ route('admin.advances.index') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver avances
                                        </a>

                                        <a href="{{ route('admin.results.index') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Ver resultados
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
                                          d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6m6 0h6m-6 0H3m12 0h6m-6 0v-8a2 2 0 012-2h2a2 2 0 012 2v8m-6 0V5a2 2 0 012-2h2a2 2 0 012 2v14" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Progreso actual
                            </p>

                            <p class="mt-1 text-5xl font-black">
                                {{ $progress }}%
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                {{ $advanceStatus ?? 'Sin estado' }}
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Contenido principal --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                    {{-- Columna principal --}}
                    <div class="lg:col-span-2 space-y-6">

                        {{-- Tarjeta principal --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6 sm:p-8">
                                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-5">
                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                            Estudiante
                                        </p>

                                        <h3 class="mt-2 text-2xl font-black text-gray-900">
                                            {{ $advance->student?->user?->name ?? 'Sin nombre' }}
                                            {{ $advance->student?->user?->last_name ?? '' }}
                                        </h3>

                                        <p class="mt-2 text-sm text-gray-600 break-all">
                                            {{ $advance->student?->user?->email ?? 'Sin correo' }}
                                        </p>
                                    </div>

                                    <div>
                                        @if ($advance->completed || $progress >= 100)
                                            <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                Completado
                                            </span>
                                        @elseif ($progress >= 80)
                                            <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-purple-100 text-purple-700">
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

                                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Curso
                                        </p>

                                        <p class="mt-2 text-sm font-black text-gray-900">
                                            {{ $advance->course?->name ?? 'Sin curso' }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Lección
                                        </p>

                                        <p class="mt-2 text-sm font-black text-gray-900">
                                            {{ $advance->lesson?->title ?? 'Sin lección específica' }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Barra grande --}}
                                <div class="mt-8">
                                    <div class="flex items-center justify-between text-sm mb-2">
                                        <span class="font-black text-gray-700">
                                            Progreso actual
                                        </span>

                                        <span class="font-black text-[#692C93]">
                                            {{ $progress }}%
                                        </span>
                                    </div>

                                    <div class="w-full h-5 bg-[#E8D8F2] rounded-full overflow-hidden">
                                        <div class="h-5 bg-[#692C93] rounded-full transition-all"
                                             style="width: {{ min($progress, 100) }}%;">
                                        </div>
                                    </div>

                                    <div class="mt-3 flex justify-between text-xs font-bold text-gray-500">
                                        <span>0%</span>
                                        <span>Meta: 100%</span>
                                        <span>100%</span>
                                    </div>
                                </div>

                                {{-- Mensaje contextual --}}
                                <div class="mt-6">
                                    @if ($advance->completed || $progress >= 100)
                                        <div class="rounded-3xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 text-sm font-semibold">
                                            Este avance está completado.
                                        </div>
                                    @elseif ($progress >= 80)
                                        <div class="rounded-3xl bg-purple-50 border border-purple-200 text-purple-800 px-5 py-4 text-sm font-semibold">
                                            El estudiante está muy cerca de completar este avance.
                                        </div>
                                    @elseif ($progress >= 50)
                                        <div class="rounded-3xl bg-amber-50 border border-amber-200 text-amber-800 px-5 py-4 text-sm font-semibold">
                                            El estudiante tiene un avance medio en este registro.
                                        </div>
                                    @elseif ($progress > 0)
                                        <div class="rounded-3xl bg-blue-50 border border-blue-200 text-blue-800 px-5 py-4 text-sm font-semibold">
                                            El estudiante ya inició este avance.
                                        </div>
                                    @else
                                        <div class="rounded-3xl bg-gray-50 border border-gray-200 text-gray-700 px-5 py-4 text-sm font-semibold">
                                            Este avance aún no ha iniciado.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Información relacionada --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-emerald-500"></div>

                            <div class="p-6 sm:p-8">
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
                                            Relación
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Información relacionada
                                        </h3>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div class="rounded-3xl border border-[#E8D8F2] bg-[#FDFBFF] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide mb-2">
                                            Curso
                                        </p>

                                        <h4 class="text-lg font-black text-gray-900">
                                            {{ $advance->course?->name ?? 'Curso no disponible' }}
                                        </h4>

                                        <p class="text-sm text-gray-600 mt-2 leading-relaxed">
                                            {{ $advance->course?->description ?? 'Sin descripción disponible.' }}
                                        </p>

                                        @if ($advance->course)
                                            <div class="mt-4">
                                                <a href="{{ route('admin.courses.show', $advance->course) }}"
                                                   class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                    Ver curso
                                                </a>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="rounded-3xl border border-[#E8D8F2] bg-[#FDFBFF] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide mb-2">
                                            Lección
                                        </p>

                                        <h4 class="text-lg font-black text-gray-900">
                                            {{ $advance->lesson?->title ?? 'Sin lección específica' }}
                                        </h4>

                                        <p class="text-sm text-gray-600 mt-2 leading-relaxed">
                                            {{ $advance->lesson?->description ?? 'Sin descripción disponible.' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Panel lateral --}}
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
                                                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6m6 0h6m-6 0H3m12 0h6m-6 0v-8a2 2 0 012-2h2a2 2 0 012 2v8m-6 0V5a2 2 0 012-2h2a2 2 0 012 2v14" />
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
                                            Porcentaje
                                        </p>

                                        <p class="text-4xl font-black text-[#692C93] mt-2">
                                            {{ $progress }}%
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Estado
                                        </p>

                                        <p class="mt-2 text-sm font-black text-gray-900">
                                            {{ $advanceStatus ?? 'Sin estado' }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Completado
                                        </p>

                                        <div class="mt-2">
                                            @if ($advance->completed)
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                    Sí
                                                </span>
                                            @else
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-700">
                                                    No
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Fechas --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-amber-500"></div>

                            <div class="p-6">
                                <h3 class="text-xl font-black text-gray-900 mb-4">
                                    Fechas
                                </h3>

                                <div class="space-y-4">
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Inicio
                                        </p>

                                        <p class="text-sm text-gray-800 mt-2">
                                            @if ($advance->started_at)
                                                <span data-local-datetime="{{ $advance->started_at->toIso8601String() }}">
                                                    {{ $advance->started_at->format('d/m/Y H:i') }}
                                                </span>
                                            @else
                                                No disponible
                                            @endif
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Finalización
                                        </p>

                                        <p class="text-sm text-gray-800 mt-2">
                                            @if ($advance->completed_at)
                                                <span data-local-datetime="{{ $advance->completed_at->toIso8601String() }}">
                                                    {{ $advance->completed_at->format('d/m/Y H:i') }}
                                                </span>
                                            @else
                                                Pendiente
                                            @endif
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Última actualización
                                        </p>

                                        <p class="text-sm text-gray-800 mt-2">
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

                        {{-- Acciones --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <h3 class="text-xl font-black text-gray-900 mb-4">
                                    Acciones
                                </h3>

                                <div class="space-y-3">
                                    <a href="{{ route('admin.advances.index') }}"
                                       class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                        Volver a avances
                                    </a>

                                    <a href="{{ route('admin.results.index') }}"
                                       class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                        Ver resultados
                                    </a>

                                    <form action="{{ route('admin.advances.destroy', $advance) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este avance?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                            Eliminar avance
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
                                $studentPercentage = $studentSummary['average_progress'] ?? 0;
                            @endphp

                            <div class="mb-5">
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-black text-gray-700">
                                        Promedio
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

                            <div class="grid grid-cols-2 gap-2 text-center">
                                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-3">
                                    <p class="text-xl font-black text-emerald-700">
                                        {{ $studentSummary['completed'] ?? 0 }}
                                    </p>

                                    <p class="text-xs text-emerald-700">
                                        Completados
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-amber-50 border border-amber-200 p-3">
                                    <p class="text-xl font-black text-amber-700">
                                        {{ $studentSummary['in_progress'] ?? 0 }}
                                    </p>

                                    <p class="text-xs text-amber-700">
                                        En proceso
                                    </p>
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
                                $coursePercentage = $courseSummary['average_progress'] ?? 0;
                            @endphp

                            <div class="mb-5">
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-black text-gray-700">
                                        Promedio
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

                            <div class="grid grid-cols-2 gap-2 text-center">
                                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-3">
                                    <p class="text-xl font-black text-emerald-700">
                                        {{ $courseSummary['completed'] ?? 0 }}
                                    </p>

                                    <p class="text-xs text-emerald-700">
                                        Completados
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-amber-50 border border-amber-200 p-3">
                                    <p class="text-xl font-black text-amber-700">
                                        {{ $courseSummary['in_progress'] ?? 0 }}
                                    </p>

                                    <p class="text-xs text-amber-700">
                                        En proceso
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Resumen estudiante-curso --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-blue-500"></div>

                        <div class="p-6">
                            <h3 class="text-xl font-black text-gray-900 mb-4">
                                Este estudiante en este curso
                            </h3>

                            @php
                                $studentCoursePercentage = $studentCourseSummary['average_progress'] ?? 0;
                            @endphp

                            <div class="mb-5">
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-black text-gray-700">
                                        Promedio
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

                            <div class="grid grid-cols-2 gap-2 text-center">
                                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-3">
                                    <p class="text-xl font-black text-emerald-700">
                                        {{ $studentCourseSummary['completed'] ?? 0 }}
                                    </p>

                                    <p class="text-xs text-emerald-700">
                                        Completados
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-amber-50 border border-amber-200 p-3">
                                    <p class="text-xl font-black text-amber-700">
                                        {{ $studentCourseSummary['in_progress'] ?? 0 }}
                                    </p>

                                    <p class="text-xs text-amber-700">
                                        En proceso
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Avances del estudiante en este curso --}}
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
                                    Avances del estudiante en este curso
                                </h3>

                                <p class="text-sm text-gray-600 mt-1">
                                    Historial de avances relacionados con este estudiante y curso.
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
                                    @forelse ($studentCourseAdvances as $studentCourseAdvance)
                                        @php
                                            $itemProgress = (int) ($studentCourseAdvance->progress_percentage ?? 0);
                                        @endphp

                                        <tr class="{{ $studentCourseAdvance->id === $advance->id ? 'bg-[#F9F5FC]' : 'hover:bg-[#FDFBFF]' }} transition">
                                            <td class="px-5 py-5 align-top">
                                                <p class="text-sm font-black text-gray-900">
                                                    {{ $studentCourseAdvance->lesson?->title ?? 'Sin lección específica' }}
                                                </p>
                                            </td>

                                            <td class="px-5 py-5 align-top text-center min-w-52">
                                                <div class="flex items-center justify-center gap-3">
                                                    <div class="w-28 h-3 bg-[#E8D8F2] rounded-full overflow-hidden">
                                                        <div class="h-3 bg-[#692C93] rounded-full"
                                                             style="width: {{ min($itemProgress, 100) }}%;">
                                                        </div>
                                                    </div>

                                                    <span class="text-sm font-black text-[#692C93]">
                                                        {{ $itemProgress }}%
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="px-5 py-5 align-top text-center">
                                                @if ($studentCourseAdvance->completed || $itemProgress >= 100)
                                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                        Completado
                                                    </span>
                                                @elseif ($itemProgress >= 80)
                                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-purple-100 text-purple-700">
                                                        Casi terminado
                                                    </span>
                                                @elseif ($itemProgress >= 50)
                                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-700">
                                                        En progreso
                                                    </span>
                                                @elseif ($itemProgress > 0)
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
                                                    @if ($studentCourseAdvance->started_at)
                                                        <span data-local-datetime="{{ $studentCourseAdvance->started_at->toIso8601String() }}">
                                                            {{ $studentCourseAdvance->started_at->format('d/m/Y H:i') }}
                                                        </span>
                                                    @else
                                                        No disponible
                                                    @endif
                                                </p>
                                            </td>

                                            <td class="px-5 py-5 align-top">
                                                <p class="text-sm text-gray-700">
                                                    @if ($studentCourseAdvance->completed_at)
                                                        <span data-local-datetime="{{ $studentCourseAdvance->completed_at->toIso8601String() }}">
                                                            {{ $studentCourseAdvance->completed_at->format('d/m/Y H:i') }}
                                                        </span>
                                                    @else
                                                        Pendiente
                                                    @endif
                                                </p>
                                            </td>

                                            <td class="px-5 py-5 align-top text-right">
                                                @if ($studentCourseAdvance->id === $advance->id)
                                                    <span class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#F1E3FA] text-[#692C93] text-xs font-black border border-[#E8D8F2]">
                                                        Actual
                                                    </span>
                                                @else
                                                    <a href="{{ route('admin.advances.show', $studentCourseAdvance) }}"
                                                       class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                        Ver
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-5 py-14 text-center">
                                                <div class="mx-auto w-20 h-20 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-5">
                                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                                    </svg>
                                                </div>

                                                <h3 class="text-xl font-black text-gray-900">
                                                    No hay más avances registrados
                                                </h3>

                                                <p class="mt-2 text-sm text-gray-500">
                                                    No hay más avances para este estudiante en este curso.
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