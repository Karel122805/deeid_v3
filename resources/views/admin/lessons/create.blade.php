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
                                  d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 4h4a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>

                        Lecciones
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Crear lección
                    </h1>
                </div>

                <form action="{{ route('admin.courses.lessons.store', $course) }}"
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
                                            Nueva lección
                                        </h2>

                                        <p class="mt-3 text-sm text-white/75 leading-relaxed">
                                            Curso: {{ $course->name }}
                                        </p>

                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-7">
                                            <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                                <p class="text-sm font-bold text-white/80">
                                                    Estado inicial
                                                </p>

                                                <p class="mt-2 text-2xl font-black">
                                                    {{ old('active', 1) ? 'Activa' : 'Inactiva' }}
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

                                            <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                                <p class="text-sm font-bold text-white/80">
                                                    Video
                                                </p>

                                                <p class="mt-2 text-2xl font-black">
                                                    {{ old('video_url') ? 'Sí' : 'No' }}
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
                                                              d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 4h4a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                    </svg>
                                                </div>

                                                <p class="text-sm font-black text-white">
                                                    Lección académica
                                                </p>

                                                <p class="mt-2 text-xs text-white/70 leading-relaxed">
                                                    Agrega contenido educativo al curso seleccionado.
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
                                Datos de la lección
                            </h3>

                            <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                Completa la información para registrar una nueva lección dentro del curso seleccionado.
                            </p>

                            <div class="grid grid-cols-1 gap-5 mt-8">
                                {{-- Título --}}
                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <label for="title" class="block text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Título de la lección
                                    </label>

                                    <input type="text"
                                           id="title"
                                           name="title"
                                           value="{{ old('title') }}"
                                           required
                                           maxlength="255"
                                           class="mt-2 block w-full rounded-2xl border-[#E3C8F2] bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Ejemplo: Introducción al curso">

                                    @error('title')
                                        <p class="mt-2 text-sm font-semibold text-rose-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                    <p class="mt-3 text-xs font-semibold text-gray-500">
                                        Escribe un título claro para identificar la lección.
                                    </p>
                                </div>

                                {{-- Descripción --}}
                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <label for="description" class="block text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Descripción
                                    </label>

                                    <textarea id="description"
                                              name="description"
                                              rows="5"
                                              class="mt-2 block w-full rounded-2xl border-[#E3C8F2] bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                              placeholder="Describe brevemente el contenido de la lección.">{{ old('description') }}</textarea>

                                    @error('description')
                                        <p class="mt-2 text-sm font-semibold text-rose-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                    <p class="mt-3 text-xs font-semibold text-gray-500">
                                        Puedes explicar de qué trata la lección o qué aprenderá el estudiante.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Video --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                        <div class="h-2 bg-blue-500"></div>

                        <div class="p-6 sm:p-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 4h4a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-blue-700 uppercase tracking-[0.35em]">
                                        Video
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Recurso audiovisual
                                    </h3>
                                </div>
                            </div>

                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <label for="video_url" class="block text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    URL del video
                                </label>

                                <input type="url"
                                       id="video_url"
                                       name="video_url"
                                       value="{{ old('video_url') }}"
                                       class="mt-2 block w-full rounded-2xl border-[#E3C8F2] bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                       placeholder="https://www.youtube.com/watch?v=...">

                                @error('video_url')
                                    <p class="mt-2 text-sm font-semibold text-rose-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <p class="mt-3 text-xs font-semibold text-gray-500">
                                    Puedes dejarlo vacío si la lección todavía no tiene video.
                                </p>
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
                                        Prioridad y estado
                                    </h3>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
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
                                        La prioridad ayuda a ordenar las lecciones dentro del curso.
                                    </p>
                                </div>

                                {{-- Estado --}}
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="block text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Estado de la lección
                                    </p>

                                    <div class="mt-4 flex items-start gap-4">
                                        <input type="hidden" name="active" value="0">

                                        <input type="checkbox"
                                               id="active"
                                               name="active"
                                               value="1"
                                               {{ old('active', 1) ? 'checked' : '' }}
                                               class="mt-1 rounded border-[#E3C8F2] text-[#692C93] shadow-sm focus:ring-[#692C93]">

                                        <div>
                                            <label for="active" class="block text-sm font-black text-gray-900">
                                                Lección activa
                                            </label>

                                            <p class="mt-1 text-sm text-gray-600 leading-relaxed">
                                                Si está activa, quedará disponible dentro de la estructura del curso.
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

                    {{-- Curso relacionado --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                        <div class="h-2 bg-emerald-500"></div>

                        <div class="p-6 sm:p-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-emerald-700 uppercase tracking-[0.35em]">
                                        Curso
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Curso relacionado
                                    </h3>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Nombre del curso
                                    </p>

                                    <p class="mt-2 text-base font-black text-gray-900">
                                        {{ $course->name }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Estado del curso
                                    </p>

                                    <p class="mt-2 text-base font-black text-gray-900">
                                        @if ($course->status === 'published')
                                            Publicado
                                        @elseif ($course->status === 'draft')
                                            Borrador
                                        @else
                                            Inactivo
                                        @endif
                                    </p>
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
                                    Guardar lección
                                </button>

                                <a href="{{ route('admin.courses.lessons.index', $course) }}"
                                   class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Cancelar
                                </a>

                                <a href="{{ route('admin.courses.show', $course) }}"
                                   class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                    Volver al curso
                                </a>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>