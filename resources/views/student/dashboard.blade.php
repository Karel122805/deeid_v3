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

                {{-- Encabezado principal --}}
                <div class="mb-8">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div>
                            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                </svg>
                                Panel del estudiante
                            </div>

                            <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                                Bienvenido a tu espacio de aprendizaje
                            </h1>

                            
                        </div>

                        
                    </div>
                </div>

                {{-- Resumen superior --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                    {{-- Tarjeta destacada --}}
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
                                        Mi panel de estudiante
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Desde aquí puedes encontrar cursos publicados, entrar a tus cursos inscritos,
                                        participar en foros, revisar tus respuestas y consultar tu progreso académico.
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        <a href="{{ route('student.courses.index') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver cursos disponibles

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('student.courses.my') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Mis cursos inscritos

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Módulos disponibles --}}
                    <div class="bg-[#4B1F69] rounded-3xl shadow-xl border border-white/10 overflow-hidden relative">
                        <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full bg-white/10"></div>
                        <div class="absolute -left-10 -bottom-10 w-36 h-36 rounded-full bg-white/10"></div>

                        <div class="relative p-7 sm:p-8 text-white">
                            <div class="w-14 h-14 rounded-2xl bg-white/15 flex items-center justify-center mb-5">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Módulos disponibles
                            </p>

                            <p class="mt-1 text-5xl font-black">
                                5
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                Accesos rápidos para estudiar, participar y consultar tu progreso dentro de DEEI V3.
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Módulos --}}
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                    {{-- Cursos disponibles --}}
                    <a href="{{ route('student.courses.index') }}"
                       class="group bg-white rounded-3xl border border-[#E8D8F2] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden">
                        <div class="h-2 bg-[#4F9F6E]"></div>

                        <div class="p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div class="w-14 h-14 rounded-2xl bg-[#E7F7ED] text-[#2F7D4F] flex items-center justify-center group-hover:scale-110 transition">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>

                                <span class="px-3 py-1 rounded-full bg-[#E7F7ED] text-[#2F7D4F] text-xs font-black">
                                    Explorar
                                </span>
                            </div>

                            <h3 class="mt-6 text-xl font-black text-gray-900">
                                Cursos disponibles
                            </h3>

                            <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                Consulta los cursos publicados, revisa su información e inscríbete a los que te interesen.
                            </p>

                            <div class="mt-6 flex items-center justify-between">
                                <span class="text-sm font-black text-[#2F7D4F]">
                                    Entrar al módulo
                                </span>

                                <span class="w-10 h-10 rounded-full bg-[#2F7D4F] text-white flex items-center justify-center group-hover:translate-x-1 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>

                    {{-- Mis cursos inscritos --}}
                    <a href="{{ route('student.courses.my') }}"
                       class="group bg-white rounded-3xl border border-[#E8D8F2] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden">
                        <div class="h-2 bg-[#692C93]"></div>

                        <div class="p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div class="w-14 h-14 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center group-hover:scale-110 transition">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 9.414V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>

                                <span class="px-3 py-1 rounded-full bg-[#F8F0FC] text-[#692C93] text-xs font-black">
                                    Inscritos
                                </span>
                            </div>

                            <h3 class="mt-6 text-xl font-black text-gray-900">
                                Mis cursos inscritos
                            </h3>

                            <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                Entra directamente a los cursos donde ya estás inscrito y continúa con tus lecciones.
                            </p>

                            <div class="mt-6 flex items-center justify-between">
                                <span class="text-sm font-black text-[#692C93]">
                                    Entrar al módulo
                                </span>

                                <span class="w-10 h-10 rounded-full bg-[#692C93] text-white flex items-center justify-center group-hover:translate-x-1 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>

                    {{-- Mis resultados --}}
                    <a href="{{ route('student.results.index') }}"
                       class="group bg-white rounded-3xl border border-[#E8D8F2] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden">
                        <div class="h-2 bg-[#B15CE0]"></div>

                        <div class="p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div class="w-14 h-14 rounded-2xl bg-[#F1E3FA] text-[#B15CE0] flex items-center justify-center group-hover:scale-110 transition">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 17v-6a2 2 0 012-2h8M9 17H5a2 2 0 01-2-2V7a2 2 0 012-2h4m0 12l4 4m0 0l4-4m-4 4V9" />
                                    </svg>
                                </div>

                                <span class="px-3 py-1 rounded-full bg-[#F8F0FC] text-[#B15CE0] text-xs font-black">
                                    Evaluación
                                </span>
                            </div>

                            <h3 class="mt-6 text-xl font-black text-gray-900">
                                Mis resultados
                            </h3>

                            <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                Revisa las preguntas que respondiste, tu puntaje y si tus respuestas fueron correctas.
                            </p>

                            <div class="mt-6 flex items-center justify-between">
                                <span class="text-sm font-black text-[#B15CE0]">
                                    Entrar al módulo
                                </span>

                                <span class="w-10 h-10 rounded-full bg-[#B15CE0] text-white flex items-center justify-center group-hover:translate-x-1 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>

                    {{-- Mi avance --}}
                    <a href="{{ route('student.advances.index') }}"
                       class="group bg-white rounded-3xl border border-[#E8D8F2] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden">
                        <div class="h-2 bg-[#F59E0B]"></div>

                        <div class="p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div class="w-14 h-14 rounded-2xl bg-[#FFF4DE] text-[#B45309] flex items-center justify-center group-hover:scale-110 transition">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>

                                <span class="px-3 py-1 rounded-full bg-[#FFF4DE] text-[#B45309] text-xs font-black">
                                    Progreso
                                </span>
                            </div>

                            <h3 class="mt-6 text-xl font-black text-gray-900">
                                Mi avance
                            </h3>

                            <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                Consulta tu progreso por curso y lección según las actividades que has respondido.
                            </p>

                            <div class="mt-6 flex items-center justify-between">
                                <span class="text-sm font-black text-[#B45309]">
                                    Entrar al módulo
                                </span>

                                <span class="w-10 h-10 rounded-full bg-[#B45309] text-white flex items-center justify-center group-hover:translate-x-1 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>

                    {{-- Foros --}}
                    <a href="{{ route('student.forums.index') }}"
                       class="group bg-white rounded-3xl border border-[#E8D8F2] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden md:col-span-2 xl:col-span-2">
                        <div class="h-2 bg-[#14B8A6]"></div>

                        <div class="p-6">
                            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                                <div class="flex items-start gap-5">
                                    <div class="w-14 h-14 rounded-2xl bg-[#CCFBF1] text-[#0F766E] flex items-center justify-center group-hover:scale-110 transition shrink-0">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M17 8h2a2 2 0 012 2v9a2 2 0 01-2 2h-6l-4 4v-4H5a2 2 0 01-2-2v-9a2 2 0 012-2h2m2-4h6a2 2 0 012 2v7a2 2 0 01-2 2h-3l-4 4v-4H9a2 2 0 01-2-2V6a2 2 0 012-2z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <div class="flex flex-wrap items-center gap-3">
                                            <h3 class="text-xl font-black text-gray-900">
                                                Foros
                                            </h3>

                                            <span class="px-3 py-1 rounded-full bg-[#CCFBF1] text-[#0F766E] text-xs font-black">
                                                Comunidad
                                            </span>
                                        </div>

                                        <p class="mt-3 text-sm text-gray-600 leading-relaxed max-w-3xl">
                                            Participa en los foros de los cursos donde estás inscrito, comenta,
                                            responde y mantente activo dentro de la comunidad educativa.
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3 shrink-0">
                                    <span class="text-sm font-black text-[#0F766E]">
                                        Entrar al módulo
                                    </span>

                                    <span class="w-10 h-10 rounded-full bg-[#0F766E] text-white flex items-center justify-center group-hover:translate-x-1 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>