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
                                  d="M8.228 9c.549-1.165 1.945-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.667 2.83-.73.194-1.333.836-1.333 1.587V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                        </svg>

                        Preguntas
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Preguntas de la lección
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
                                        {{ $lesson->title }}
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Curso:
                                        <span class="font-black text-[#692C93]">
                                            {{ $course->name }}
                                        </span>
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        <a href="{{ route('teacher.courses.lessons.questions.create', [$course, $lesson]) }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Crear pregunta

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M12 4v16m8-8H4" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('teacher.courses.lessons.show', [$course, $lesson]) }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Volver a lección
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
                                          d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Total
                            </p>

                            <p class="mt-1 text-5xl font-black">
                                {{ $questions->total() }}
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                Preguntas registradas en esta lección.
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Lista de preguntas --}}
                @if ($questions->count())
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        @foreach ($questions as $question)
                            <div class="group bg-white rounded-3xl border border-[#E8D8F2] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden">
                                <div class="h-2 {{ $question->active ? 'bg-[#692C93]' : 'bg-gray-300' }}"></div>

                                <div class="p-6">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="w-14 h-14 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center shrink-0 group-hover:scale-110 transition">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M8.228 9c.549-1.165 1.945-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.667 2.83-.73.194-1.333.836-1.333 1.587V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                            </svg>
                                        </div>

                                        <div class="flex flex-wrap justify-end gap-2">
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
                                                {{ $question->score ?? 0 }} pts
                                            </span>
                                        </div>
                                    </div>

                                    <h3 class="mt-5 text-lg font-black text-gray-900 leading-snug">
                                        {{ $question->question ?? $question->title ?? 'Pregunta sin texto' }}
                                    </h3>

                                    @if (!empty($question->description))
                                        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                                            {{ $question->description }}
                                        </p>
                                    @endif

                                    <div class="mt-5 grid grid-cols-2 gap-3">
                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Respuestas
                                            </p>

                                            <p class="mt-1 text-2xl font-black text-gray-900">
                                                {{ $question->answers->count() }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Puntaje
                                            </p>

                                            <p class="mt-1 text-2xl font-black text-gray-900">
                                                {{ $question->score ?? 0 }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <a href="{{ route('teacher.courses.lessons.questions.show', [$course, $lesson, $question]) }}"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver pregunta
                                        </a>

                                        <a href="{{ route('teacher.courses.lessons.questions.answers.index', [$course, $lesson, $question]) }}"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Respuestas
                                        </a>

                                        <a href="{{ route('teacher.courses.lessons.questions.edit', [$course, $lesson, $question]) }}"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-amber-500 text-white text-sm font-black hover:bg-amber-600 transition">
                                            Editar
                                        </a>

                                        <form action="{{ route('teacher.courses.lessons.questions.destroy', [$course, $lesson, $question]) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar esta pregunta?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-rose-600 text-white text-sm font-black hover:bg-rose-700 transition">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $questions->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-3xl border border-dashed border-[#D8BFE8] shadow-sm p-10 text-center">
                        <div class="mx-auto w-20 h-20 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-5">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M8.228 9c.549-1.165 1.945-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.667 2.83-.73.194-1.333.836-1.333 1.587V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-black text-gray-900">
                            No hay preguntas registradas
                        </h3>

                        <p class="text-gray-600 mt-2 max-w-xl mx-auto">
                            Crea la primera pregunta para esta lección.
                        </p>

                        <div class="mt-6 flex flex-col sm:flex-row justify-center gap-3">
                            <a href="{{ route('teacher.courses.lessons.questions.create', [$course, $lesson]) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Crear pregunta
                            </a>

                            <a href="{{ route('teacher.courses.lessons.show', [$course, $lesson]) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                Volver a lección
                            </a>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>