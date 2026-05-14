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

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m10-4.13a4 4 0 11-8 0 4 4 0 018 0zm-8 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>

                        Estudiantes
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Estudiantes inscritos
                    </h1>
                </div>

                {{-- Resumen superior --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                    {{-- Tarjeta principal --}}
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
                                        Lista de estudiantes
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Consulta los estudiantes inscritos en tus cursos asignados.
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        <a href="{{ route('teacher.dashboard') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Volver al panel

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('teacher.courses.index') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Ver mis cursos
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Contador --}}
                    <div class="bg-[#4B1F69] rounded-3xl shadow-xl border border-white/10 overflow-hidden relative">
                        <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full bg-white/10"></div>
                        <div class="absolute -left-10 -bottom-10 w-36 h-36 rounded-full bg-white/10"></div>

                        <div class="relative p-7 sm:p-8 text-white">
                            <div class="w-14 h-14 rounded-2xl bg-white/15 flex items-center justify-center mb-5">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m10-4.13a4 4 0 11-8 0 4 4 0 018 0zm-8 0a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Total de estudiantes
                            </p>

                            <p class="mt-1 text-5xl font-black">
                                {{ $students->total() }}
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                Alumnos inscritos en cursos asignados.
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Contenido --}}
                @if ($students->count())

                    {{-- Cards para móvil/tablet --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:hidden gap-6 mb-8">
                        @foreach ($students as $student)
                            <div class="group bg-white rounded-3xl border border-[#E8D8F2] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden">
                                <div class="h-2 {{ $student->active ? 'bg-[#692C93]' : 'bg-gray-300' }}"></div>

                                <div class="p-6">
                                    <div class="flex items-start gap-4">
                                        <div class="w-14 h-14 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center shrink-0 group-hover:scale-110 transition">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <h3 class="text-lg font-black text-gray-900 leading-tight">
                                                {{ $student->user?->name ?? 'Sin nombre' }}
                                                {{ $student->user?->last_name ?? '' }}
                                            </h3>

                                            <p class="mt-1 text-sm text-gray-500 break-all">
                                                {{ $student->user?->email ?? 'Sin correo' }}
                                            </p>

                                            <p class="mt-2 text-xs font-bold text-gray-400">
                                                ID estudiante: {{ $student->id }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-5 flex flex-wrap gap-2">
                                        @if ($student->active)
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                Activo
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                Inactivo
                                            </span>
                                        @endif

                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                            {{ $student->courses->count() }} cursos
                                        </span>
                                    </div>

                                    <div class="mt-5 rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide mb-3">
                                            Cursos inscritos
                                        </p>

                                        @if ($student->courses->count())
                                            <div class="space-y-3">
                                                @foreach ($student->courses as $course)
                                                    <div class="rounded-2xl bg-white border border-[#E8D8F2] p-3">
                                                        <p class="text-sm font-black text-gray-900">
                                                            {{ $course->name }}
                                                        </p>

                                                        <p class="mt-1 text-xs text-gray-500">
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
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-sm text-gray-500">
                                                Sin cursos
                                            </p>
                                        @endif
                                    </div>

                                    <div class="mt-6">
                                        <a href="{{ route('teacher.students.show', $student) }}"
                                           class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver estudiante

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                            </svg>
                                        </a>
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
                                              d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m10-4.13a4 4 0 11-8 0 4 4 0 018 0zm-8 0a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                        Registro
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Lista de estudiantes inscritos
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
                                                Correo
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Cursos inscritos
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Estado
                                            </th>
                                            <th class="px-5 py-4 text-right text-xs font-black text-[#692C93] uppercase tracking-wider rounded-r-2xl">
                                                Acciones
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-[#E8D8F2]">
                                        @foreach ($students as $student)
                                            <tr class="hover:bg-[#FDFBFF] transition">
                                                <td class="px-5 py-5 align-top">
                                                    <div class="flex items-center gap-3">
                                                        <div class="w-11 h-11 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center shrink-0">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                                                 viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                      d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            </svg>
                                                        </div>

                                                        <div>
                                                            <p class="text-sm font-black text-gray-900">
                                                                {{ $student->user?->name ?? 'Sin nombre' }}
                                                                {{ $student->user?->last_name ?? '' }}
                                                            </p>

                                                            <p class="text-xs text-gray-500">
                                                                ID estudiante: {{ $student->id }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm font-semibold text-gray-700 break-all">
                                                        {{ $student->user?->email ?? 'Sin correo' }}
                                                    </p>
                                                </td>

                                                <td class="px-5 py-5 align-top">
                                                    @if ($student->courses->count())
                                                        <div class="space-y-2">
                                                            @foreach ($student->courses as $course)
                                                                <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] px-4 py-3">
                                                                    <p class="text-sm font-black text-gray-900">
                                                                        {{ $course->name }}
                                                                    </p>

                                                                    <p class="mt-1 text-xs text-gray-500">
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
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-gray-100 text-gray-600">
                                                            Sin cursos
                                                        </span>
                                                    @endif
                                                </td>

                                                <td class="px-5 py-5 align-top">
                                                    @if ($student->active)
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                            Activo
                                                        </span>
                                                    @else
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                            Inactivo
                                                        </span>
                                                    @endif
                                                </td>

                                                <td class="px-5 py-5 align-top text-right">
                                                    <a href="{{ route('teacher.students.show', $student) }}"
                                                       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                        Ver

                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                             viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                  d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                                        </svg>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        {{ $students->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-3xl border border-dashed border-[#D8BFE8] shadow-sm p-10 text-center">
                        <div class="mx-auto w-20 h-20 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-5">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m10-4.13a4 4 0 11-8 0 4 4 0 018 0zm-8 0a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-black text-gray-900">
                            No hay estudiantes inscritos
                        </h3>

                        <p class="text-gray-600 mt-2 max-w-xl mx-auto">
                            Cuando los estudiantes se inscriban a tus cursos, aparecerán en esta sección.
                        </p>

                        <div class="mt-6">
                            <a href="{{ route('teacher.dashboard') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver al panel
                            </a>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>