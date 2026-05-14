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
                                  d="M18 9v3m0 0v3m0-3h3m-3 0h-3M12 15a4 4 0 10-8 0v1a2 2 0 002 2h8a2 2 0 002-2v-1a4 4 0 00-4-4zM9 7a4 4 0 100-8 4 4 0 000 8z" />
                        </svg>

                        Pre-registros
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Solicitudes de acceso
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
                                        Lista de solicitudes
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Revisa solicitudes enviadas desde “Me interesa” y administra su proceso de aceptación.
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        <a href="{{ route('admin.pre-registers.create') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Crear solicitud

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M12 4v16m8-8H4" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('public.pre-register.create') }}"
                                           target="_blank"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Formulario público
                                        </a>

                                        <a href="{{ route('admin.dashboard') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-800 text-white text-sm font-black hover:bg-gray-900 transition">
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
                                          d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Total de solicitudes
                            </p>

                            <p class="mt-1 text-5xl font-black">
                                {{ $preRegisters->total() }}
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                Solicitudes registradas en el sistema.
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
                                Nuevo flujo de acceso
                            </h3>

                            <p class="mt-2 text-sm leading-relaxed">
                                Cuando aceptes una solicitud, el sistema creará automáticamente un usuario con rol de estudiante,
                                generará una contraseña temporal y enviará las credenciales al correo registrado.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Resumen rápido --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="bg-white rounded-3xl border border-amber-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-amber-700">
                            Pendientes
                        </p>

                        <p class="text-4xl font-black text-amber-800 mt-2">
                            {{ $preRegisters->where('status', 'pending')->count() }}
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
                            Aceptadas
                        </p>

                        <p class="text-4xl font-black text-emerald-800 mt-2">
                            {{ $preRegisters->where('status', 'accepted')->count() }}
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-rose-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-rose-700">
                            Rechazadas
                        </p>

                        <p class="text-4xl font-black text-rose-800 mt-2">
                            {{ $preRegisters->where('status', 'rejected')->count() }}
                        </p>
                    </div>
                </div>

                {{-- Contenido --}}
                @if ($preRegisters->count())

                    {{-- Cards para móvil/tablet --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:hidden gap-6 mb-8">
                        @foreach ($preRegisters as $preRegister)
                            <div class="group bg-white rounded-3xl border border-[#E8D8F2] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden">
                                <div class="h-2
                                    @if ($preRegister->status === 'pending') bg-amber-400
                                    @elseif ($preRegister->status === 'accepted') bg-emerald-500
                                    @elseif ($preRegister->status === 'rejected') bg-rose-500
                                    @else bg-[#692C93]
                                    @endif">
                                </div>

                                <div class="p-6">
                                    <div class="flex items-start gap-4">
                                        <div class="w-14 h-14 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center shrink-0 group-hover:scale-110 transition">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <h3 class="text-lg font-black text-gray-900 leading-tight">
                                                {{ $preRegister->name }}
                                                {{ $preRegister->last_name }}
                                            </h3>

                                            <p class="mt-1 text-sm text-gray-500 break-all">
                                                {{ $preRegister->email }}
                                            </p>

                                            <p class="mt-2 text-xs font-bold text-gray-400">
                                                Solicitud #{{ $preRegister->id }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-5 flex flex-wrap gap-2">
                                        @if ($preRegister->status === 'pending')
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-amber-100 text-amber-700">
                                                Pendiente
                                            </span>
                                        @elseif ($preRegister->status === 'accepted')
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                Aceptado
                                            </span>
                                        @elseif ($preRegister->status === 'rejected')
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                Rechazado
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                                {{ $preRegister->status ?? 'Sin estado' }}
                                            </span>
                                        @endif

                                        @if ($preRegister->created_at)
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                                <span data-local-datetime="{{ $preRegister->created_at->toIso8601String() }}">
                                                    {{ $preRegister->created_at->format('d/m/Y H:i') }}
                                                </span>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="mt-5 space-y-3">
                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Contacto
                                            </p>

                                            <p class="mt-1 text-sm font-bold text-gray-900 break-all">
                                                {{ $preRegister->email }}
                                            </p>

                                            <p class="mt-1 text-sm text-gray-600">
                                                {{ $preRegister->phone ?? 'Sin teléfono' }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Domicilio
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700">
                                                {{ $preRegister->address ?? 'Sin domicilio registrado' }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Datos académicos
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700">
                                                <span class="font-black">Escuela:</span>
                                                {{ $preRegister->school ?? 'No registrada' }}
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700">
                                                <span class="font-black">Carrera:</span>
                                                {{ $preRegister->career ?? 'No registrada' }}
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700">
                                                <span class="font-black">Semestre:</span>
                                                {{ $preRegister->semester ?? 'No registrado' }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Revisión
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700">
                                                {{ $preRegister->reviewer?->name ?? 'Sin revisar' }}
                                                {{ $preRegister->reviewer?->last_name ?? '' }}
                                            </p>

                                            <p class="mt-1 text-xs text-gray-500">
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

                                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <a href="{{ route('admin.pre-registers.show', $preRegister) }}"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver
                                        </a>

                                        <a href="{{ route('admin.pre-registers.edit', $preRegister) }}"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-amber-500 text-white text-sm font-black hover:bg-amber-600 transition">
                                            Editar
                                        </a>

                                        @if ($preRegister->status === 'pending')
                                            <form method="POST"
                                                  action="{{ route('admin.pre-registers.accept', $preRegister) }}"
                                                  onsubmit="return confirm('¿Seguro que deseas aceptar esta solicitud? Se creará un usuario estudiante y se intentará enviar correo con credenciales.');">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-emerald-600 text-white text-sm font-black hover:bg-emerald-700 transition">
                                                    Aceptar
                                                </button>
                                            </form>

                                            <form method="POST"
                                                  action="{{ route('admin.pre-registers.reject', $preRegister) }}"
                                                  onsubmit="return confirm('¿Seguro que deseas rechazar esta solicitud?');">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-rose-600 text-white text-sm font-black hover:bg-rose-700 transition">
                                                    Rechazar
                                                </button>
                                            </form>
                                        @elseif ($preRegister->status === 'accepted')
                                            <span class="inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-emerald-50 text-emerald-700 text-sm font-black border border-emerald-200">
                                                Usuario creado
                                            </span>
                                        @elseif ($preRegister->status === 'rejected')
                                            <span class="inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-rose-50 text-rose-700 text-sm font-black border border-rose-200">
                                                Solicitud cerrada
                                            </span>
                                        @endif

                                        <form method="POST"
                                              action="{{ route('admin.pre-registers.destroy', $preRegister) }}"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar este pre-registro?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Tabla moderna para escritorio --}}
                    <div class="hidden xl:block bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-[#692C93]"></div>

                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                        Registro
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Lista de pre-registros
                                    </h3>
                                </div>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="min-w-full">
                                    <thead>
                                        <tr class="bg-[#F9F5FC] border border-[#E8D8F2]">
                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider rounded-l-2xl">
                                                Solicitante
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Contacto
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Domicilio
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Datos académicos
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Estado
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Revisión
                                            </th>

                                            <th class="px-5 py-4 text-right text-xs font-black text-[#692C93] uppercase tracking-wider rounded-r-2xl">
                                                Acciones
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-[#E8D8F2]">
                                        @foreach ($preRegisters as $preRegister)
                                            <tr class="hover:bg-[#FDFBFF] transition">
                                                {{-- Solicitante --}}
                                                <td class="px-5 py-5 align-top">
                                                    <div class="flex items-start gap-3">
                                                        <div class="w-11 h-11 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center shrink-0">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                                                 viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                      d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            </svg>
                                                        </div>

                                                        <div>
                                                            <p class="text-sm font-black text-gray-900">
                                                                {{ $preRegister->name }}
                                                                {{ $preRegister->last_name }}
                                                            </p>

                                                            <p class="text-xs text-gray-500">
                                                                Solicitud #{{ $preRegister->id }}
                                                            </p>

                                                            @if ($preRegister->created_at)
                                                                <p class="text-xs text-gray-500 mt-1">
                                                                    Enviada:
                                                                    <span data-local-datetime="{{ $preRegister->created_at->toIso8601String() }}">
                                                                        {{ $preRegister->created_at->format('d/m/Y H:i') }}
                                                                    </span>
                                                                </p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>

                                                {{-- Contacto --}}
                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm font-bold text-gray-900 break-all">
                                                        {{ $preRegister->email }}
                                                    </p>

                                                    <p class="text-sm text-gray-600 mt-1">
                                                        {{ $preRegister->phone ?? 'Sin teléfono' }}
                                                    </p>
                                                </td>

                                                {{-- Domicilio --}}
                                                <td class="px-5 py-5 align-top max-w-xs">
                                                    <p class="text-sm text-gray-700 leading-relaxed">
                                                        {{ $preRegister->address ?? 'Sin domicilio registrado' }}
                                                    </p>
                                                </td>

                                                {{-- Académicos --}}
                                                <td class="px-5 py-5 align-top">
                                                    <div class="space-y-2">
                                                        <p class="text-sm text-gray-700">
                                                            <span class="font-black text-[#692C93]">Escuela:</span>
                                                            {{ $preRegister->school ?? 'No registrada' }}
                                                        </p>

                                                        <p class="text-sm text-gray-700">
                                                            <span class="font-black text-[#692C93]">Carrera:</span>
                                                            {{ $preRegister->career ?? 'No registrada' }}
                                                        </p>

                                                        <p class="text-sm text-gray-700">
                                                            <span class="font-black text-[#692C93]">Semestre:</span>
                                                            {{ $preRegister->semester ?? 'No registrado' }}
                                                        </p>
                                                    </div>
                                                </td>

                                                {{-- Estado --}}
                                                <td class="px-5 py-5 align-top">
                                                    @if ($preRegister->status === 'pending')
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-amber-100 text-amber-700">
                                                            Pendiente
                                                        </span>
                                                    @elseif ($preRegister->status === 'accepted')
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                            Aceptado
                                                        </span>
                                                    @elseif ($preRegister->status === 'rejected')
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                            Rechazado
                                                        </span>
                                                    @else
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                                            {{ $preRegister->status ?? 'Sin estado' }}
                                                        </span>
                                                    @endif
                                                </td>

                                                {{-- Revisión --}}
                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm font-bold text-gray-900">
                                                        {{ $preRegister->reviewer?->name ?? 'Sin revisar' }}
                                                        {{ $preRegister->reviewer?->last_name ?? '' }}
                                                    </p>

                                                    <p class="text-xs text-gray-500 mt-1">
                                                        @if ($preRegister->reviewed_at)
                                                            <span data-local-datetime="{{ $preRegister->reviewed_at->toIso8601String() }}">
                                                                {{ $preRegister->reviewed_at->format('d/m/Y H:i') }}
                                                            </span>
                                                        @else
                                                            Pendiente de revisión
                                                        @endif
                                                    </p>
                                                </td>

                                                {{-- Acciones --}}
                                                <td class="px-5 py-5 align-top text-right">
                                                    <div class="flex flex-wrap justify-end gap-2">
                                                        <a href="{{ route('admin.pre-registers.show', $preRegister) }}"
                                                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                            Ver
                                                        </a>

                                                        <a href="{{ route('admin.pre-registers.edit', $preRegister) }}"
                                                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-amber-500 text-white text-xs font-black hover:bg-amber-600 transition">
                                                            Editar
                                                        </a>

                                                        @if ($preRegister->status === 'pending')
                                                            <form method="POST"
                                                                  action="{{ route('admin.pre-registers.accept', $preRegister) }}"
                                                                  onsubmit="return confirm('¿Seguro que deseas aceptar esta solicitud? Se creará un usuario estudiante y se intentará enviar correo con credenciales.');">
                                                                @csrf
                                                                @method('PATCH')

                                                                <button type="submit"
                                                                        class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-emerald-600 text-white text-xs font-black hover:bg-emerald-700 transition">
                                                                    Aceptar
                                                                </button>
                                                            </form>

                                                            <form method="POST"
                                                                  action="{{ route('admin.pre-registers.reject', $preRegister) }}"
                                                                  onsubmit="return confirm('¿Seguro que deseas rechazar esta solicitud?');">
                                                                @csrf
                                                                @method('PATCH')

                                                                <button type="submit"
                                                                        class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-rose-600 text-white text-xs font-black hover:bg-rose-700 transition">
                                                                    Rechazar
                                                                </button>
                                                            </form>
                                                        @elseif ($preRegister->status === 'accepted')
                                                            <span class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-emerald-50 text-emerald-700 text-xs font-black border border-emerald-200">
                                                                Usuario creado
                                                            </span>
                                                        @elseif ($preRegister->status === 'rejected')
                                                            <span class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-rose-50 text-rose-700 text-xs font-black border border-rose-200">
                                                                Solicitud cerrada
                                                            </span>
                                                        @endif

                                                        <form method="POST"
                                                              action="{{ route('admin.pre-registers.destroy', $preRegister) }}"
                                                              onsubmit="return confirm('¿Seguro que deseas eliminar este pre-registro?');">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                    class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-gray-900 text-white text-xs font-black hover:bg-black transition">
                                                                Eliminar
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Paginación --}}
                    <div class="mt-8">
                        {{ $preRegisters->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-3xl border border-dashed border-[#D8BFE8] shadow-sm p-10 text-center">
                        <div class="mx-auto w-20 h-20 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-5">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M18 9v3m0 0v3m0-3h3m-3 0h-3M12 15a4 4 0 10-8 0v1a2 2 0 002 2h8a2 2 0 002-2v-1a4 4 0 00-4-4zM9 7a4 4 0 100-8 4 4 0 000 8z" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-black text-gray-900">
                            No hay solicitudes de pre-registro
                        </h3>

                        <p class="text-gray-600 mt-2 max-w-xl mx-auto">
                            Cuando alguien llene el formulario público “Me interesa”, aparecerá aquí.
                        </p>

                        <div class="mt-6 flex flex-col sm:flex-row justify-center gap-3">
                            <a href="{{ route('public.pre-register.create') }}"
                               target="_blank"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Abrir formulario público
                            </a>

                            <a href="{{ route('admin.pre-registers.create') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                Crear solicitud
                            </a>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>