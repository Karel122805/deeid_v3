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

                @php
                    $currentUser = auth()->user();
                    $student = $currentUser?->student;

                    /*
                        Esta vista acepta cualquiera de estas variables:
                        - $courses
                        - $availableCourses
                        Así no truena si el controlador usa un nombre distinto.
                    */
                    $coursesList = $courses ?? $availableCourses ?? collect();

                    $coursesCount = method_exists($coursesList, 'total')
                        ? $coursesList->total()
                        : $coursesList->count();

                    $publishedCount = $coursesList->filter(function ($course) {
                        return ($course->status ?? null) === 'published';
                    })->count();

                    $withLessonsCount = $coursesList->filter(function ($course) {
                        return $course->lessons ? $course->lessons->count() > 0 : false;
                    })->count();
                @endphp

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                        </svg>

                        Estudiante
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Cursos disponibles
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
                                        Explora los cursos publicados
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Revisa los cursos disponibles, consulta su información e inscríbete para acceder a sus lecciones.
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        <a href="{{ route('student.courses.my') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Mis cursos inscritos

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('student.dashboard') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Panel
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
                                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Cursos disponibles
                            </p>

                            <p class="mt-1 text-5xl font-black">
                                {{ $coursesCount }}
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                Cursos publicados para estudiantes.
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Aviso --}}
                <div class="mb-8 rounded-3xl bg-blue-50 border border-blue-200 text-blue-900 px-5 py-5 shadow-sm">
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
                                Inscripción a cursos
                            </h3>

                            <p class="mt-2 text-sm leading-relaxed">
                                Al inscribirte podrás entrar a las lecciones del curso, responder preguntas y consultar tu avance.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Resumen rápido --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-[#692C93]">
                            Total
                        </p>

                        <p class="text-4xl font-black text-gray-900 mt-2">
                            {{ $coursesCount }}
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-emerald-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 13l4 4L19 7" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-emerald-700">
                            Publicados
                        </p>

                        <p class="text-4xl font-black text-emerald-800 mt-2">
                            {{ $publishedCount }}
                        </p>

                        <p class="mt-2 text-xs font-bold text-gray-400">
                            En esta página
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-blue-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 4h4a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-blue-700">
                            Con lecciones
                        </p>

                        <p class="text-4xl font-black text-blue-800 mt-2">
                            {{ $withLessonsCount }}
                        </p>

                        <p class="mt-2 text-xs font-bold text-gray-400">
                            En esta página
                        </p>
                    </div>
                </div>

                {{-- Contenido --}}
                @if ($coursesList->count())
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                        @foreach ($coursesList as $course)
                            @php
                                $lessonsCount = $course->lessons ? $course->lessons->count() : 0;

                                $isEnrolled = false;

                                if ($student) {
                                    try {
                                        $isEnrolled = $course->students
                                            ? $course->students->contains('id', $student->id)
                                            : false;
                                    } catch (\Throwable $e) {
                                        $isEnrolled = false;
                                    }
                                }

                                $statusLabel = match ($course->status) {
                                    'published' => 'Publicado',
                                    'draft' => 'Borrador',
                                    'inactive' => 'Inactivo',
                                    default => $course->status ?? 'Sin estado',
                                };

                                $statusClasses = match ($course->status) {
                                    'published' => 'bg-emerald-100 text-emerald-700',
                                    'draft' => 'bg-amber-100 text-amber-700',
                                    'inactive' => 'bg-rose-100 text-rose-700',
                                    default => 'bg-gray-100 text-gray-700',
                                };
                            @endphp

                            <div class="group bg-white rounded-3xl border border-[#E8D8F2] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden">
                                <div class="h-2 {{ $course->status === 'published' ? 'bg-emerald-500' : 'bg-[#692C93]' }}"></div>

                                {{-- Imagen --}}
                                <div class="relative h-48 bg-[#F1E3FA] overflow-hidden">
                                    @if (!empty($course->image))
                                        <img src="{{ asset('storage/' . $course->image) }}"
                                             alt="{{ $course->name }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <div class="w-24 h-24 rounded-3xl bg-white/70 border border-[#E3C8F2] flex items-center justify-center p-3">
                                                <img src="{{ asset('img/deei.png') }}"
                                                     alt="Logo DEEI"
                                                     class="w-full h-full object-contain rounded-2xl">
                                            </div>
                                        </div>
                                    @endif

                                    <div class="absolute top-4 left-4">
                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full {{ $statusClasses }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </div>

                                    @if ($isEnrolled)
                                        <div class="absolute top-4 right-4">
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-blue-100 text-blue-700">
                                                Inscrito
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <div class="p-6">
                                    <div class="flex items-start gap-4">
                                        <div class="w-14 h-14 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center shrink-0 group-hover:scale-110 transition">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                            </svg>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <h3 class="text-lg font-black text-gray-900 leading-tight">
                                                {{ $course->name }}
                                            </h3>

                                            <p class="mt-1 text-sm text-gray-500 break-all">
                                                {{ $course->slug }}
                                            </p>

                                            <p class="mt-2 text-xs font-bold text-gray-400">
                                                Curso #{{ $course->id }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-5 flex flex-wrap gap-2">
                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                            {{ $lessonsCount }} lecciones
                                        </span>

                                        @if (!empty($course->duration))
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-blue-100 text-blue-700">
                                                {{ $course->duration }}
                                            </span>
                                        @endif

                                        @if ($isEnrolled)
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                Ya inscrito
                                            </span>
                                        @endif
                                    </div>

                                    <div class="mt-5 space-y-3">
                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Descripción
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700 leading-relaxed">
                                                {{ $course->description ? \Illuminate\Support\Str::limit($course->description, 150) : 'Sin descripción registrada.' }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Objetivo principal
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700 leading-relaxed">
                                                {{ $course->main_objective ? \Illuminate\Support\Str::limit($course->main_objective, 150) : 'Sin objetivo principal registrado.' }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Profesor
                                            </p>

                                            <p class="mt-1 text-sm font-bold text-gray-900">
                                                {{ $course->teacher?->user?->name ?? 'Sin profesor asignado' }}
                                                {{ $course->teacher?->user?->last_name ?? '' }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <a href="{{ route('student.courses.show', $course) }}"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver curso
                                        </a>

                                        @if ($isEnrolled)
                                            <a href="{{ route('student.courses.lessons.index', $course) }}"
                                               class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                                Lecciones
                                            </a>
                                        @else
                                            @if ($course->status === 'published')
                                                <form method="POST"
                                                      action="{{ route('student.courses.enroll', $course) }}"
                                                      onsubmit="return confirm('¿Seguro que deseas inscribirte a este curso?');">
                                                    @csrf

                                                    <button type="submit"
                                                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                                        Inscribirme
                                                    </button>
                                                </form>
                                            @else
                                                <span class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-gray-100 text-gray-600 text-sm font-black border border-gray-200">
                                                    No disponible
                                                </span>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Paginación --}}
                    @if (method_exists($coursesList, 'links'))
                        <div class="mt-8">
                            {{ $coursesList->links() }}
                        </div>
                    @endif
                @else
                    <div class="bg-white rounded-3xl border border-dashed border-[#D8BFE8] shadow-sm p-10 text-center">
                        <div class="mx-auto w-20 h-20 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-5">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-black text-gray-900">
                            No hay cursos disponibles
                        </h3>

                        <p class="text-gray-600 mt-2 max-w-xl mx-auto">
                            Por ahora no hay cursos publicados para estudiantes. Cuando el administrador publique cursos, aparecerán aquí.
                        </p>

                        <div class="mt-6 flex flex-col sm:flex-row justify-center gap-3">
                            <a href="{{ route('student.dashboard') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver al panel
                            </a>

                            <a href="{{ route('student.courses.my') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                Mis cursos inscritos
                            </a>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>