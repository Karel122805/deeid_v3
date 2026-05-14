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
                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                        </svg>

                        Detalle de lección
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        {{ $lesson->title }}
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
                                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>

                                    <p class="mt-6 text-xs font-black uppercase tracking-[0.20em] text-white/75">
                                        DEEI V3
                                    </p>

                                    <h2 class="mt-2 text-2xl sm:text-3xl font-black leading-tight">
                                        Ficha de lección
                                    </h2>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div class="rounded-3xl bg-white/15 border border-white/20 p-4">
                                        <p class="text-xs text-white/70 font-bold">
                                            Preguntas
                                        </p>

                                        <p class="mt-1 text-3xl font-black">
                                            {{ $lesson->questions->count() }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-white/15 border border-white/20 p-4">
                                        <p class="text-xs text-white/70 font-bold">
                                            Prioridad
                                        </p>

                                        <p class="mt-1 text-3xl font-black">
                                            {{ $lesson->priority ?? 'N/A' }}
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

                                        Información general
                                    </div>

                                    <h3 class="text-2xl sm:text-3xl font-black text-gray-900 leading-tight">
                                        {{ $lesson->title }}
                                    </h3>

                                    <p class="mt-4 text-sm text-gray-600 leading-relaxed">
                                        {{ $lesson->description ?? 'Esta lección no tiene descripción registrada.' }}
                                    </p>

                                    <div class="mt-5 flex flex-wrap gap-2">
                                        @if ($lesson->active)
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                Activa
                                            </span>
                                        @else
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                Inactiva
                                            </span>
                                        @endif

                                        <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                            Prioridad {{ $lesson->priority ?? 'N/A' }}
                                        </span>

                                        <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                            {{ $lesson->questions->count() }} preguntas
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
                                        Estado
                                    </p>

                                    <p class="mt-2 text-sm font-bold {{ $lesson->active ? 'text-emerald-700' : 'text-rose-700' }}">
                                        {{ $lesson->active ? 'Activa' : 'Inactiva' }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-7 flex flex-wrap items-center gap-3">
                                <a href="{{ route('teacher.courses.lessons.questions.index', [$course, $lesson]) }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                    Preguntas
                                </a>

                                <a href="{{ route('teacher.courses.lessons.questions.create', [$course, $lesson]) }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Crear pregunta
                                </a>

                                <a href="{{ route('teacher.courses.lessons.index', $course) }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Ver lecciones
                                </a>

                                <a href="{{ route('teacher.courses.show', $course) }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-800 text-white text-sm font-black hover:bg-gray-900 transition">
                                    Volver al curso
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Contenido --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    {{-- Principal --}}
                    <div class="lg:col-span-8 space-y-6">

                        {{-- Video --}}
                        @if ($lesson->video_url)
                            <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                                <div class="h-2 bg-rose-500"></div>

                                <div class="p-6">
                                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center">
                                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M14.752 11.168l-4.586-2.65A1 1 0 009 9.384v5.232a1 1 0 001.166.986l4.586-2.65a1 1 0 000-1.784z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>

                                            <div>
                                                <p class="text-xs font-black text-rose-700 uppercase tracking-[0.20em]">
                                                    Recurso
                                                </p>

                                                <h3 class="text-xl font-black text-gray-900">
                                                    Video de la lección
                                                </h3>
                                            </div>
                                        </div>

                                        <a href="{{ $lesson->video_url }}"
                                           target="_blank"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-rose-600 text-white text-sm font-black shadow-lg shadow-rose-100 hover:bg-rose-700 transition">
                                            Abrir video
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Preguntas --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M8.228 9c.549-1.165 1.945-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.667 2.83-.73.194-1.333.836-1.333 1.587V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                            </svg>
                                        </div>

                                        <div>
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                                Evaluación
                                            </p>

                                            <h3 class="text-xl font-black text-gray-900">
                                                Preguntas de la lección
                                            </h3>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('teacher.courses.lessons.questions.create', [$course, $lesson]) }}"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Crear pregunta
                                        </a>

                                        <a href="{{ route('teacher.courses.lessons.questions.index', [$course, $lesson]) }}"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-white text-[#692C93] text-xs font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Ver todas
                                        </a>
                                    </div>
                                </div>

                                @if ($lesson->questions->count())
                                    <div class="space-y-5">
                                        @foreach ($lesson->questions as $question)
                                            <div class="rounded-[1.7rem] border border-[#E8D8F2] bg-[#FDFBFF] overflow-hidden">
                                                <div class="p-5">
                                                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                                                        <div class="min-w-0">
                                                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                                                @if ($question->active)
                                                                    <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                                        Activa
                                                                    </span>
                                                                @else
                                                                    <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                                        Inactiva
                                                                    </span>
                                                                @endif

                                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                                                    {{ $question->score ?? $question->priority ?? 0 }} pts
                                                                </span>
                                                            </div>

                                                            <h4 class="text-lg font-black text-gray-900">
                                                                {{ $question->question ?? 'Pregunta sin texto' }}
                                                            </h4>
                                                        </div>

                                                        <div class="flex flex-wrap gap-2 shrink-0">
                                                            <a href="{{ route('teacher.courses.lessons.questions.show', [$course, $lesson, $question]) }}"
                                                               class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                                Ver pregunta
                                                            </a>

                                                            <a href="{{ route('teacher.courses.lessons.questions.answers.index', [$course, $lesson, $question]) }}"
                                                               class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-white text-[#692C93] text-xs font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                                                Respuestas
                                                            </a>
                                                        </div>
                                                    </div>

                                                    <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-3">
                                                        <div class="bg-white border border-[#E8D8F2] rounded-2xl p-4">
                                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                                Respuestas
                                                            </p>

                                                            <p class="mt-1 text-2xl font-black text-gray-900">
                                                                {{ $question->answers->count() }}
                                                            </p>
                                                        </div>

                                                        <div class="bg-white border border-[#E8D8F2] rounded-2xl p-4">
                                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                                Respuestas activas
                                                            </p>

                                                            <p class="mt-1 text-2xl font-black text-gray-900">
                                                                {{ $question->answers->where('active', true)->count() }}
                                                            </p>
                                                        </div>
                                                    </div>

                                                    @if ($question->answers->count())
                                                        <div class="mt-5">
                                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em] mb-3">
                                                                Respuestas registradas
                                                            </p>

                                                            <div class="space-y-2">
                                                                @foreach ($question->answers as $answer)
                                                                    <div class="bg-white border border-[#E8D8F2] rounded-2xl p-4">
                                                                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                                                            <div class="min-w-0">
                                                                                <p class="text-sm font-black text-gray-900">
                                                                                    {{ $answer->answer ?? 'Respuesta sin texto' }}
                                                                                </p>
                                                                            </div>

                                                                            <div class="flex flex-wrap sm:justify-end gap-2 shrink-0">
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
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="mt-5 rounded-2xl border border-dashed border-[#D8BFE8] bg-white p-4 text-center">
                                                            <p class="text-sm font-bold text-gray-500">
                                                                Esta pregunta todavía no tiene respuestas registradas.
                                                            </p>
                                                        </div>
                                                    @endif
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
                                                      d="M8.228 9c.549-1.165 1.945-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.667 2.83-.73.194-1.333.836-1.333 1.587V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                            </svg>
                                        </div>

                                        <h3 class="text-lg font-black text-gray-900">
                                            No hay preguntas registradas
                                        </h3>

                                        <p class="text-sm text-gray-600 mt-2">
                                            Crea la primera pregunta para esta lección.
                                        </p>

                                        <div class="mt-5">
                                            <a href="{{ route('teacher.courses.lessons.questions.create', [$course, $lesson]) }}"
                                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                Crear pregunta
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
                                    {{ $lesson->questions->count() }}
                                </p>

                                <p class="mt-3 text-sm text-white/80 leading-relaxed">
                                    Preguntas vinculadas a esta lección.
                                </p>

                                <div class="mt-6 space-y-3">
                                    <div class="flex items-center justify-between border-t border-white/10 pt-3">
                                        <span class="text-sm text-white/75">
                                            Estado
                                        </span>

                                        <span class="text-sm font-black text-white">
                                            {{ $lesson->active ? 'Activa' : 'Inactiva' }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between border-t border-white/10 pt-3">
                                        <span class="text-sm text-white/75">
                                            Prioridad
                                        </span>

                                        <span class="text-sm font-black text-white">
                                            {{ $lesson->priority ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Profesor --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                            Responsable
                                        </p>

                                        <h3 class="text-lg font-black text-gray-900">
                                            Profesor
                                        </h3>
                                    </div>
                                </div>

                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <p class="text-sm font-black text-gray-900">
                                        {{ $course->teacher?->user?->name ?? 'Sin profesor' }}
                                        {{ $course->teacher?->user?->last_name ?? '' }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500 break-all">
                                        {{ $course->teacher?->user?->email ?? 'Sin correo registrado' }}
                                    </p>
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
                                            @if ($lesson->created_at)
                                                <span data-local-datetime="{{ $lesson->created_at->toIso8601String() }}">
                                                    {{ $lesson->created_at->format('d/m/Y H:i') }}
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
                                            @if ($lesson->updated_at)
                                                <span data-local-datetime="{{ $lesson->updated_at->toIso8601String() }}">
                                                    {{ $lesson->updated_at->format('d/m/Y H:i') }}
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

                                    <a href="{{ route('teacher.courses.lessons.questions.create', [$course, $lesson]) }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-white text-[#692C93] text-xs font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                        Crear pregunta
                                    </a>

                                    <a href="{{ route('teacher.courses.lessons.index', $course) }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-white text-[#692C93] text-xs font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                        Ver lecciones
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