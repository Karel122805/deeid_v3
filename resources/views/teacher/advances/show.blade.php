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
                    $progress = (int) ($advance->progress_percentage ?? 0);
                @endphp

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>

                        Detalle del avance
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Avance del estudiante
                    </h1>
                </div>

                {{-- Ficha superior tipo detalle --}}
                <div class="bg-white rounded-[2rem] shadow-xl border border-[#E8D8F2] overflow-hidden mb-8">
                    <div class="grid grid-cols-1 lg:grid-cols-5">

                        {{-- Bloque morado --}}
                        <div class="lg:col-span-2 relative min-h-[300px] bg-[#692C93] overflow-hidden">
                            <div class="absolute inset-0 opacity-20"
                                 style="background-image: radial-gradient(circle at 18px 18px, rgba(255,255,255,0.35) 2px, transparent 0); background-size: 34px 34px;">
                            </div>

                            <div class="relative h-full min-h-[300px] p-7 flex flex-col justify-between text-white">
                                <div>
                                    <div class="w-16 h-16 rounded-3xl bg-white/15 border border-white/20 flex items-center justify-center">
                                        <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                    </div>

                                    <p class="mt-6 text-xs font-black uppercase tracking-[0.20em] text-white/75">
                                        DEEI V3
                                    </p>

                                    <h2 class="mt-2 text-2xl sm:text-3xl font-black leading-tight">
                                        Progreso registrado
                                    </h2>
                                </div>

                                <div>
                                    <div class="flex items-center justify-between text-sm mb-2">
                                        <span class="font-semibold text-white/80">
                                            Progreso actual
                                        </span>

                                        <span class="font-black text-white">
                                            {{ $progress }}%
                                        </span>
                                    </div>

                                    <div class="w-full h-5 bg-white/20 rounded-full overflow-hidden">
                                        <div class="h-5 bg-white rounded-full"
                                             style="width: {{ min($progress, 100) }}%;">
                                        </div>
                                    </div>

                                    <div class="mt-4 grid grid-cols-2 gap-3">
                                        <div class="rounded-3xl bg-white/15 border border-white/20 p-4">
                                            <p class="text-xs text-white/70 font-bold">
                                                Porcentaje
                                            </p>

                                            <p class="mt-1 text-3xl font-black">
                                                {{ $progress }}%
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/15 border border-white/20 p-4">
                                            <p class="text-xs text-white/70 font-bold">
                                                Estado
                                            </p>

                                            <p class="mt-1 text-xl font-black">
                                                @if ($advance->completed || $progress >= 100)
                                                    Completado
                                                @elseif ($progress >= 80)
                                                    Casi terminado
                                                @elseif ($progress >= 50)
                                                    En progreso
                                                @elseif ($progress > 0)
                                                    Iniciado
                                                @else
                                                    Sin iniciar
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Datos principales --}}
                        <div class="lg:col-span-3 p-7 sm:p-8">
                            <div class="flex flex-col xl:flex-row xl:items-start xl:justify-between gap-6">
                                <div class="flex-1">
                                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#F1E3FA] text-[#692C93] text-sm font-black mb-4">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>

                                        Avance #{{ $advance->id }}
                                    </div>

                                    <h3 class="text-2xl sm:text-3xl font-black text-gray-900 leading-tight">
                                        {{ $advance->student?->user?->name ?? 'Sin nombre' }}
                                        {{ $advance->student?->user?->last_name ?? '' }}
                                    </h3>

                                    <p class="mt-3 text-sm text-gray-600 break-all">
                                        {{ $advance->student?->user?->email ?? 'Sin correo' }}
                                    </p>

                                    <div class="mt-5 flex flex-wrap gap-2">
                                        @if ($advance->completed || $progress >= 100)
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                Completado
                                            </span>
                                        @elseif ($progress >= 80)
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                                Casi terminado
                                            </span>
                                        @elseif ($progress >= 50)
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-amber-100 text-amber-700">
                                                En progreso
                                            </span>
                                        @elseif ($progress > 0)
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-blue-100 text-blue-700">
                                                Iniciado
                                            </span>
                                        @else
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                                Sin iniciar
                                            </span>
                                        @endif

                                        <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                            {{ $progress }}%
                                        </span>

                                        @if ($advance->completed)
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                Completado: Sí
                                            </span>
                                        @else
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-amber-100 text-amber-700">
                                                Completado: No
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="mt-7 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Curso
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        {{ $advance->course?->name ?? 'Sin curso' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Lección
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        {{ $advance->lesson?->title ?? 'Sin lección específica' }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-7 flex flex-wrap items-center gap-3">
                                <a href="{{ route('teacher.advances.index') }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                    Ver avances
                                </a>

                                <a href="{{ route('teacher.courses.index') }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Mis cursos
                                </a>

                                <a href="{{ route('teacher.dashboard') }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-800 text-white text-sm font-black hover:bg-gray-900 transition">
                                    Panel
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Contenido principal --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">

                    {{-- Columna principal --}}
                    <div class="lg:col-span-8 space-y-6">

                        {{-- Progreso --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M9 17v-6a2 2 0 012-2h8M9 17H5a2 2 0 01-2-2V7a2 2 0 012-2h4m0 12l4 4m0 0l4-4m-4 4V9" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                            Progreso
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Estado actual del avance
                                        </h3>
                                    </div>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-6">
                                    <div class="flex items-center justify-between text-sm mb-3">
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

                                <div class="mt-6">
                                    @if ($advance->completed || $progress >= 100)
                                        <div class="rounded-3xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 text-sm font-bold">
                                            Este avance está completado.
                                        </div>
                                    @elseif ($progress >= 80)
                                        <div class="rounded-3xl bg-[#F1E3FA] border border-[#E3C8F2] text-[#692C93] px-5 py-4 text-sm font-bold">
                                            El estudiante está muy cerca de completar este avance.
                                        </div>
                                    @elseif ($progress >= 50)
                                        <div class="rounded-3xl bg-amber-50 border border-amber-200 text-amber-800 px-5 py-4 text-sm font-bold">
                                            El estudiante tiene un avance medio en este registro.
                                        </div>
                                    @elseif ($progress > 0)
                                        <div class="rounded-3xl bg-blue-50 border border-blue-200 text-blue-800 px-5 py-4 text-sm font-bold">
                                            El estudiante ya inició este avance.
                                        </div>
                                    @else
                                        <div class="rounded-3xl bg-gray-50 border border-gray-200 text-gray-700 px-5 py-4 text-sm font-bold">
                                            Este avance aún no ha iniciado.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Información relacionada --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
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
                                            Relación
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Curso y lección relacionados
                                        </h3>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div class="rounded-3xl border border-[#E8D8F2] bg-[#FDFBFF] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Curso
                                        </p>

                                        <h4 class="mt-2 text-lg font-black text-gray-900">
                                            {{ $advance->course?->name ?? 'Curso no disponible' }}
                                        </h4>

                                        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                                            {{ $advance->course?->description ?? 'Sin descripción disponible.' }}
                                        </p>

                                        @if ($advance->course)
                                            <div class="mt-5">
                                                <a href="{{ route('teacher.courses.show', $advance->course) }}"
                                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                    Ver curso
                                                </a>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="rounded-3xl border border-[#E8D8F2] bg-[#FDFBFF] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Lección
                                        </p>

                                        <h4 class="mt-2 text-lg font-black text-gray-900">
                                            {{ $advance->lesson?->title ?? 'Sin lección específica' }}
                                        </h4>

                                        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                                            {{ $advance->lesson?->description ?? 'Sin descripción disponible.' }}
                                        </p>

                                        @if ($advance->course && $advance->lesson)
                                            <div class="mt-5">
                                                <a href="{{ route('teacher.courses.lessons.show', [$advance->course, $advance->lesson]) }}"
                                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                                    Ver lección
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Panel lateral --}}
                    <div class="lg:col-span-4 space-y-6">

                        {{-- Resumen rápido --}}
                        <div class="bg-[#4B1F69] rounded-3xl shadow-xl border border-white/10 overflow-hidden relative">
                            <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full bg-white/10"></div>
                            <div class="absolute -left-10 -bottom-10 w-36 h-36 rounded-full bg-white/10"></div>

                            <div class="relative p-6 text-white">
                                <div class="w-14 h-14 rounded-2xl bg-white/15 flex items-center justify-center mb-5">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>

                                <p class="text-sm text-white/80 font-semibold">
                                    Porcentaje
                                </p>

                                <p class="mt-1 text-5xl font-black">
                                    {{ $progress }}%
                                </p>

                                <p class="mt-3 text-sm text-white/80 leading-relaxed">
                                    {{ $advanceStatus ?? 'Sin estado' }}
                                </p>

                                <div class="mt-6 space-y-3">
                                    <div class="flex items-center justify-between border-t border-white/10 pt-3">
                                        <span class="text-sm text-white/75">
                                            Completado
                                        </span>

                                        <span class="text-sm font-black text-white">
                                            {{ $advance->completed ? 'Sí' : 'No' }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between border-t border-white/10 pt-3">
                                        <span class="text-sm text-white/75">
                                            Avance
                                        </span>

                                        <span class="text-sm font-black text-white">
                                            #{{ $advance->id }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Fechas --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#F59E0B]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M8 7V3m8 4V3M5 11h14M7 21h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-amber-700 uppercase tracking-[0.20em]">
                                            Registro
                                        </p>

                                        <h3 class="text-lg font-black text-gray-900">
                                            Fechas
                                        </h3>
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Inicio
                                        </p>

                                        <p class="mt-1 text-sm font-bold text-gray-900">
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

                                        <p class="mt-1 text-sm font-bold text-gray-900">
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

                                        <p class="mt-1 text-sm font-bold text-gray-900">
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
                                <div class="flex items-center gap-3 mb-5">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                            Navegación
                                        </p>

                                        <h3 class="text-lg font-black text-gray-900">
                                            Accesos rápidos
                                        </h3>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <a href="{{ route('teacher.advances.index') }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                        Volver a avances
                                    </a>

                                    <a href="{{ route('teacher.courses.index') }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-white text-[#692C93] text-xs font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                        Mis cursos
                                    </a>

                                    <a href="{{ route('teacher.dashboard') }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-gray-100 text-gray-700 text-xs font-black hover:bg-gray-200 transition">
                                        Panel del profesor
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Resúmenes inferiores --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                    {{-- Resumen del estudiante --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-[#692C93]"></div>

                        <div class="p-6">
                            <h4 class="text-lg font-black text-gray-900 mb-4">
                                Desempeño del estudiante en tus cursos
                            </h4>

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

                            <div class="grid grid-cols-2 gap-3 text-center">
                                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4">
                                    <p class="text-2xl font-black text-emerald-800">
                                        {{ $studentSummary['completed'] ?? 0 }}
                                    </p>

                                    <p class="text-xs text-emerald-700 font-bold">
                                        Completados
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4">
                                    <p class="text-2xl font-black text-amber-800">
                                        {{ $studentSummary['in_progress'] ?? 0 }}
                                    </p>

                                    <p class="text-xs text-amber-700 font-bold">
                                        En proceso
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Resumen del curso --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-[#4F9F6E]"></div>

                        <div class="p-6">
                            <h4 class="text-lg font-black text-gray-900 mb-4">
                                Desempeño general del curso
                            </h4>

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

                            <div class="grid grid-cols-2 gap-3 text-center">
                                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4">
                                    <p class="text-2xl font-black text-emerald-800">
                                        {{ $courseSummary['completed'] ?? 0 }}
                                    </p>

                                    <p class="text-xs text-emerald-700 font-bold">
                                        Completados
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4">
                                    <p class="text-2xl font-black text-amber-800">
                                        {{ $courseSummary['in_progress'] ?? 0 }}
                                    </p>

                                    <p class="text-xs text-amber-700 font-bold">
                                        En proceso
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Resumen estudiante-curso --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-[#B15CE0]"></div>

                        <div class="p-6">
                            <h4 class="text-lg font-black text-gray-900 mb-4">
                                Este estudiante en este curso
                            </h4>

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

                            <div class="grid grid-cols-2 gap-3 text-center">
                                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4">
                                    <p class="text-2xl font-black text-emerald-800">
                                        {{ $studentCourseSummary['completed'] ?? 0 }}
                                    </p>

                                    <p class="text-xs text-emerald-700 font-bold">
                                        Completados
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4">
                                    <p class="text-2xl font-black text-amber-800">
                                        {{ $studentCourseSummary['in_progress'] ?? 0 }}
                                    </p>

                                    <p class="text-xs text-amber-700 font-bold">
                                        En proceso
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Avances del estudiante en este curso --}}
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
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                    Historial
                                </p>

                                <h3 class="text-xl font-black text-gray-900">
                                    Avances del estudiante en este curso
                                </h3>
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

                                        <tr class="{{ $studentCourseAdvance->id === $advance->id ? 'bg-[#F1E3FA]' : 'hover:bg-[#FDFBFF]' }} transition">
                                            <td class="px-5 py-5 align-top">
                                                <p class="text-sm font-black text-gray-900">
                                                    {{ $studentCourseAdvance->lesson?->title ?? 'Sin lección específica' }}
                                                </p>
                                            </td>

                                            <td class="px-5 py-5 align-top text-center min-w-48">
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
                                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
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
                                                    <span class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#F1E3FA] text-[#692C93] text-xs font-black">
                                                        Actual
                                                    </span>
                                                @else
                                                    <a href="{{ route('teacher.advances.show', $studentCourseAdvance) }}"
                                                       class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                        Ver
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-5 py-12 text-center">
                                                <div class="max-w-md mx-auto">
                                                    <div class="mx-auto w-16 h-16 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-4">
                                                        <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2"
                                                             viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                  d="M13 10V3L4 14h7v7l9-11h-7z" />
                                                        </svg>
                                                    </div>

                                                    <h3 class="text-lg font-black text-gray-900">
                                                        No hay más avances registrados
                                                    </h3>

                                                    <p class="mt-2 text-sm text-gray-500">
                                                        No hay más avances registrados para este estudiante en este curso.
                                                    </p>
                                                </div>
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