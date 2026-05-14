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
                    $coursesCollection = $courses->getCollection();

                    $publishedCount = $coursesCollection->where('status', 'published')->count();
                    $draftCount = $coursesCollection->where('status', 'draft')->count();
                    $inactiveCount = $coursesCollection->filter(function ($course) {
                        return ! in_array($course->status, ['published', 'draft']);
                    })->count();
                @endphp

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>

                        Cursos
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Administración de cursos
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
                                        Lista de cursos
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Administra los cursos registrados en la plataforma, asigna profesores y controla su estado de publicación.
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        <a href="{{ route('admin.courses.create') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Crear curso

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M12 4v16m8-8H4" />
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
                                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Total de cursos
                            </p>

                            <p class="mt-1 text-5xl font-black">
                                {{ $courses->total() }}
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                Cursos registrados en el sistema.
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
                                Organización del contenido educativo
                            </h3>

                            <p class="mt-2 text-sm leading-relaxed">
                                Desde este módulo puedes crear cursos, asignar profesores, definir duración, prioridad y revisar si están publicados, en borrador o inactivos.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Resumen rápido --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="bg-white rounded-3xl border border-emerald-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 13l4 4L19 7" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-emerald-700">
                            Publicados
                        </p>

                        <p class="text-4xl font-black text-emerald-800 mt-2">
                            {{ $publishedCount }}
                        </p>

                        <p class="mt-2 text-xs font-bold text-gray-400">
                            En esta página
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
                            Borradores
                        </p>

                        <p class="text-4xl font-black text-amber-800 mt-2">
                            {{ $draftCount }}
                        </p>

                        <p class="mt-2 text-xs font-bold text-gray-400">
                            En esta página
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-gray-100 text-gray-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M18.364 18.364A9 9 0 115.636 5.636m12.728 12.728L5.636 5.636" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-gray-700">
                            Inactivos
                        </p>

                        <p class="text-4xl font-black text-gray-800 mt-2">
                            {{ $inactiveCount }}
                        </p>

                        <p class="mt-2 text-xs font-bold text-gray-400">
                            En esta página
                        </p>
                    </div>
                </div>

                {{-- Contenido --}}
                @if ($courses->count())

                    {{-- Cards para móvil/tablet --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:hidden gap-6 mb-8">
                        @foreach ($courses as $course)
                            <div class="group bg-white rounded-3xl border border-[#E8D8F2] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden">
                                <div class="h-2
                                    @if ($course->status === 'published') bg-emerald-500
                                    @elseif ($course->status === 'draft') bg-amber-400
                                    @else bg-gray-500
                                    @endif">
                                </div>

                                <div class="p-6">
                                    <div class="flex items-start gap-4">
                                        <div class="w-16 h-16 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center shrink-0 group-hover:scale-110 transition overflow-hidden">
                                            @if ($course->image)
                                                <img src="{{ asset('storage/' . $course->image) }}"
                                                     alt="{{ $course->name }}"
                                                     class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                </svg>
                                            @endif
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <h3 class="text-lg font-black text-gray-900 leading-tight">
                                                {{ $course->name }}
                                            </h3>

                                            <p class="mt-1 text-sm text-gray-500 break-all">
                                                {{ $course->slug }}
                                            </p>

                                            <p class="mt-2 text-xs font-bold text-gray-400">
                                                Curso #{{ $course->id }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-5 flex flex-wrap gap-2">
                                        @if ($course->status === 'published')
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                Publicado
                                            </span>
                                        @elseif ($course->status === 'draft')
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-amber-100 text-amber-700">
                                                Borrador
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                                Inactivo
                                            </span>
                                        @endif

                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                            Prioridad {{ $course->priority }}
                                        </span>

                                        @if ($course->created_at)
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                                <span data-local-datetime="{{ $course->created_at->toIso8601String() }}">
                                                    {{ $course->created_at->format('d/m/Y H:i') }}
                                                </span>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="mt-5 space-y-3">
                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Profesor asignado
                                            </p>

                                            <p class="mt-1 text-sm font-bold text-gray-900">
                                                @if ($course->teacher && $course->teacher->user)
                                                    {{ $course->teacher->user->name }}
                                                    {{ $course->teacher->user->last_name }}
                                                @else
                                                    Sin profesor
                                                @endif
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Duración
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700">
                                                {{ $course->duration ?? 'No definida' }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Registro
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700">
                                                @if ($course->created_at)
                                                    <span data-local-datetime="{{ $course->created_at->toIso8601String() }}">
                                                        {{ $course->created_at->format('d/m/Y H:i') }}
                                                    </span>
                                                @else
                                                    Sin fecha registrada
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <a href="{{ route('admin.courses.show', $course) }}"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver
                                        </a>

                                        <a href="{{ route('admin.courses.edit', $course) }}"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-amber-500 text-white text-sm font-black hover:bg-amber-600 transition">
                                            Editar
                                        </a>

                                        <form action="{{ route('admin.courses.destroy', $course) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar este curso?');"
                                              class="sm:col-span-2">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Tabla moderna para escritorio --}}
                    <div class="hidden xl:block bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-[#692C93]"></div>

                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                        Registro
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Lista de cursos
                                    </h3>
                                </div>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="min-w-full">
                                    <thead>
                                        <tr class="bg-[#F9F5FC] border border-[#E8D8F2]">
                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider rounded-l-2xl">
                                                Curso
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Profesor
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Estado
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Prioridad
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Duración
                                            </th>

                                            <th class="px-5 py-4 text-right text-xs font-black text-[#692C93] uppercase tracking-wider rounded-r-2xl">
                                                Acciones
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-[#E8D8F2]">
                                        @foreach ($courses as $course)
                                            <tr class="hover:bg-[#FDFBFF] transition">
                                                {{-- Curso --}}
                                                <td class="px-5 py-5 align-top">
                                                    <div class="flex items-start gap-3">
                                                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center shrink-0 overflow-hidden">
                                                            @if ($course->image)
                                                                <img src="{{ asset('storage/' . $course->image) }}"
                                                                     alt="{{ $course->name }}"
                                                                     class="w-full h-full object-cover">
                                                            @else
                                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                                                     viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                                </svg>
                                                            @endif
                                                        </div>

                                                        <div>
                                                            <p class="text-sm font-black text-gray-900">
                                                                {{ $course->name }}
                                                            </p>

                                                            <p class="text-xs text-gray-500 break-all">
                                                                {{ $course->slug }}
                                                            </p>

                                                            <p class="text-xs text-gray-500 mt-1">
                                                                Registrado:
                                                                @if ($course->created_at)
                                                                    <span data-local-datetime="{{ $course->created_at->toIso8601String() }}">
                                                                        {{ $course->created_at->format('d/m/Y H:i') }}
                                                                    </span>
                                                                @else
                                                                    Sin fecha
                                                                @endif
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>

                                                {{-- Profesor --}}
                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm font-bold text-gray-900">
                                                        @if ($course->teacher && $course->teacher->user)
                                                            {{ $course->teacher->user->name }}
                                                            {{ $course->teacher->user->last_name }}
                                                        @else
                                                            <span class="text-gray-400">Sin profesor</span>
                                                        @endif
                                                    </p>

                                                    <p class="text-xs text-gray-500 mt-1">
                                                        Profesor asignado
                                                    </p>
                                                </td>

                                                {{-- Estado --}}
                                                <td class="px-5 py-5 align-top">
                                                    @if ($course->status === 'published')
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                            Publicado
                                                        </span>
                                                    @elseif ($course->status === 'draft')
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-amber-100 text-amber-700">
                                                            Borrador
                                                        </span>
                                                    @else
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                                            Inactivo
                                                        </span>
                                                    @endif
                                                </td>

                                                {{-- Prioridad --}}
                                                <td class="px-5 py-5 align-top">
                                                    <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                                        {{ $course->priority }}
                                                    </span>
                                                </td>

                                                {{-- Duración --}}
                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm font-bold text-gray-900">
                                                        {{ $course->duration ?? 'No definida' }}
                                                    </p>
                                                </td>

                                                {{-- Acciones --}}
                                                <td class="px-5 py-5 align-top text-right">
                                                    <div class="flex flex-wrap justify-end gap-2">
                                                        <a href="{{ route('admin.courses.show', $course) }}"
                                                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                            Ver
                                                        </a>

                                                        <a href="{{ route('admin.courses.edit', $course) }}"
                                                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-amber-500 text-white text-xs font-black hover:bg-amber-600 transition">
                                                            Editar
                                                        </a>

                                                        <form action="{{ route('admin.courses.destroy', $course) }}"
                                                              method="POST"
                                                              onsubmit="return confirm('¿Seguro que deseas eliminar este curso?');">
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
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Paginación --}}
                    <div class="mt-8">
                        {{ $courses->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-3xl border border-dashed border-[#D8BFE8] shadow-sm p-10 text-center">
                        <div class="mx-auto w-20 h-20 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-5">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-black text-gray-900">
                            Todavía no hay cursos registrados
                        </h3>

                        <p class="text-gray-600 mt-2 max-w-xl mx-auto">
                            Crea el primer curso para comenzar a organizar el contenido educativo de DEEI V3.
                        </p>

                        <div class="mt-6 flex flex-col sm:flex-row justify-center gap-3">
                            <a href="{{ route('admin.courses.create') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Crear curso
                            </a>

                            <a href="{{ route('admin.dashboard') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                Volver al panel
                            </a>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>