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

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M7 8h10M7 12h6m-6 4h8M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H9l-4 4v-4H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                        </svg>

                        Crear foro
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Nuevo foro del curso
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
                                        {{ $course->name }}
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Crea un espacio de conversación para resolver dudas, abrir un tema o acompañar una lección.
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        <a href="{{ route('teacher.forums.index') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver mis foros

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('teacher.courses.show', $course) }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Volver al curso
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
                                          d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.77 9.77 0 01-4-.82L3 20l1.16-3.48A7.43 7.43 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Tipo de publicación
                            </p>

                            <p class="mt-1 text-4xl font-black leading-tight">
                                Foro
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                Puede ser general del curso o relacionado con una lección.
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Formulario --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                    <div class="h-2 bg-[#692C93]"></div>

                    <form action="{{ route('teacher.courses.forums.store', $course) }}"
                          method="POST"
                          class="p-6 sm:p-8 space-y-6">
                        @csrf

                        {{-- Curso --}}
                        <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center shrink-0">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                        Curso seleccionado
                                    </p>

                                    <h3 class="mt-1 text-xl font-black text-gray-900">
                                        {{ $course->name }}
                                    </h3>

                                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                                        El foro quedará dentro de este curso.
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Lección --}}
                        <div>
                            <label for="lesson_id" class="block text-sm font-black text-gray-700">
                                Lección relacionada
                            </label>

                            <select name="lesson_id"
                                    id="lesson_id"
                                    class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]">
                                <option value="">
                                    Foro general del curso
                                </option>

                                @foreach ($lessons as $lesson)
                                    <option value="{{ $lesson->id }}" @selected(old('lesson_id') == $lesson->id)>
                                        {{ $lesson->title }}
                                    </option>
                                @endforeach
                            </select>

                            <p class="text-xs text-gray-500 mt-2">
                                Este campo es opcional. Si no eliges una lección, el foro quedará como general del curso.
                            </p>

                            @error('lesson_id')
                                <p class="text-sm text-rose-600 mt-2 font-semibold">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Título --}}
                        <div>
                            <label for="title" class="block text-sm font-black text-gray-700">
                                Título del foro <span class="text-rose-600">*</span>
                            </label>

                            <input type="text"
                                   name="title"
                                   id="title"
                                   value="{{ old('title') }}"
                                   class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                   placeholder="Ejemplo: Dudas sobre la primera lección"
                                   required>

                            @error('title')
                                <p class="text-sm text-rose-600 mt-2 font-semibold">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Contenido --}}
                        <div>
                            <label for="content" class="block text-sm font-black text-gray-700">
                                Contenido del foro <span class="text-rose-600">*</span>
                            </label>

                            <textarea name="content"
                                      id="content"
                                      rows="7"
                                      class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                      placeholder="Escribe el tema, indicaciones o pregunta principal del foro..."
                                      required>{{ old('content') }}</textarea>

                            @error('content')
                                <p class="text-sm text-rose-600 mt-2 font-semibold">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Vista informativa --}}
                        <div class="rounded-3xl bg-[#F1E3FA] border border-[#D8BFE8] p-5">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-[#692C93] text-white flex items-center justify-center shrink-0">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M13 16h-1v-4h-1m1-4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="text-sm font-black text-[#3B125A]">
                                        Notificación automática
                                    </h3>

                                    <p class="mt-2 text-sm text-[#4B1F69] leading-relaxed">
                                        Al guardar el foro, los estudiantes inscritos en el curso podrán verlo y recibirán la notificación correspondiente si el sistema ya la tiene activa.
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Botones --}}
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-5 border-t border-[#E8D8F2]">
                            <a href="{{ route('teacher.courses.show', $course) }}"
                               class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-gray-100 text-gray-700 text-sm font-black hover:bg-gray-200 transition">
                                Cancelar
                            </a>

                            <div class="flex flex-col sm:flex-row gap-3">
                                <a href="{{ route('teacher.forums.index') }}"
                                   class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Ver mis foros
                                </a>

                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                    Guardar foro

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M5 13l4 4L19 7" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>