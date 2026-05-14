<x-app-layout>
    <div class="min-h-screen bg-[#F6F0FB]">
        <div class="relative overflow-hidden">

            {{-- Fondo superior --}}
            <div class="absolute inset-x-0 top-0 h-64 bg-[#692C93]"></div>

            {{-- Patrón decorativo --}}
            <div class="absolute inset-x-0 top-0 h-64 opacity-20"
                 style="background-image: radial-gradient(circle at 18px 18px, rgba(255,255,255,0.35) 2px, transparent 0); background-size: 34px 34px;">
            </div>

            <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8.228 9c.549-1.165 1.945-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.667 2.83-.73.194-1.333.836-1.333 1.587V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                        </svg>

                        Nueva pregunta
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Crear pregunta
                    </h1>
                </div>

                {{-- Tarjeta principal --}}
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
                                        Agrega una pregunta para esta lección del curso
                                        <span class="font-black text-[#692C93]">{{ $course->name }}</span>.
                                    </p>

                                    <div class="mt-5">
                                        <a href="{{ route('teacher.courses.lessons.questions.index', [$course, $lesson]) }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Volver a preguntas

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                                            </svg>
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
                                Lección
                            </p>

                            <p class="mt-1 text-3xl font-black leading-tight">
                                Pregunta
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                Registra el texto, puntaje y estado de la pregunta.
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Errores --}}
                @if ($errors->any())
                    <div class="mb-6 rounded-3xl bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 shadow-sm">
                        <h3 class="text-sm font-black mb-2">
                            Revisa los siguientes errores:
                        </h3>

                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Formulario --}}
                <div class="bg-white rounded-3xl shadow-sm border border-[#E8D8F2] overflow-hidden">
                    <div class="h-2 bg-[#692C93]"></div>

                    <form method="POST"
                          action="{{ route('teacher.courses.lessons.questions.store', [$course, $lesson]) }}"
                          class="p-6 sm:p-8 space-y-6">
                        @csrf

                        <div>
                            <label for="question" class="block text-sm font-black text-gray-700">
                                Texto de la pregunta <span class="text-rose-600">*</span>
                            </label>

                            <textarea id="question"
                                      name="question"
                                      rows="5"
                                      required
                                      class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                      placeholder="Escribe aquí la pregunta...">{{ old('question') }}</textarea>

                            @error('question')
                                <p class="mt-2 text-sm text-rose-600 font-semibold">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="score" class="block text-sm font-black text-gray-700">
                                Puntaje
                            </label>

                            <input id="score"
                                   name="score"
                                   type="number"
                                   min="0"
                                   value="{{ old('score', 0) }}"
                                   class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]">

                            @error('score')
                                <p class="mt-2 text-sm text-rose-600 font-semibold">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                            <label class="inline-flex items-center gap-3 cursor-pointer">
                                <input type="checkbox"
                                       name="active"
                                       value="1"
                                       checked
                                       class="rounded border-[#D8BFE8] text-[#692C93] shadow-sm focus:ring-[#692C93]">

                                <span class="text-sm font-black text-gray-800">
                                    Pregunta activa
                                </span>
                            </label>

                            <p class="mt-2 text-sm text-gray-500">
                                Si está activa, el estudiante podrá verla cuando responda la lección.
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-end gap-3 pt-5 border-t border-[#E8D8F2]">
                            <a href="{{ route('teacher.courses.lessons.questions.index', [$course, $lesson]) }}"
                               class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-gray-100 text-gray-700 text-sm font-black hover:bg-gray-200 transition">
                                Cancelar
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Guardar pregunta
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>