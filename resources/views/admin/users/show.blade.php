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

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>

                        Detalle de usuario
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Usuario #{{ $user->id }}
                    </h1>
                </div>

                {{-- Card principal --}}
                <div class="bg-white rounded-3xl shadow-xl border border-[#E8D8F2] overflow-hidden mb-8">

                    {{-- Parte superior morada --}}
                    <div class="relative bg-[#692C93] text-white overflow-hidden">
                        <div class="absolute inset-0 opacity-20"
                             style="background-image: radial-gradient(circle at 18px 18px, rgba(255,255,255,0.35) 2px, transparent 0); background-size: 34px 34px;">
                        </div>

                        <div class="relative p-7 sm:p-8">
                            <div class="w-16 h-16 rounded-3xl bg-white/15 border border-white/20 flex items-center justify-center mb-6 overflow-hidden">
                                @if ($user->image)
                                    <img src="{{ asset('storage/' . $user->image) }}"
                                         alt="{{ $user->fullName() ?: $user->name }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <span class="text-3xl font-black">
                                        {{ strtoupper(mb_substr($user->name ?? 'U', 0, 1)) }}
                                    </span>
                                @endif
                            </div>

                            <p class="text-sm font-black uppercase tracking-[0.20em] text-white/80">
                                DEEI V3
                            </p>

                            <h2 class="mt-2 text-3xl sm:text-4xl font-black leading-tight">
                                Cuenta de usuario
                            </h2>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                                <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                    <p class="text-sm font-bold text-white/80">
                                        Rol
                                    </p>

                                    <p class="mt-2 text-2xl font-black">
                                        @if ($user->role?->slug === 'admin')
                                            Administrador
                                        @elseif ($user->role?->slug === 'teacher')
                                            Profesor
                                        @elseif ($user->role?->slug === 'student')
                                            Estudiante
                                        @elseif ($user->role)
                                            {{ $user->role->name }}
                                        @else
                                            Sin rol
                                        @endif
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                    <p class="text-sm font-bold text-white/80">
                                        Usuario
                                    </p>

                                    <p class="mt-2 text-2xl font-black">
                                        #{{ $user->id }}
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
                            {{ $user->fullName() ?: $user->name }}
                        </h3>

                        <p class="mt-3 text-sm text-gray-600 break-all">
                            {{ $user->email }}
                        </p>

                        <div class="mt-5 flex flex-wrap gap-3">
                            @if ($user->role?->slug === 'admin')
                                <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-purple-100 text-purple-700">
                                    Administrador
                                </span>
                            @elseif ($user->role?->slug === 'teacher')
                                <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-blue-100 text-blue-700">
                                    Profesor
                                </span>
                            @elseif ($user->role?->slug === 'student')
                                <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                    Estudiante
                                </span>
                            @elseif ($user->role)
                                <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                    {{ $user->role->name }}
                                </span>
                            @else
                                <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                    Sin rol
                                </span>
                            @endif

                            @if ($user->confirmed)
                                <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                    Cuenta confirmada
                                </span>
                            @else
                                <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-amber-100 text-amber-700">
                                    Sin confirmar
                                </span>
                            @endif

                            @if ($user->created_at)
                                <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                    <span data-local-datetime="{{ $user->created_at->toIso8601String() }}">
                                        {{ $user->created_at->format('d/m/Y H:i') }}
                                    </span>
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-8">
                            <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Correo electrónico
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900 break-all">
                                    {{ $user->email }}
                                </p>
                            </div>

                            <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Slug
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900 break-all">
                                    {{ $user->slug ?? 'Sin slug' }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-8 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('admin.users.index') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver al listado
                            </a>

                            <a href="{{ route('admin.users.edit', $user) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-amber-500 text-white text-sm font-black hover:bg-amber-600 transition">
                                Editar
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Estado de cuenta --}}
                @if ($user->confirmed)
                    <div class="mb-8 rounded-3xl bg-emerald-50 border border-emerald-200 text-emerald-900 px-5 py-5 shadow-sm">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-sm font-black">
                                    Cuenta confirmada
                                </h3>

                                <p class="mt-2 text-sm leading-relaxed">
                                    Este usuario tiene su cuenta confirmada y puede acceder según el rol asignado.
                                </p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="mb-8 rounded-3xl bg-amber-50 border border-amber-200 text-amber-900 px-5 py-5 shadow-sm">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-sm font-black">
                                    Cuenta sin confirmar
                                </h3>

                                <p class="mt-2 text-sm leading-relaxed">
                                    Este usuario todavía aparece como no confirmado dentro del sistema.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Datos personales --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2 bg-[#692C93]"></div>

                    <div class="p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.35em]">
                                    Información
                                </p>

                                <h3 class="text-2xl font-black text-gray-900">
                                    Datos personales
                                </h3>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Nombre
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900">
                                    {{ $user->name }}
                                </p>
                            </div>

                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Apellidos
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900">
                                    {{ $user->last_name ?? 'Sin apellidos' }}
                                </p>
                            </div>

                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Correo electrónico
                                </p>

                                <p class="mt-2 text-base text-gray-900 break-all">
                                    {{ $user->email }}
                                </p>
                            </div>

                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Código de confirmación
                                </p>

                                <p class="mt-2 text-base text-gray-900 break-all">
                                    {{ $user->confirmation_code ?? 'Sin código' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Perfil relacionado --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2
                        @if ($user->administrator) bg-[#692C93]
                        @elseif ($user->teacher) bg-blue-500
                        @elseif ($user->student) bg-emerald-500
                        @else bg-gray-500
                        @endif">
                    </div>

                    <div class="p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl
                                @if ($user->administrator) bg-purple-100 text-purple-700
                                @elseif ($user->teacher) bg-blue-100 text-blue-700
                                @elseif ($user->student) bg-emerald-100 text-emerald-700
                                @else bg-gray-100 text-gray-700
                                @endif
                                flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m6-6a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.35em]
                                    @if ($user->administrator) text-[#692C93]
                                    @elseif ($user->teacher) text-blue-700
                                    @elseif ($user->student) text-emerald-700
                                    @else text-gray-700
                                    @endif">
                                    Relación
                                </p>

                                <h3 class="text-2xl font-black text-gray-900">
                                    Perfil relacionado
                                </h3>
                            </div>
                        </div>

                        @if ($user->administrator)
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Tipo de perfil
                                    </p>

                                    <p class="mt-2 text-base font-black text-gray-900">
                                        Administrador
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Teléfono
                                    </p>

                                    <p class="mt-2 text-base text-gray-900">
                                        {{ $user->administrator->phone ?? 'Sin teléfono' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Puesto
                                    </p>

                                    <p class="mt-2 text-base text-gray-900">
                                        {{ $user->administrator->position ?? 'Sin puesto' }}
                                    </p>
                                </div>

                                <div class="md:col-span-3 rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Descripción
                                    </p>

                                    <p class="mt-2 text-base text-gray-900 leading-relaxed">
                                        {{ $user->administrator->description ?? 'Sin descripción.' }}
                                    </p>
                                </div>
                            </div>
                        @elseif ($user->teacher)
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-blue-700 uppercase tracking-wide">
                                        Tipo de perfil
                                    </p>

                                    <p class="mt-2 text-base font-black text-gray-900">
                                        Profesor
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-blue-700 uppercase tracking-wide">
                                        Teléfono
                                    </p>

                                    <p class="mt-2 text-base text-gray-900">
                                        {{ $user->teacher->phone ?? 'Sin teléfono' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-blue-700 uppercase tracking-wide">
                                        Especialidad
                                    </p>

                                    <p class="mt-2 text-base text-gray-900">
                                        {{ $user->teacher->specialty ?? 'Sin especialidad' }}
                                    </p>
                                </div>

                                <div class="md:col-span-3 rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-blue-700 uppercase tracking-wide">
                                        Biografía
                                    </p>

                                    <p class="mt-2 text-base text-gray-900 leading-relaxed">
                                        {{ $user->teacher->biography ?? 'Sin biografía.' }}
                                    </p>
                                </div>
                            </div>
                        @elseif ($user->student)
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-emerald-700 uppercase tracking-wide">
                                        Tipo de perfil
                                    </p>

                                    <p class="mt-2 text-base font-black text-gray-900">
                                        Estudiante
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-emerald-700 uppercase tracking-wide">
                                        Teléfono
                                    </p>

                                    <p class="mt-2 text-base text-gray-900">
                                        {{ $user->student->phone ?? 'Sin teléfono' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-emerald-700 uppercase tracking-wide">
                                        Semestre
                                    </p>

                                    <p class="mt-2 text-base text-gray-900">
                                        {{ $user->student->semester ?? 'No registrado' }}
                                    </p>
                                </div>

                                <div class="md:col-span-3 rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-emerald-700 uppercase tracking-wide">
                                        Domicilio
                                    </p>

                                    <p class="mt-2 text-base text-gray-900 leading-relaxed">
                                        {{ $user->student->address ?? 'Sin domicilio registrado' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-emerald-700 uppercase tracking-wide">
                                        Escuela
                                    </p>

                                    <p class="mt-2 text-base text-gray-900">
                                        {{ $user->student->school ?? 'No registrada' }}
                                    </p>
                                </div>

                                <div class="md:col-span-2 rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-emerald-700 uppercase tracking-wide">
                                        Carrera
                                    </p>

                                    <p class="mt-2 text-base text-gray-900">
                                        {{ $user->student->career ?? 'No registrada' }}
                                    </p>
                                </div>
                            </div>
                        @else
                            <div class="rounded-3xl bg-gray-50 border border-gray-200 p-5">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-gray-100 text-gray-700 flex items-center justify-center shrink-0">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 9v2m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-sm font-black text-gray-700">
                                            Sin perfil específico
                                        </p>

                                        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                                            Este usuario todavía no tiene registro relacionado en administradores, profesores o estudiantes.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Fechas --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden mb-8">
                    <div class="h-2 bg-amber-500"></div>

                    <div class="p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M8 7V3m8 4V3M5 11h14M7 21h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black text-amber-700 uppercase tracking-[0.35em]">
                                    Registro
                                </p>

                                <h3 class="text-2xl font-black text-gray-900">
                                    Fechas
                                </h3>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5">
                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Fecha de registro
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900">
                                    @if ($user->created_at)
                                        <span data-local-datetime="{{ $user->created_at->toIso8601String() }}">
                                            {{ $user->created_at->format('d/m/Y H:i') }}
                                        </span>
                                    @else
                                        Sin fecha
                                    @endif
                                </p>
                            </div>

                            <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                    Última actualización
                                </p>

                                <p class="mt-2 text-base font-black text-gray-900">
                                    @if ($user->updated_at)
                                        <span data-local-datetime="{{ $user->updated_at->toIso8601String() }}">
                                            {{ $user->updated_at->format('d/m/Y H:i') }}
                                        </span>
                                    @else
                                        Sin fecha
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
                            <a href="{{ route('admin.users.edit', $user) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-amber-500 text-white text-sm font-black hover:bg-amber-600 transition">
                                Editar usuario
                            </a>

                            <a href="{{ route('admin.users.index') }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver al listado
                            </a>

                            <form method="POST"
                                  action="{{ route('admin.users.destroy', $user) }}"
                                  onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                    Eliminar usuario
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>