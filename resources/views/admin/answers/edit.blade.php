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

                {{-- Errores --}}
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

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                        </svg>

                        Respuestas
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Crear respuesta
                    </h1>
                </div>

                <form action="{{ route('admin.questions.answers.store', $question) }}"
                      method="POST">
                    @csrf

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
                                            Nueva respuesta
                                        </h2>

                                        <p class="mt-3 text-sm text-white/75 leading-relaxed">
                                            Pregunta: {{ Str::limit($question->question, 130) }}
                                        </p>

                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-7">
                                            <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                                <p class="text-sm font-bold text-white/80">
                                                    Estado inicial
                                                </p>

                                                <p class="mt-2 text-2xl font-black">
                                                    {{ old('active', true) ? 'Activa' : 'Inactiva' }}
                                                </p>
                                            </div>

                                            <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                                <p class="text-sm font-bold text-white/80">
                                                    Correcta
                                                </p>

                                                <p class="mt-2 text-2xl font-black">
                                                    {{ old('is_correct') ? 'Sí' : 'No' }}
                                                </p>
                                            </div>

                                            <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                                <p class="text-sm font-bold text-white/80">
                                                    Prioridad
                                                </p>

                                                <p class="mt-2 text-2xl font-black">
                                                    {{ old('priority', 1) }}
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
                                                              d="M5 13l4 4L19 7M9 5h10a2 2 0 012 2v12a2 2 0 01-2 2H9a2 2 0 01-2-2v-2M5 7h.01M5 11h.01" />
                                                    </svg>
                                                </div>

                                                <p class="text-sm font-black text-white">
                                                    Respuesta académica
                                                </p>

                                                <p class="mt-2 text-xs text-white/70 leading-relaxed">
                                                    Agrega una opción de respuesta para evaluar la pregunta seleccionada.
                                                </p>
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
                                Datos de la respuesta
                            </h3>

                            <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                Escribe la respuesta que estará disponible para esta pregunta.
                            </p>

                            <div class="grid grid-cols-1 gap-5 mt-8">
                                {{-- Respuesta --}}
                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <label for="answer" class="block text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Respuesta
                                    </label>

                                    <textarea id="answer"
                                              name="answer"
                                              rows="5"
                                              required
                                              class="mt-2 block w-full rounded-2xl border-[#E3C8F2] bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                              placeholder="Escribe aquí la respuesta.">{{ old('answer') }}</textarea>

                                    @error('answer')
                                        <p class="mt-2 text-sm font-semibold text-rose-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                    <p class="mt-3 text-xs font-semibold text-gray-500">
                                        Esta opción aparecerá como respuesta posible para la pregunta.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Pregunta relacionada --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                        <div class="h-2 bg-blue-500"></div>

                        <div class="p-6 sm:p-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.672 2.83-.767.203-1.328.89-1.328 1.684V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-blue-700 uppercase tracking-[0.35em]">
                                        Pregunta
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Pregunta relacionada
                                    </h3>
                                </div>
                            </div>

                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Pregunta
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900 leading-relaxed">
                                    {{ $question->question }}
                                </p>

                                @if (!empty($question->description))
                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        {{ $question->description }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Configuración --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                        <div class="h-2 bg-[#692C93]"></div>

                        <div class="p-6 sm:p-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.35em]">
                                        Configuración
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Prioridad y validación
                                    </h3>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                {{-- Prioridad --}}
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <label for="priority" class="block text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Prioridad
                                    </label>

                                    <input type="number"
                                           id="priority"
                                           name="priority"
                                           value="{{ old('priority', 1) }}"
                                           min="1"
                                           required
                                           class="mt-2 block w-full rounded-2xl border-[#E3C8F2] bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]">

                                    @error('priority')
                                        <p class="mt-2 text-sm font-semibold text-rose-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                    <p class="mt-3 text-xs font-semibold text-gray-500">
                                        La prioridad ayuda a ordenar las respuestas.
                                    </p>
                                </div>

                                {{-- Correcta --}}
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="block text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Respuesta correcta
                                    </p>

                                    <div class="mt-4 flex items-start gap-4">
                                        <input type="hidden" name="is_correct" value="0">

                                        <input type="checkbox"
                                               id="is_correct"
                                               name="is_correct"
                                               value="1"
                                               {{ old('is_correct') ? 'checked' : '' }}
                                               class="mt-1 rounded border-[#E3C8F2] text-[#692C93] shadow-sm focus:ring-[#692C93]">

                                        <div>
                                            <label for="is_correct" class="block text-sm font-black text-gray-900">
                                                Esta respuesta es correcta
                                            </label>

                                            <p class="mt-1 text-sm text-gray-600 leading-relaxed">
                                                Marca esta opción si debe contar como respuesta correcta.
                                            </p>

                                            @error('is_correct')
                                                <p class="mt-2 text-sm font-semibold text-rose-600">
                                                    {{ $message }}
                                                </p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- Estado --}}
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="block text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Estado de la respuesta
                                    </p>

                                    <div class="mt-4 flex items-start gap-4">
                                        <input type="hidden" name="active" value="0">

                                        <input type="checkbox"
                                               id="active"
                                               name="active"
                                               value="1"
                                               {{ old('active', true) ? 'checked' : '' }}
                                               class="mt-1 rounded border-[#E3C8F2] text-[#692C93] shadow-sm focus:ring-[#692C93]">

                                        <div>
                                            <label for="active" class="block text-sm font-black text-gray-900">
                                                Respuesta activa
                                            </label>

                                            <p class="mt-1 text-sm text-gray-600 leading-relaxed">
                                                Si está activa, podrá utilizarse dentro de la pregunta.
                                            </p>

                                            @error('active')
                                                <p class="mt-2 text-sm font-semibold text-rose-600">
                                                    {{ $message }}
                                                </p>
                                            @enderror
                                        </div>
                                    </div>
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
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                    Guardar respuesta
                                </button>

                                <a href="{{ route('admin.questions.answers.index', $question) }}"
                                   class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Cancelar
                                </a>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>