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
                                    Hay errores en el formulario:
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
                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                        </svg>

                        Cursos
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Editar curso
                    </h1>
                </div>

                <form action="{{ route('admin.courses.update', $course) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Card principal --}}
                    <div class="bg-white rounded-3xl shadow-xl border border-[#E8D8F2] overflow-hidden mb-8">

                        {{-- Parte superior morada --}}
                        <div class="relative bg-[#692C93] text-white overflow-hidden">
                            <div class="absolute inset-0 opacity-20"
                                 style="background-image: radial-gradient(circle at 18px 18px, rgba(255,255,255,0.35) 2px, transparent 0); background-size: 34px 34px;">
                            </div>

                            <div class="relative p-7 sm:p-8">
                                <div class="w-16 h-16 rounded-3xl bg-white/15 border border-white/20 flex items-center justify-center mb-6 overflow-hidden">
                                    @if ($course->image)
                                        <img src="{{ asset('storage/' . $course->image) }}"
                                             alt="{{ $course->name }}"
                                             class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    @endif
                                </div>

                                <p class="text-sm font-black uppercase tracking-[0.20em] text-white/80">
                                    DEEI V3
                                </p>

                                <h2 class="mt-2 text-3xl sm:text-4xl font-black leading-tight">
                                    {{ $course->name }}
                                </h2>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                                    <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                        <p class="text-sm font-bold text-white/80">
                                            Estado actual
                                        </p>

                                        <p class="mt-2 text-2xl font-black">
                                            @if ($course->status === 'published')
                                                Publicado
                                            @elseif ($course->status === 'draft')
                                                Borrador
                                            @else
                                                Inactivo
                                            @endif
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                        <p class="text-sm font-bold text-white/80">
                                            Curso
                                        </p>

                                        <p class="mt-2 text-2xl font-black">
                                            #{{ $course->id }}
                                        </p>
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
                                Datos del curso
                            </h3>

                            <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                Modifica la información base del curso, sus responsables y la manera en que se mostrará dentro de la plataforma.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-8">
                                {{-- Administrador --}}
                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <label for="administrator_id" class="block text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Administrador encargado
                                    </label>

                                    <select id="administrator_id"
                                            name="administrator_id"
                                            required
                                            class="mt-2 block w-full rounded-2xl border-[#E3C8F2] bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]">
                                        <option value="">Selecciona un administrador</option>

                                        @foreach ($administrators as $administrator)
                                            <option value="{{ $administrator->id }}"
                                                {{ old('administrator_id', $course->administrator_id) == $administrator->id ? 'selected' : '' }}>
                                                {{ $administrator->user->name }}
                                                {{ $administrator->user->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Profesor --}}
                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <label for="teacher_id" class="block text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Profesor asignado
                                    </label>

                                    <select id="teacher_id"
                                            name="teacher_id"
                                            class="mt-2 block w-full rounded-2xl border-[#E3C8F2] bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]">
                                        <option value="">Sin profesor asignado</option>

                                        @foreach ($teachers as $teacher)
                                            <option value="{{ $teacher->id }}"
                                                {{ old('teacher_id', $course->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                                {{ $teacher->user->name }}
                                                {{ $teacher->user->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Nombre --}}
                                <div class="md:col-span-2 rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <label for="name" class="block text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Nombre del curso
                                    </label>

                                    <input type="text"
                                           id="name"
                                           name="name"
                                           value="{{ old('name', $course->name) }}"
                                           required
                                           maxlength="255"
                                           class="mt-2 block w-full rounded-2xl border-[#E3C8F2] bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Ejemplo: Introducción a la destilación">
                                </div>

                                {{-- Descripción --}}
                                <div class="md:col-span-2 rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <label for="description" class="block text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Descripción
                                    </label>

                                    <textarea id="description"
                                              name="description"
                                              rows="4"
                                              class="mt-2 block w-full rounded-2xl border-[#E3C8F2] bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                              placeholder="Describe brevemente el contenido del curso.">{{ old('description', $course->description) }}</textarea>
                                </div>

                                {{-- Objetivo --}}
                                <div class="md:col-span-2 rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <label for="main_objective" class="block text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Objetivo principal
                                    </label>

                                    <textarea id="main_objective"
                                              name="main_objective"
                                              rows="4"
                                              class="mt-2 block w-full rounded-2xl border-[#E3C8F2] bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                              placeholder="Escribe el objetivo principal del curso.">{{ old('main_objective', $course->main_objective) }}</textarea>
                                </div>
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
                                              d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.35em]">
                                        Configuración
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Publicación y orden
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
                                           value="{{ old('priority', $course->priority) }}"
                                           min="0"
                                           class="mt-2 block w-full rounded-2xl border-[#E3C8F2] bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]">
                                </div>

                                {{-- Duración --}}
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <label for="duration" class="block text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Duración
                                    </label>

                                    <input type="text"
                                           id="duration"
                                           name="duration"
                                           value="{{ old('duration', $course->duration) }}"
                                           maxlength="100"
                                           class="mt-2 block w-full rounded-2xl border-[#E3C8F2] bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Ejemplo: 4 semanas">
                                </div>

                                {{-- Estado --}}
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <label for="status" class="block text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Estado
                                    </label>

                                    <select id="status"
                                            name="status"
                                            required
                                            class="mt-2 block w-full rounded-2xl border-[#E3C8F2] bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]">
                                        <option value="draft" {{ old('status', $course->status) === 'draft' ? 'selected' : '' }}>
                                            Borrador
                                        </option>

                                        <option value="published" {{ old('status', $course->status) === 'published' ? 'selected' : '' }}>
                                            Publicado
                                        </option>

                                        <option value="inactive" {{ old('status', $course->status) === 'inactive' ? 'selected' : '' }}>
                                            Inactivo
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Imagen --}}
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                        <div class="h-2 bg-emerald-500"></div>

                        <div class="p-6 sm:p-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-emerald-700 uppercase tracking-[0.35em]">
                                        Multimedia
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Imagen del curso
                                    </h3>
                                </div>
                            </div>

                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                @if ($course->image)
                                    <div class="mb-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide mb-3">
                                            Imagen actual
                                        </p>

                                        <div class="w-full sm:w-80 rounded-3xl overflow-hidden border border-[#E8D8F2] bg-white shadow-sm">
                                            <img src="{{ asset('storage/' . $course->image) }}"
                                                 alt="{{ $course->name }}"
                                                 class="w-full h-48 object-cover">
                                        </div>
                                    </div>
                                @else
                                    <div class="mb-5 rounded-3xl bg-white border border-dashed border-[#D8BFE8] p-6 text-center">
                                        <div class="mx-auto w-14 h-14 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-3">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>

                                        <p class="text-sm font-bold text-gray-700">
                                            Este curso todavía no tiene imagen.
                                        </p>
                                    </div>
                                @endif

                                <label for="image" class="block text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Reemplazar imagen
                                </label>

                                <input type="file"
                                       id="image"
                                       name="image"
                                       accept="image/jpeg,image/png,image/jpg,image/webp"
                                       class="mt-2 block w-full rounded-2xl border border-[#E3C8F2] bg-white px-4 py-3 text-sm text-gray-700 shadow-sm file:mr-4 file:rounded-xl file:border-0 file:bg-[#692C93] file:px-4 file:py-2 file:text-sm file:font-black file:text-white hover:file:bg-[#57247A]">

                                <p class="mt-3 text-xs font-semibold text-gray-500">
                                    Si seleccionas una nueva imagen, reemplazará a la imagen actual. Formatos permitidos: JPG, JPEG, PNG o WEBP. Tamaño máximo: 2 MB.
                                </p>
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
                                    Actualizar curso
                                </button>

                                <a href="{{ route('admin.courses.show', $course) }}"
                                   class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-amber-500 text-white text-sm font-black hover:bg-amber-600 transition">
                                    Ver detalle
                                </a>

                                <a href="{{ route('admin.courses.index') }}"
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