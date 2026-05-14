<x-app-layout>
    <div class="min-h-screen bg-[#F6F0FB]">
        <div class="relative overflow-hidden">

            {{-- Fondo superior --}}
            <div class="absolute inset-x-0 top-0 h-72 bg-[#692C93]"></div>

            {{-- Patrón decorativo --}}
            <div class="absolute inset-x-0 top-0 h-72 opacity-20"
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

                        Detalle de solicitud
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Pre-registro #{{ $preRegister->id }}
                    </h1>
                </div>

                {{-- Ficha superior tipo detalle --}}
                <div class="bg-white rounded-[2rem] shadow-xl border border-[#E8D8F2] overflow-hidden mb-8">
                    <div class="grid grid-cols-1 lg:grid-cols-5">

                        {{-- Bloque morado --}}
                        <div class="lg:col-span-2 relative min-h-[300px] bg-[#692C93] overflow-hidden">
                            <div class="absolute inset-0 opacity-20"
                                 style="background-image: radial-gradient(circle at 18px 18px, rgba(255,255,255,0.35) 2px, transparent 0); background-size: 34px 34px;">
                            </div>

                            <div class="relative h-full min-h-[300px] p-7 flex flex-col justify-between text-white">
                                <div>
                                    <div class="w-16 h-16 rounded-3xl bg-white/15 border border-white/20 flex items-center justify-center">
                                        <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>

                                    <p class="mt-6 text-xs font-black uppercase tracking-[0.20em] text-white/75">
                                        DEEI V3
                                    </p>

                                    <h2 class="mt-2 text-2xl sm:text-3xl font-black leading-tight">
                                        Solicitud de acceso
                                    </h2>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div class="rounded-3xl bg-white/15 border border-white/20 p-4">
                                        <p class="text-xs text-white/70 font-bold">
                                            Estado
                                        </p>

                                        <p class="mt-1 text-xl font-black">
                                            @if ($preRegister->status === 'pending')
                                                Pendiente
                                            @elseif ($preRegister->status === 'accepted')
                                                Aceptado
                                            @elseif ($preRegister->status === 'rejected')
                                                Rechazado
                                            @else
                                                {{ $preRegister->status ?? 'Sin estado' }}
                                            @endif
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-white/15 border border-white/20 p-4">
                                        <p class="text-xs text-white/70 font-bold">
                                            Solicitud
                                        </p>

                                        <p class="mt-1 text-3xl font-black">
                                            #{{ $preRegister->id }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Datos principales --}}
                        <div class="lg:col-span-3 p-7 sm:p-8">
                            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#F1E3FA] text-[#692C93] text-sm font-black mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                </svg>

                                Información principal
                            </div>

                            <h3 class="text-2xl sm:text-3xl font-black text-gray-900 leading-tight">
                                {{ $preRegister->name }}
                                {{ $preRegister->last_name }}
                            </h3>

                            <p class="mt-3 text-sm text-gray-600 break-all">
                                {{ $preRegister->email }}
                            </p>

                            <div class="mt-5 flex flex-wrap gap-2">
                                @if ($preRegister->status === 'pending')
                                    <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-amber-100 text-amber-700">
                                        Pendiente
                                    </span>
                                @elseif ($preRegister->status === 'accepted')
                                    <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                        Aceptado
                                    </span>
                                @elseif ($preRegister->status === 'rejected')
                                    <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                        Rechazado
                                    </span>
                                @else
                                    <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                        {{ $preRegister->status ?? 'Sin estado' }}
                                    </span>
                                @endif

                                <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                    Solicitud pública
                                </span>

                                @if ($preRegister->created_at)
                                    <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                        <span data-local-datetime="{{ $preRegister->created_at->toIso8601String() }}">
                                            {{ $preRegister->created_at->format('d/m/Y H:i') }}
                                        </span>
                                    </span>
                                @endif
                            </div>

                            <div class="mt-7 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Correo electrónico
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900 break-all">
                                        {{ $preRegister->email }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Teléfono
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        {{ $preRegister->phone ?? 'Sin teléfono' }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-7 flex flex-wrap items-center gap-3">
                                <a href="{{ route('admin.pre-registers.index') }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                    Volver al listado
                                </a>

                                <a href="{{ route('admin.pre-registers.edit', $preRegister) }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-amber-500 text-white text-sm font-black hover:bg-amber-600 transition">
                                    Editar
                                </a>

                                <a href="{{ route('public.pre-register.create') }}"
                                   target="_blank"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Formulario público
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Aviso según estado --}}
                @if ($preRegister->status === 'pending')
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
                                    Al aceptar esta solicitud
                                </h3>

                                <p class="mt-2 text-sm leading-relaxed">
                                    El sistema creará automáticamente un usuario con rol de estudiante,
                                    generará una contraseña temporal y enviará sus credenciales al correo registrado.
                                </p>
                            </div>
                        </div>
                    </div>
                @elseif ($preRegister->status === 'accepted')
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
                                    Solicitud aceptada
                                </h3>

                                <p class="mt-2 text-sm leading-relaxed">
                                    Esta solicitud ya fue aceptada. El usuario estudiante debió haberse creado al momento de aceptarla.
                                </p>
                            </div>
                        </div>
                    </div>
                @elseif ($preRegister->status === 'rejected')
                    <div class="mb-8 rounded-3xl bg-rose-50 border border-rose-200 text-rose-900 px-5 py-5 shadow-sm">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-sm font-black">
                                    Solicitud rechazada
                                </h3>

                                <p class="mt-2 text-sm leading-relaxed">
                                    Esta solicitud fue rechazada. Si necesitas aceptarla, primero edita su estado a pendiente.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Contenido --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    {{-- Columna principal --}}
                    <div class="lg:col-span-8 space-y-6">

                        {{-- Datos personales --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                            Información
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Datos personales
                                        </h3>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Nombre
                                        </p>

                                        <p class="mt-2 text-sm font-bold text-gray-900">
                                            {{ $preRegister->name }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Apellidos
                                        </p>

                                        <p class="mt-2 text-sm font-bold text-gray-900">
                                            {{ $preRegister->last_name ?? 'Sin apellidos' }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5 md:col-span-2">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Domicilio
                                        </p>

                                        <p class="mt-2 text-sm text-gray-900 leading-relaxed">
                                            {{ $preRegister->address ?? 'Sin domicilio registrado' }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Teléfono
                                        </p>

                                        <p class="mt-2 text-sm text-gray-900">
                                            {{ $preRegister->phone ?? 'Sin teléfono' }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Correo electrónico
                                        </p>

                                        <p class="mt-2 text-sm text-gray-900 break-all">
                                            {{ $preRegister->email }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Datos académicos --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#4F9F6E]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-emerald-700 uppercase tracking-[0.20em]">
                                            Académico
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Datos académicos
                                        </h3>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Escuela
                                        </p>

                                        <p class="mt-2 text-sm text-gray-900">
                                            {{ $preRegister->school ?? 'No registrada' }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Carrera
                                        </p>

                                        <p class="mt-2 text-sm text-gray-900">
                                            {{ $preRegister->career ?? 'No registrada' }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Semestre
                                        </p>

                                        <p class="mt-2 text-sm text-gray-900">
                                            {{ $preRegister->semester ?? 'No registrado' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Mensaje --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#B15CE0]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#B15CE0] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M7 8h10M7 12h6m-6 4h8M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H9l-4 4v-4H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#B15CE0] uppercase tracking-[0.20em]">
                                            Comentario
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Mensaje adicional
                                        </h3>
                                    </div>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-sm text-gray-800 whitespace-pre-line leading-relaxed">
                                        {{ $preRegister->message ?? 'Sin mensaje adicional.' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Panel lateral --}}
                    <div class="lg:col-span-4 space-y-6">

                        {{-- Estado --}}
                        <div class="bg-[#4B1F69] rounded-3xl shadow-xl border border-white/10 overflow-hidden relative">
                            <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full bg-white/10"></div>
                            <div class="absolute -left-10 -bottom-10 w-36 h-36 rounded-full bg-white/10"></div>

                            <div class="relative p-6 text-white">
                                <div class="w-14 h-14 rounded-2xl bg-white/15 flex items-center justify-center mb-5">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>

                                <p class="text-sm text-white/80 font-semibold">
                                    Estado de revisión
                                </p>

                                <p class="mt-1 text-4xl font-black">
                                    @if ($preRegister->status === 'pending')
                                        Pendiente
                                    @elseif ($preRegister->status === 'accepted')
                                        Aceptado
                                    @elseif ($preRegister->status === 'rejected')
                                        Rechazado
                                    @else
                                        {{ $preRegister->status ?? 'Sin estado' }}
                                    @endif
                                </p>

                                <div class="mt-6 space-y-3">
                                    <div class="border-t border-white/10 pt-3">
                                        <p class="text-sm text-white/75">
                                            Revisado por
                                        </p>

                                        @if ($preRegister->reviewer)
                                            <p class="mt-1 text-sm font-black text-white">
                                                {{ $preRegister->reviewer->name }}
                                                {{ $preRegister->reviewer->last_name }}
                                            </p>

                                            <p class="text-xs text-white/70 break-all">
                                                {{ $preRegister->reviewer->email }}
                                            </p>
                                        @else
                                            <p class="mt-1 text-sm font-black text-white">
                                                Sin revisar
                                            </p>
                                        @endif
                                    </div>

                                    <div class="border-t border-white/10 pt-3">
                                        <p class="text-sm text-white/75">
                                            Fecha de revisión
                                        </p>

                                        <p class="mt-1 text-sm font-black text-white">
                                            @if ($preRegister->reviewed_at)
                                                <span data-local-datetime="{{ $preRegister->reviewed_at->toIso8601String() }}">
                                                    {{ $preRegister->reviewed_at->format('d/m/Y H:i') }}
                                                </span>
                                            @else
                                                Pendiente de revisión
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Fechas --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#F59E0B]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M8 7V3m8 4V3M5 11h14M7 21h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-amber-700 uppercase tracking-[0.20em]">
                                            Registro
                                        </p>

                                        <h3 class="text-lg font-black text-gray-900">
                                            Fechas
                                        </h3>
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Enviada
                                        </p>

                                        <p class="mt-1 text-sm font-bold text-gray-900">
                                            @if ($preRegister->created_at)
                                                <span data-local-datetime="{{ $preRegister->created_at->toIso8601String() }}">
                                                    {{ $preRegister->created_at->format('d/m/Y H:i') }}
                                                </span>
                                            @else
                                                Sin fecha
                                            @endif
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Última actualización
                                        </p>

                                        <p class="mt-1 text-sm font-bold text-gray-900">
                                            @if ($preRegister->updated_at)
                                                <span data-local-datetime="{{ $preRegister->updated_at->toIso8601String() }}">
                                                    {{ $preRegister->updated_at->format('d/m/Y H:i') }}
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
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-5">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                            Navegación
                                        </p>

                                        <h3 class="text-lg font-black text-gray-900">
                                            Acciones rápidas
                                        </h3>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    @if ($preRegister->status === 'pending')
                                        <form method="POST"
                                              action="{{ route('admin.pre-registers.accept', $preRegister) }}"
                                              onsubmit="return confirm('¿Seguro que deseas aceptar esta solicitud? Se creará un usuario estudiante y se intentará enviar correo con credenciales.');">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-emerald-600 text-white text-xs font-black hover:bg-emerald-700 transition">
                                                Aceptar solicitud
                                            </button>
                                        </form>

                                        <form method="POST"
                                              action="{{ route('admin.pre-registers.reject', $preRegister) }}"
                                              onsubmit="return confirm('¿Seguro que deseas rechazar esta solicitud?');">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-rose-600 text-white text-xs font-black hover:bg-rose-700 transition">
                                                Rechazar solicitud
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('admin.pre-registers.edit', $preRegister) }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-amber-500 text-white text-xs font-black hover:bg-amber-600 transition">
                                        Editar solicitud
                                    </a>

                                    <a href="{{ route('admin.pre-registers.index') }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                        Volver al listado
                                    </a>

                                    <a href="{{ route('public.pre-register.create') }}"
                                       target="_blank"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-white text-[#692C93] text-xs font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                        Abrir formulario público
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.pre-registers.destroy', $preRegister) }}"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este pre-registro?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-gray-900 text-white text-xs font-black hover:bg-black transition">
                                            Eliminar solicitud
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>