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

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>

                        Detalle del estudiante
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        {{ $student->user?->name ?? 'Sin nombre' }}
                        {{ $student->user?->last_name ?? '' }}
                    </h1>
                </div>

                {{-- Ficha superior tipo detalle --}}
                <div class="bg-white rounded-[2rem] shadow-xl border border-[#E8D8F2] overflow-hidden mb-8">
                    <div class="grid grid-cols-1 lg:grid-cols-5">

                        {{-- Bloque morado --}}
                        <div class="lg:col-span-2 relative min-h-[280px] bg-[#692C93] overflow-hidden">
                            <div class="absolute inset-0 opacity-20"
                                 style="background-image: radial-gradient(circle at 18px 18px, rgba(255,255,255,0.35) 2px, transparent 0); background-size: 34px 34px;">
                            </div>

                            <div class="relative h-full min-h-[280px] p-7 flex flex-col justify-between text-white">
                                <div>
                                    <div class="w-20 h-20 rounded-3xl bg-white/15 border border-white/20 flex items-center justify-center">
                                        @if ($student->user?->image)
                                            <img src="{{ asset('storage/' . $student->user->image) }}"
                                                 alt="{{ $student->user->name }}"
                                                 class="w-full h-full rounded-3xl object-cover">
                                        @else
                                            <svg class="w-11 h-11" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        @endif
                                    </div>

                                    <p class="mt-6 text-xs font-black uppercase tracking-[0.20em] text-white/75">
                                        DEEI V3
                                    </p>

                                    <h2 class="mt-2 text-2xl sm:text-3xl font-black leading-tight">
                                        Ficha del estudiante
                                    </h2>
                                </div>

                                <div class="grid grid-cols-3 gap-3">
                                    <div class="rounded-3xl bg-white/15 border border-white/20 p-4">
                                        <p class="text-xs text-white/70 font-bold">
                                            Cursos
                                        </p>

                                        <p class="mt-1 text-3xl font-black">
                                            {{ $student->courses->count() }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-white/15 border border-white/20 p-4">
                                        <p class="text-xs text-white/70 font-bold">
                                            Resultados
                                        </p>

                                        <p class="mt-1 text-3xl font-black">
                                            {{ $student->results->count() }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-white/15 border border-white/20 p-4">
                                        <p class="text-xs text-white/70 font-bold">
                                            Avances
                                        </p>

                                        <p class="mt-1 text-3xl font-black">
                                            {{ $student->advances->count() }}
                                        </p>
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
                                                  d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                        </svg>

                                        Información general
                                    </div>

                                    <h3 class="text-2xl sm:text-3xl font-black text-gray-900 leading-tight">
                                        {{ $student->user?->name ?? 'Sin nombre' }}
                                        {{ $student->user?->last_name ?? '' }}
                                    </h3>

                                    <p class="mt-3 text-sm text-gray-600 break-all">
                                        {{ $student->user?->email ?? 'Sin correo registrado' }}
                                    </p>

                                    <div class="mt-5 flex flex-wrap gap-2">
                                        @if ($student->active)
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                Activo
                                            </span>
                                        @else
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                Inactivo
                                            </span>
                                        @endif

                                        <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                            {{ $student->courses->count() }} cursos
                                        </span>

                                        <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                            ID estudiante: {{ $student->id }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-7 grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Teléfono
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        {{ $student->phone ?? 'No registrado' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Número de control
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        {{ $student->control_number ?? 'No registrado' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Carrera
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        {{ $student->career ?? 'No registrada' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Semestre
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        {{ $student->semester ?? 'No registrado' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5 md:col-span-2">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Correo electrónico
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900 break-all">
                                        {{ $student->user?->email ?? 'Sin correo registrado' }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-7 flex flex-wrap items-center gap-3">
                                <a href="{{ route('teacher.students.index') }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                    Ver estudiantes
                                </a>

                                <a href="{{ route('teacher.results.index') }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Resultados
                                </a>

                                <a href="{{ route('teacher.advances.index') }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Avances
                                </a>

                                <a href="{{ route('teacher.dashboard') }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-800 text-white text-sm font-black hover:bg-gray-900 transition">
                                    Panel profesor
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Contenido --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    {{-- Principal --}}
                    <div class="lg:col-span-8 space-y-6">

                        {{-- Cursos inscritos --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                            Cursos
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Cursos inscritos de este profesor
                                        </h3>
                                    </div>
                                </div>

                                @if ($student->courses->count())
                                    <div class="space-y-4">
                                        @foreach ($student->courses as $course)
                                            <div class="rounded-3xl border border-[#E8D8F2] bg-[#FDFBFF] p-5">
                                                <div class="flex flex-col xl:flex-row xl:items-start xl:justify-between gap-4">
                                                    <div class="min-w-0">
                                                        <div class="flex flex-wrap gap-2 mb-3">
                                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                                                {{ $course->pivot?->status ?? 'Inscrito' }}
                                                            </span>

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
                                                                    {{ $course->status ?? 'Sin estado' }}
                                                                </span>
                                                            @endif
                                                        </div>

                                                        <h4 class="text-lg font-black text-gray-900">
                                                            {{ $course->name }}
                                                        </h4>

                                                        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                                                            {{ $course->description ?? 'Sin descripción.' }}
                                                        </p>

                                                        <p class="mt-3 text-xs text-gray-500">
                                                            Inscrito:
                                                            @if ($course->pivot?->enrolled_at)
                                                                <span data-local-datetime="{{ \Carbon\Carbon::parse($course->pivot->enrolled_at)->toIso8601String() }}">
                                                                    {{ \Carbon\Carbon::parse($course->pivot->enrolled_at)->format('d/m/Y H:i') }}
                                                                </span>
                                                            @else
                                                                Sin fecha
                                                            @endif
                                                        </p>
                                                    </div>

                                                    <div class="shrink-0">
                                                        <a href="{{ route('teacher.courses.show', $course) }}"
                                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                            Ver curso
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="rounded-3xl border border-dashed border-[#D8BFE8] bg-[#FDFBFF] p-8 text-center">
                                        <div class="mx-auto w-16 h-16 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-4">
                                            <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                            </svg>
                                        </div>

                                        <h3 class="text-lg font-black text-gray-900">
                                            Sin cursos inscritos
                                        </h3>

                                        <p class="text-sm text-gray-600 mt-2">
                                            Este estudiante no tiene cursos inscritos asignados a tu perfil.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Resultados --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#B15CE0]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#B15CE0] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M9 17v-6a2 2 0 012-2h8M9 17H5a2 2 0 01-2-2V7a2 2 0 012-2h4m0 12l4 4m0 0l4-4m-4 4V9" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#B15CE0] uppercase tracking-[0.20em]">
                                            Evaluación
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Resultados del estudiante
                                        </h3>
                                    </div>
                                </div>

                                @if ($student->results->count())
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full">
                                            <thead>
                                                <tr class="bg-[#F9F5FC] border border-[#E8D8F2]">
                                                    <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider rounded-l-2xl">
                                                        Curso
                                                    </th>
                                                    <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                        Lección
                                                    </th>
                                                    <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                        Resultado
                                                    </th>
                                                    <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                        Puntaje
                                                    </th>
                                                    <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider rounded-r-2xl">
                                                        Fecha
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody class="divide-y divide-[#E8D8F2]">
                                                @foreach ($student->results as $result)
                                                    <tr class="hover:bg-[#FDFBFF] transition">
                                                        <td class="px-5 py-5 text-sm font-bold text-gray-900 align-top">
                                                            {{ $result->course?->name ?? 'Sin curso' }}
                                                        </td>

                                                        <td class="px-5 py-5 text-sm text-gray-700 align-top">
                                                            {{ $result->lesson?->title ?? 'Sin lección' }}
                                                        </td>

                                                        <td class="px-5 py-5 text-sm align-top">
                                                            @if ($result->is_correct)
                                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                                    Correcta
                                                                </span>
                                                            @else
                                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                                    Incorrecta
                                                                </span>
                                                            @endif
                                                        </td>

                                                        <td class="px-5 py-5 text-sm font-black text-gray-900 align-top">
                                                            {{ $result->score ?? 0 }}
                                                        </td>

                                                        <td class="px-5 py-5 text-sm text-gray-700 align-top">
                                                            @if ($result->answered_at)
                                                                <span data-local-datetime="{{ $result->answered_at->toIso8601String() }}">
                                                                    {{ $result->answered_at->format('d/m/Y H:i') }}
                                                                </span>
                                                            @else
                                                                No disponible
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="rounded-3xl border border-dashed border-[#D8BFE8] bg-[#FDFBFF] p-8 text-center">
                                        <h3 class="text-lg font-black text-gray-900">
                                            Sin resultados
                                        </h3>

                                        <p class="text-sm text-gray-600 mt-2">
                                            Este estudiante todavía no tiene resultados en tus cursos.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Avances --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#F59E0B]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-amber-700 uppercase tracking-[0.20em]">
                                            Progreso
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Avances del estudiante
                                        </h3>
                                    </div>
                                </div>

                                @if ($student->advances->count())
                                    <div class="space-y-4">
                                        @foreach ($student->advances as $advance)
                                            <div class="rounded-3xl border border-[#E8D8F2] bg-[#FDFBFF] p-5">
                                                <div class="flex flex-col xl:flex-row xl:items-start xl:justify-between gap-4">
                                                    <div class="w-full">
                                                        <div class="flex flex-wrap gap-2 mb-3">
                                                            @if ($advance->completed)
                                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                                    Completado
                                                                </span>
                                                            @else
                                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-amber-100 text-amber-700">
                                                                    En progreso
                                                                </span>
                                                            @endif

                                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                                                {{ $advance->progress_percentage }}%
                                                            </span>
                                                        </div>

                                                        <h4 class="text-lg font-black text-gray-900">
                                                            {{ $advance->course?->name ?? 'Sin curso' }}
                                                        </h4>

                                                        <p class="mt-1 text-sm text-gray-600">
                                                            Lección: {{ $advance->lesson?->title ?? 'Sin lección' }}
                                                        </p>

                                                        <div class="mt-4 w-full bg-[#E8D8F2] rounded-full h-3 overflow-hidden">
                                                            <div class="bg-[#692C93] h-3 rounded-full"
                                                                 style="width: {{ $advance->progress_percentage }}%;">
                                                            </div>
                                                        </div>

                                                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-3 text-xs text-gray-500">
                                                            <p>
                                                                Inicio:
                                                                @if ($advance->started_at)
                                                                    <span data-local-datetime="{{ $advance->started_at->toIso8601String() }}">
                                                                        {{ $advance->started_at->format('d/m/Y H:i') }}
                                                                    </span>
                                                                @else
                                                                    No disponible
                                                                @endif
                                                            </p>

                                                            <p>
                                                                Finalización:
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

                                                    <div class="shrink-0">
                                                        <a href="{{ route('teacher.advances.show', $advance) }}"
                                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                            Ver avance
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="rounded-3xl border border-dashed border-[#D8BFE8] bg-[#FDFBFF] p-8 text-center">
                                        <h3 class="text-lg font-black text-gray-900">
                                            Sin avances
                                        </h3>

                                        <p class="text-sm text-gray-600 mt-2">
                                            Este estudiante todavía no tiene avances en tus cursos.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>

                    {{-- Lateral --}}
                    <div class="lg:col-span-4 space-y-6">

                        {{-- Resumen --}}
                        <div class="bg-[#4B1F69] rounded-3xl shadow-xl border border-white/10 overflow-hidden relative">
                            <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full bg-white/10"></div>
                            <div class="absolute -left-10 -bottom-10 w-36 h-36 rounded-full bg-white/10"></div>

                            <div class="relative p-6 text-white">
                                <div class="w-14 h-14 rounded-2xl bg-white/15 flex items-center justify-center mb-5">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 17v-6a2 2 0 012-2h8M9 17H5a2 2 0 01-2-2V7a2 2 0 012-2h4m0 12l4 4m0 0l4-4m-4 4V9" />
                                    </svg>
                                </div>

                                <p class="text-sm text-white/80 font-semibold">
                                    Resumen
                                </p>

                                <p class="mt-1 text-5xl font-black">
                                    {{ $student->courses->count() }}
                                </p>

                                <p class="mt-3 text-sm text-white/80 leading-relaxed">
                                    Cursos inscritos asociados a tus cursos.
                                </p>

                                <div class="mt-6 space-y-3">
                                    <div class="flex items-center justify-between border-t border-white/10 pt-3">
                                        <span class="text-sm text-white/75">
                                            Resultados
                                        </span>

                                        <span class="text-sm font-black text-white">
                                            {{ $student->results->count() }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between border-t border-white/10 pt-3">
                                        <span class="text-sm text-white/75">
                                            Avances
                                        </span>

                                        <span class="text-sm font-black text-white">
                                            {{ $student->advances->count() }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between border-t border-white/10 pt-3">
                                        <span class="text-sm text-white/75">
                                            Estado
                                        </span>

                                        <span class="text-sm font-black text-white">
                                            {{ $student->active ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Datos personales --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-5">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                            Perfil
                                        </p>

                                        <h3 class="text-lg font-black text-gray-900">
                                            Datos del estudiante
                                        </h3>
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Nombre
                                        </p>

                                        <p class="mt-1 text-sm font-bold text-gray-900">
                                            {{ $student->user?->name ?? 'Sin nombre' }}
                                            {{ $student->user?->last_name ?? '' }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Correo
                                        </p>

                                        <p class="mt-1 text-sm font-bold text-gray-900 break-all">
                                            {{ $student->user?->email ?? 'Sin correo' }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Teléfono
                                        </p>

                                        <p class="mt-1 text-sm font-bold text-gray-900">
                                            {{ $student->phone ?? 'No registrado' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Accesos rápidos --}}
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
                                    <a href="{{ route('teacher.students.index') }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                        Ver estudiantes
                                    </a>

                                    <a href="{{ route('teacher.results.index') }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-white text-[#692C93] text-xs font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                        Ver resultados
                                    </a>

                                    <a href="{{ route('teacher.advances.index') }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-white text-[#692C93] text-xs font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                        Ver avances
                                    </a>

                                    <a href="{{ route('teacher.dashboard') }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-gray-100 text-gray-700 text-xs font-black hover:bg-gray-200 transition">
                                        Panel profesor
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>