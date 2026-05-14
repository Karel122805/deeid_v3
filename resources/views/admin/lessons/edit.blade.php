<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Editar lección
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Curso: {{ $course->name }}
                </p>
            </div>

            <a href="{{ route('admin.courses.lessons.index', $course) }}"
               class="inline-flex items-center px-4 py-2 bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-800 transition">
                Volver
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-100 border border-red-300 text-red-800 rounded-md">
                            <h3 class="font-semibold mb-2">
                                Revisa los siguientes errores:
                            </h3>

                            <ul class="list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.courses.lessons.update', [$course, $lesson]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-5">
                            <label for="title" class="block text-sm font-medium text-gray-700">
                                Título de la lección
                            </label>

                            <input type="text"
                                   id="title"
                                   name="title"
                                   value="{{ old('title', $lesson->title) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   required>

                            @error('title')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-5">
                            <label for="description" class="block text-sm font-medium text-gray-700">
                                Descripción
                            </label>

                            <textarea id="description"
                                      name="description"
                                      rows="5"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $lesson->description) }}</textarea>

                            @error('description')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-5">
                            <label for="video_url" class="block text-sm font-medium text-gray-700">
                                URL del video
                            </label>

                            <input type="url"
                                   id="video_url"
                                   name="video_url"
                                   value="{{ old('video_url', $lesson->video_url) }}"
                                   placeholder="https://www.youtube.com/watch?v=..."
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            <p class="text-xs text-gray-500 mt-1">
                                Puedes dejarlo vacío si la lección todavía no tiene video.
                            </p>

                            @error('video_url')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-5">
                            <label for="priority" class="block text-sm font-medium text-gray-700">
                                Prioridad
                            </label>

                            <input type="number"
                                   id="priority"
                                   name="priority"
                                   value="{{ old('priority', $lesson->priority) }}"
                                   min="1"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   required>

                            @error('priority')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label class="inline-flex items-center">
                                <input type="checkbox"
                                       name="active"
                                       value="1"
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                       {{ old('active', $lesson->active) ? 'checked' : '' }}>

                                <span class="ml-2 text-sm text-gray-700">
                                    Lección activa
                                </span>
                            </label>

                            @error('active')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between">
                            <a href="{{ route('admin.courses.lessons.show', [$course, $lesson]) }}"
                               class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition">
                                Ver detalle
                            </a>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.courses.lessons.index', $course) }}"
                                   class="inline-flex items-center px-4 py-2 bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-800 transition">
                                    Cancelar
                                </a>

                                <button type="submit"
                                        class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 transition">
                                    Actualizar lección
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>