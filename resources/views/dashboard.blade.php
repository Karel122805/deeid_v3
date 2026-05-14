<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="text-3xl font-black text-purple-950 tracking-tight">
                Panel principal
            </h2>

            <p class="text-base font-semibold text-purple-600">
                Bienvenido a la plataforma educativa DEEI.
            </p>
        </div>
    </x-slot>

    <div class="space-y-8">
        {{-- Bienvenida --}}
        <div class="deei-soft-card p-6 sm:p-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div>
                    <p class="inline-flex items-center rounded-full bg-purple-100 px-3 py-1 text-xs font-black uppercase tracking-wide text-purple-700 mb-4">
                        Sesión iniciada
                    </p>

                    <h3 class="text-3xl sm:text-4xl font-black text-purple-950 tracking-tight">
                        Bienvenido, {{ Auth::user()->name }}
                    </h3>

                    <p class="mt-3 text-base text-slate-600 leading-relaxed max-w-2xl">
                        Has iniciado sesión correctamente. Desde este panel podrás acceder a las funciones disponibles según tu rol dentro de DEEI.
                    </p>
                </div>

                <div class="flex items-center justify-center">
                    @if (Auth::user()->image)
                        <img src="{{ asset('storage/' . Auth::user()->image) }}"
                             alt="Foto de {{ Auth::user()->name }}"
                             class="w-24 h-24 sm:w-28 sm:h-28 rounded-full object-cover border-4 border-white shadow-lg">
                    @else
                        <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-[#7b2ca3] text-white flex items-center justify-center font-black text-3xl shadow-lg">
                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Tarjetas rápidas --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Cursos --}}
            <div class="deei-card p-6 hover:-translate-y-1 transition">
                <div class="w-14 h-14 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                    </svg>
                </div>

                <h4 class="text-xl font-black text-purple-950">
                    Cursos
                </h4>

                <p class="mt-2 text-base text-slate-500 leading-relaxed">
                    Consulta o administra los cursos disponibles según tu rol.
                </p>
            </div>

            {{-- Foros --}}
            <div class="deei-card p-6 hover:-translate-y-1 transition">
                <div class="w-14 h-14 rounded-2xl bg-fuchsia-100 text-fuchsia-700 flex items-center justify-center mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M17 8h2a2 2 0 012 2v8a2 2 0 01-2 2h-6l-4 4v-4H5a2 2 0 01-2-2v-8a2 2 0 012-2h2m10 0V6a2 2 0 00-2-2H9a2 2 0 00-2 2v2m10 0H7" />
                    </svg>
                </div>

                <h4 class="text-xl font-black text-purple-950">
                    Foros
                </h4>

                <p class="mt-2 text-base text-slate-500 leading-relaxed">
                    Participa en espacios de comunicación y seguimiento académico.
                </p>
            </div>

            {{-- Avances --}}
            <div class="deei-card p-6 hover:-translate-y-1 transition">
                <div class="w-14 h-14 rounded-2xl bg-violet-100 text-violet-700 flex items-center justify-center mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm6 0V9a2 2 0 00-2-2h-2a2 2 0 00-2 2v10m6 0a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2h-2a2 2 0 00-2 2v14z" />
                    </svg>
                </div>

                <h4 class="text-xl font-black text-purple-950">
                    Avances
                </h4>

                <p class="mt-2 text-base text-slate-500 leading-relaxed">
                    Revisa el progreso, resultados y actividad registrada.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>