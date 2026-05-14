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

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div>
                            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                </svg>
                                Mis cursos
                            </div>

                            <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                                Cursos asignados
                            </h1>

                           
                        </div>

                     
                    </div>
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
                                        Gestión de cursos del profesor
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Revisa los cursos que tienes asignados, su estado, duración,
                                        metas, objetivos y lecciones registradas.
                                    </p>

                                    <div class="mt-5">
                                        <a href="{{ route('teacher.dashboard') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Volver al panel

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
                                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Cursos asignados
                            </p>

                            <p class="mt-1 text-5xl font-black">
                                {{ $courses->total() }}
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                Total de cursos vinculados a tu perfil de profesor.
                            </p>
                        </div>
                    </div>

                </div>

                @if ($courses->count())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($courses as $course)
                            <div class="group bg-white rounded-3xl border border-[#E8D8F2] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden">

                                {{-- Imagen --}}
                                @if ($course->image)
                                    <div class="relative h-48 bg-gray-100 overflow-hidden">
                                        <img src="{{ asset('storage/' . $course->image) }}"
                                             alt="{{ $course->name }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                                        <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-black/10 to-transparent"></div>

                                        <div class="absolute left-5 bottom-5">
                                            @if ($course->status === 'published')
                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                    Publicado
                                                </span>
                                            @elseif ($course->status === 'draft')
                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-amber-100 text-amber-700">
                                                    Borrador
                                                </span>
                                            @else
                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                                    {{ $course->status ?? 'Sin estado' }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <div class="relative h-48 bg-[#692C93] overflow-hidden flex items-center justify-center">
                                        <div class="absolute inset-0 opacity-20"
                                             style="background-image: radial-gradient(circle at 18px 18px, rgba(255,255,255,0.35) 2px, transparent 0); background-size: 34px 34px;">
                                        </div>

                                        <div class="relative w-28 h-20 rounded-3xl bg-white/15 border border-white/20 flex items-center justify-center p-3">
                                            <img src="{{ asset('img/deei.png') }}"
                                                 alt="Logo DEEI"
                                                 class="max-w-full max-h-full object-contain">
                                        </div>

                                        <div class="absolute left-5 bottom-5">
                                            @if ($course->status === 'published')
                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                    Publicado
                                                </span>
                                            @elseif ($course->status === 'draft')
                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-amber-100 text-amber-700">
                                                    Borrador
                                                </span>
                                            @else
                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-white/90 text-gray-700">
                                                    {{ $course->status ?? 'Sin estado' }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                <div class="p-6">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="min-w-0">
                                            <h3 class="text-xl font-black text-gray-900 leading-tight">
                                                {{ $course->name }}
                                            </h3>

                                            <p class="mt-2 inline-flex items-center gap-2 text-sm font-bold text-[#692C93]">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>

                                                {{ $course->duration ?? 'Duración no registrada' }}
                                            </p>
                                        </div>

                                        <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center shrink-0">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                            </svg>
                                        </div>
                                    </div>

                                    <p class="mt-4 text-sm text-gray-600 leading-relaxed line-clamp-3">
                                        {{ $course->description ?? 'Este curso no tiene descripción registrada.' }}
                                    </p>

                                    <div class="mt-5 grid grid-cols-3 gap-3 text-center">
                                        <div class="bg-[#F9F5FC] border border-[#E8D8F2] rounded-2xl p-3">
                                            <p class="text-2xl font-black text-[#692C93]">
                                                {{ $course->goals->count() }}
                                            </p>
                                            <p class="text-xs font-bold text-gray-500">
                                                Metas
                                            </p>
                                        </div>

                                        <div class="bg-[#F9F5FC] border border-[#E8D8F2] rounded-2xl p-3">
                                            <p class="text-2xl font-black text-[#692C93]">
                                                {{ $course->objectives->count() }}
                                            </p>
                                            <p class="text-xs font-bold text-gray-500">
                                                Objetivos
                                            </p>
                                        </div>

                                        <div class="bg-[#F9F5FC] border border-[#E8D8F2] rounded-2xl p-3">
                                            <p class="text-2xl font-black text-[#692C93]">
                                                {{ $course->lessons->count() }}
                                            </p>
                                            <p class="text-xs font-bold text-gray-500">
                                                Lecciones
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-6">
                                        <a href="{{ route('teacher.courses.show', $course) }}"
                                           class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver curso

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $courses->links() }}
                    </div>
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
                            No tienes cursos asignados
                        </h3>

                        <p class="text-gray-600 mt-2 max-w-xl mx-auto">
                            Cuando el administrador te asigne cursos, aparecerán en esta sección.
                        </p>

                        <div class="mt-6">
                            <a href="{{ route('teacher.dashboard') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver al panel
                            </a>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>