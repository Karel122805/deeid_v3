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

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 12l2 2 4-4M7 4h10a2 2 0 012 2v14l-7-3-7 3V6a2 2 0 012-2z" />
                        </svg>

                        Detalle de meta
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Meta #{{ $goal->id }}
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
                                        {{ $goal->title }}
                                    </h2>

                                    <p class="mt-3 text-sm text-white/75 break-all">
                                        {{ $goal->slug }}
                                    </p>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-7">
                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Estado actual
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $goal->active ? 'Activa' : 'Inactiva' }}
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Prioridad
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $goal->priority }}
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
                                                          d="M9 12l2 2 4-4M7 4h10a2 2 0 012 2v14l-7-3-7 3V6a2 2 0 012-2z" />
                                                </svg>
                                            </div>

                                            <p class="text-sm font-black text-white">
                                                Meta académica
                                            </p>

                                            <p class="mt-2 text-xs text-white/70 leading-relaxed">
                                                Propósito definido dentro de la estructura del curso.
                                            </p>

                                            <div class="mt-5">
                                                @if ($goal->active)
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                        Meta activa
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                        Meta inactiva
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
                            {{ $goal->title }}
                        </h3>

                        <div class="mt-5 rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                            <p class="text-base text-gray-800 leading-relaxed whitespace-pre-line">
                                {{ $goal->description ?? 'Esta meta no tiene descripción registrada.' }}
                            </p>
                        </div>

                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('admin.courses.goals.index', $course) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver a metas
                            </a>

                            <a href="{{ route('admin.courses.goals.edit', [$course, $goal]) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-amber-500 text-white text-sm font-black hover:bg-amber-600 transition">
                                Editar meta
                            </a>

                            <a href="{{ route('admin.courses.show', $course) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                Ver curso
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Detalles --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

                    {{-- Datos de la meta --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-[#692C93]"></div>

                        <div class="p-6 sm:p-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 12l2 2 4-4M7 4h10a2 2 0 012 2v14l-7-3-7 3V6a2 2 0 012-2z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.35em]">
                                        Meta
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Datos de la meta
                                    </h3>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Título
                                    </p>

                                    <p class="mt-2 text-base font-black text-gray-900">
                                        {{ $goal->title }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Slug
                                    </p>

                                    <p class="mt-2 text-base text-gray-900 break-all">
                                        {{ $goal->slug }}
                                    </p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Prioridad
                                        </p>

                                        <p class="mt-2 text-3xl font-black text-[#692C93]">
                                            {{ $goal->priority }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Estado
                                        </p>

                                        <div class="mt-2">
                                            @if ($goal->active)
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

                    {{-- Curso relacionado --}}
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
                                    <p class="text-xs font-black text-emerald-700 uppercase tracking-[0.35em]">
                                        Curso
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Curso relacionado
                                    </h3>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Nombre del curso
                                    </p>

                                    <p class="mt-2 text-base font-black text-gray-900">
                                        {{ $course->name }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Slug del curso
                                    </p>

                                    <p class="mt-2 text-base text-gray-900 break-all">
                                        {{ $course->slug }}
                                    </p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Estado del curso
                                        </p>

                                        <p class="mt-2 text-base font-black text-gray-900">
                                            @if ($course->status === 'published')
                                                Publicado
                                            @elseif ($course->status === 'draft')
                                                Borrador
                                            @else
                                                Inactivo
                                            @endif
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Duración
                                        </p>

                                        <p class="mt-2 text-base font-black text-gray-900">
                                            {{ $course->duration ?? 'No registrada' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Descripción completa --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2 bg-[#692C93]"></div>

                    <div class="p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.35em]">
                                    Descripción
                                </p>

                                <h3 class="text-2xl font-black text-gray-900">
                                    Descripción de la meta
                                </h3>
                            </div>
                        </div>

                        <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                            <p class="text-base text-gray-900 leading-relaxed whitespace-pre-line">
                                {{ $goal->description ?? 'Esta meta no tiene descripción registrada.' }}
                            </p>
                        </div>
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
                                    @if ($goal->created_at)
                                        <span data-local-datetime="{{ $goal->created_at->toIso8601String() }}">
                                            {{ $goal->created_at->format('d/m/Y H:i') }}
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
                                    @if ($goal->updated_at)
                                        <span data-local-datetime="{{ $goal->updated_at->toIso8601String() }}">
                                            {{ $goal->updated_at->format('d/m/Y H:i') }}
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
                            <a href="{{ route('admin.courses.goals.edit', [$course, $goal]) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-amber-500 text-white text-sm font-black hover:bg-amber-600 transition">
                                Editar meta
                            </a>

                            <a href="{{ route('admin.courses.goals.index', $course) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver a metas
                            </a>

                            <a href="{{ route('admin.courses.show', $course) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                Volver al curso
                            </a>

                            <form action="{{ route('admin.courses.goals.destroy', [$course, $goal]) }}"
                                  method="POST"
                                  onsubmit="return confirm('¿Seguro que deseas eliminar esta meta? Esta acción no se puede deshacer.');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                    Eliminar meta
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>