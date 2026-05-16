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
                    $answerText = $answer->answer
                        ?? $answer->content
                        ?? $answer->text
                        ?? '';

                    $questionText = $question->question
                        ?? $question->content
                        ?? $question->text
                        ?? 'Pregunta sin texto';

                    $isCorrectValue = old('is_correct', (int) ($answer->is_correct ?? 0));
                    $activeValue = old('active', (int) ($answer->active ?? 1));
                @endphp

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                        </svg>

                        Editar respuesta
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Respuesta #{{ $answer->id }}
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

                                <div class="lg:col-span-2">
                                    <p class="text-sm font-black uppercase tracking-[0.20em] text-white/80">
                                        DEEI V3
                                    </p>

                                    <h2 class="mt-3 text-3xl sm:text-4xl font-black leading-tight">
                                        Modificar respuesta
                                    </h2>

                                    <p class="mt-3 text-sm text-white/75 leading-relaxed">
                                        Edita el texto, define si es correcta y controla si estará activa para los estudiantes.
                                    </p>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-7">
                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Curso
                                            </p>

                                            <p class="mt-2 text-xl font-black leading-tight">
                                                {{ $course->name ?? 'Curso no disponible' }}
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Lección
                                            </p>

                                            <p class="mt-2 text-xl font-black leading-tight">
                                                {{ $lesson->title ?? 'Lección no disponible' }}
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Respuesta
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                #{{ $answer->id }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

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
                                                Edición de respuesta
                                            </p>

                                            <p class="mt-2 text-xs text-white/70 leading-relaxed">
                                                Los cambios se reflejarán en las preguntas de los estudiantes.
                                            </p>

                                            <div class="mt-5 flex flex-wrap justify-center gap-2">
                                                @if ((bool) ($answer->is_correct ?? false))
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                        Correcta
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                        Incorrecta
                                                    </span>
                                                @endif

                                                @if ((bool) ($answer->active ?? true))
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                                        Activa
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-gray-100 text-gray-700">
                                                        Inactiva
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Formulario --}}
                    <div class="p-7 sm:p-8">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#F1E3FA] text-[#692C93] text-sm font-black mb-5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>

                            Formulario de edición
                        </div>

                        <div class="mb-6 rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                Pregunta relacionada
                            </p>

                            <p class="mt-2 text-base font-black text-gray-900 leading-relaxed whitespace-pre-line">
                                {{ $questionText }}
                            </p>
                        </div>

                        <form method="POST"
                              action="{{ route('teacher.courses.lessons.questions.answers.update', [$course, $lesson, $question, $answer]) }}"
                              class="space-y-6">
                            @csrf
                            @method('PUT')

                            {{-- Respuesta --}}
                            <div>
                                <label for="answer" class="block text-sm font-black text-gray-900 mb-2">
                                    Texto de la respuesta
                                </label>

                                <textarea id="answer"
                                          name="answer"
                                          rows="5"
                                          required
                                          class="block w-full rounded-2xl border-[#E3C8F2] bg-[#FDFBFF] px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                          placeholder="Escribe la respuesta...">{{ old('answer', $answerText) }}</textarea>

                                @error('answer')
                                    <p class="mt-2 text-sm font-semibold text-rose-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                                {{-- Correcta --}}
                                <div>
                                    <label for="is_correct" class="block text-sm font-black text-gray-900 mb-2">
                                        Tipo de respuesta
                                    </label>

                                    <select id="is_correct"
                                            name="is_correct"
                                            required
                                            class="block w-full rounded-2xl border-[#E3C8F2] bg-[#FDFBFF] px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]">
                                        <option value="0" {{ (string) $isCorrectValue === '0' ? 'selected' : '' }}>
                                            Incorrecta
                                        </option>

                                        <option value="1" {{ (string) $isCorrectValue === '1' ? 'selected' : '' }}>
                                            Correcta
                                        </option>
                                    </select>

                                    @error('is_correct')
                                        <p class="mt-2 text-sm font-semibold text-rose-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Prioridad --}}
                                <div>
                                    <label for="priority" class="block text-sm font-black text-gray-900 mb-2">
                                        Prioridad
                                    </label>

                                    <input id="priority"
                                           type="number"
                                           name="priority"
                                           min="1"
                                           value="{{ old('priority', $answer->priority ?? 1) }}"
                                           class="block w-full rounded-2xl border-[#E3C8F2] bg-[#FDFBFF] px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Ejemplo: 1">

                                    @error('priority')
                                        <p class="mt-2 text-sm font-semibold text-rose-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Estado --}}
                                <div>
                                    <label for="active" class="block text-sm font-black text-gray-900 mb-2">
                                        Estado
                                    </label>

                                    <select id="active"
                                            name="active"
                                            required
                                            class="block w-full rounded-2xl border-[#E3C8F2] bg-[#FDFBFF] px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]">
                                        <option value="1" {{ (string) $activeValue === '1' ? 'selected' : '' }}>
                                            Activa
                                        </option>

                                        <option value="0" {{ (string) $activeValue === '0' ? 'selected' : '' }}>
                                            Inactiva
                                        </option>
                                    </select>

                                    @error('active')
                                        <p class="mt-2 text-sm font-semibold text-rose-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                            </div>

                            {{-- Aviso --}}
                            <div class="rounded-3xl bg-blue-50 border border-blue-200 text-blue-900 px-5 py-5">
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
                                            Recomendación
                                        </h3>

                                        <p class="mt-2 text-sm leading-relaxed">
                                            Procura que solo una respuesta sea correcta por pregunta, para que los resultados de los estudiantes se calculen correctamente.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- Botones --}}
                            <div class="pt-6 border-t border-[#E8D8F2] flex flex-col sm:flex-row sm:justify-end gap-3">
                                <a href="{{ route('teacher.courses.lessons.questions.answers.index', [$course, $lesson, $question]) }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Cancelar
                                </a>

                                <a href="{{ route('teacher.courses.lessons.questions.answers.show', [$course, $lesson, $question, $answer]) }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                    Ver detalle
                                </a>

                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                    Guardar cambios

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M5 13l4 4L19 7" />
                                    </svg>
                                </button>
                            </div>
                        </form>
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
                            <a href="{{ route('teacher.courses.lessons.questions.answers.index', [$course, $lesson, $question]) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver a respuestas
                            </a>

                            <a href="{{ route('teacher.courses.lessons.questions.show', [$course, $lesson, $question]) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                Ver pregunta
                            </a>

                            <a href="{{ route('teacher.courses.lessons.show', [$course, $lesson]) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                Ver lección
                            </a>

                            <a href="{{ route('teacher.courses.show', $course) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                Volver al curso
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>