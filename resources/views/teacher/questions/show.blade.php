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

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8.228 9c.549-1.165 1.945-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.667 2.83-.73.194-1.333.836-1.333 1.587V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                        </svg>

                        Detalle de pregunta
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Pregunta de la lección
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
                                    <div class="w-16 h-16 rounded-3xl bg-white/15 border border-white/20 flex items-center justify-center">
                                        <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M8.228 9c.549-1.165 1.945-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.667 2.83-.73.194-1.333.836-1.333 1.587V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                        </svg>
                                    </div>

                                    <p class="mt-6 text-xs font-black uppercase tracking-[0.20em] text-white/75">
                                        DEEI V3
                                    </p>

                                    <h2 class="mt-2 text-2xl sm:text-3xl font-black leading-tight">
                                        Información completa
                                    </h2>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div class="rounded-3xl bg-white/15 border border-white/20 p-4">
                                        <p class="text-xs text-white/70 font-bold">
                                            Respuestas
                                        </p>

                                        <p class="mt-1 text-3xl font-black">
                                            {{ $question->answers->count() }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-white/15 border border-white/20 p-4">
                                        <p class="text-xs text-white/70 font-bold">
                                            Puntaje
                                        </p>

                                        <p class="mt-1 text-3xl font-black">
                                            {{ $question->score ?? $question->priority ?? 0 }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Datos --}}
                        <div class="lg:col-span-3 p-7 sm:p-8">
                            <div class="flex flex-col xl:flex-row xl:items-start xl:justify-between gap-6">
                                <div class="flex-1">
                                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#F1E3FA] text-[#692C93] text-sm font-black mb-4">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                        </svg>

                                        Pregunta registrada
                                    </div>

                                    <h3 class="text-2xl sm:text-3xl font-black text-gray-900 leading-tight">
                                        {{ $question->question ?? 'Pregunta sin texto registrado.' }}
                                    </h3>

                                    <div class="mt-5 flex flex-wrap gap-2">
                                        @if ($question->active)
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                Activa
                                            </span>
                                        @else
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                Inactiva
                                            </span>
                                        @endif

                                        <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                            {{ $question->score ?? $question->priority ?? 0 }} pts
                                        </span>

                                        <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                            {{ $question->answers->count() }} respuestas
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-7 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Curso
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        {{ $course->name }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Lección
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        {{ $lesson->title }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-7 flex flex-wrap items-center gap-3">
                                <a href="{{ route('teacher.courses.lessons.questions.edit', [$course, $lesson, $question]) }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                    Editar pregunta
                                </a>

                                <a href="{{ route('teacher.courses.lessons.questions.answers.index', [$course, $lesson, $question]) }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Administrar respuestas
                                </a>

                                <a href="{{ route('teacher.courses.lessons.questions.index', [$course, $lesson]) }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-800 text-white text-sm font-black hover:bg-gray-900 transition">
                                    Ver preguntas
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Contenido --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    {{-- Respuestas --}}
                    <div class="lg:col-span-8 space-y-6">
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                            </svg>
                                        </div>

                                        <div>
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                                Opciones
                                            </p>

                                            <h3 class="text-xl font-black text-gray-900">
                                                Respuestas registradas
                                            </h3>
                                        </div>
                                    </div>

                                    <a href="{{ route('teacher.courses.lessons.questions.answers.create', [$course, $lesson, $question]) }}"
                                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                        Crear respuesta
                                    </a>
                                </div>

                                @if ($question->answers->count())
                                    <div class="space-y-4">
                                        @foreach ($question->answers as $answer)
                                            <div class="rounded-3xl border border-[#E8D8F2] bg-[#FDFBFF] p-5">
                                                <div class="flex flex-col xl:flex-row xl:items-start xl:justify-between gap-4">
                                                    <div class="min-w-0">
                                                        <div class="flex flex-wrap gap-2 mb-3">
                                                            @if ($answer->is_correct)
                                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                                    Correcta
                                                                </span>
                                                            @else
                                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                                                    Incorrecta
                                                                </span>
                                                            @endif

                                                            @if ($answer->active)
                                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                                    Activa
                                                                </span>
                                                            @else
                                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                                    Inactiva
                                                                </span>
                                                            @endif
                                                        </div>

                                                        <h4 class="text-base font-black text-gray-900 leading-relaxed">
                                                            {{ $answer->answer ?? 'Respuesta sin texto' }}
                                                        </h4>

                                                        <div class="mt-3 text-xs text-gray-500">
                                                            Registrada:
                                                            @if ($answer->created_at)
                                                                <span data-local-datetime="{{ $answer->created_at->toIso8601String() }}">
                                                                    {{ $answer->created_at->format('d/m/Y H:i') }}
                                                                </span>
                                                            @else
                                                                No disponible
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <div class="flex flex-wrap gap-2 shrink-0">
                                                        <a href="{{ route('teacher.courses.lessons.questions.answers.show', [$course, $lesson, $question, $answer]) }}"
                                                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                            Ver
                                                        </a>

                                                        <a href="{{ route('teacher.courses.lessons.questions.answers.edit', [$course, $lesson, $question, $answer]) }}"
                                                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-amber-500 text-white text-xs font-black hover:bg-amber-600 transition">
                                                            Editar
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
                                                      d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                            </svg>
                                        </div>

                                        <h3 class="text-lg font-black text-gray-900">
                                            No hay respuestas registradas
                                        </h3>

                                        <p class="text-sm text-gray-600 mt-2">
                                            Crea las opciones de respuesta para esta pregunta.
                                        </p>

                                        <div class="mt-5">
                                            <a href="{{ route('teacher.courses.lessons.questions.answers.create', [$course, $lesson, $question]) }}"
                                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                Crear respuesta
                                            </a>
                                        </div>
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
                                    {{ $question->answers->count() }}
                                </p>

                                <p class="mt-3 text-sm text-white/80 leading-relaxed">
                                    Respuestas vinculadas a esta pregunta.
                                </p>

                                <div class="mt-6 space-y-3">
                                    <div class="flex items-center justify-between border-t border-white/10 pt-3">
                                        <span class="text-sm text-white/75">
                                            Estado
                                        </span>

                                        <span class="text-sm font-black text-white">
                                            {{ $question->active ? 'Activa' : 'Inactiva' }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between border-t border-white/10 pt-3">
                                        <span class="text-sm text-white/75">
                                            Puntaje
                                        </span>

                                        <span class="text-sm font-black text-white">
                                            {{ $question->score ?? $question->priority ?? 0 }}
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
                                            Creada
                                        </p>

                                        <p class="mt-1 text-sm font-bold text-gray-900">
                                            @if ($question->created_at)
                                                <span data-local-datetime="{{ $question->created_at->toIso8601String() }}">
                                                    {{ $question->created_at->format('d/m/Y H:i') }}
                                                </span>
                                            @else
                                                No disponible
                                            @endif
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Última actualización
                                        </p>

                                        <p class="mt-1 text-sm font-bold text-gray-900">
                                            @if ($question->updated_at)
                                                <span data-local-datetime="{{ $question->updated_at->toIso8601String() }}">
                                                    {{ $question->updated_at->format('d/m/Y H:i') }}
                                                </span>
                                            @else
                                                No disponible
                                            @endif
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
                                    <a href="{{ route('teacher.courses.lessons.questions.index', [$course, $lesson]) }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                        Ver preguntas
                                    </a>

                                    <a href="{{ route('teacher.courses.lessons.show', [$course, $lesson]) }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-white text-[#692C93] text-xs font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                        Ver lección
                                    </a>

                                    <a href="{{ route('teacher.courses.show', $course) }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-white text-[#692C93] text-xs font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                        Ver curso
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