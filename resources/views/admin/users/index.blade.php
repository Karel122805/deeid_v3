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

                @php
                    $usersCollection = $users->getCollection();

                    $adminCount = $usersCollection->filter(function ($user) {
                        return $user->role?->slug === 'admin';
                    })->count();

                    $teacherCount = $usersCollection->filter(function ($user) {
                        return $user->role?->slug === 'teacher';
                    })->count();

                    $studentCount = $usersCollection->filter(function ($user) {
                        return $user->role?->slug === 'student';
                    })->count();
                @endphp

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m6-6a4 4 0 11-8 0 4 4 0 018 0zm6 2a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>

                        Usuarios
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Administración de usuarios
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
                                        Lista de usuarios
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Administra las cuentas registradas en la plataforma: administradores, profesores y estudiantes.
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        <a href="{{ route('admin.users.create') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Crear usuario

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M12 4v16m8-8H4" />
                                            </svg>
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
                                          d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m6-6a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Total de usuarios
                            </p>

                            <p class="mt-1 text-5xl font-black">
                                {{ $users->total() }}
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                Cuentas registradas en el sistema.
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
                                Control de cuentas
                            </h3>

                            <p class="mt-2 text-sm leading-relaxed">
                                Desde este módulo puedes crear, consultar, editar o eliminar usuarios. Al crear o cambiar un rol,
                                el sistema mantiene relacionado el perfil correspondiente como administrador, profesor o estudiante.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Resumen rápido --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="bg-white rounded-3xl border border-purple-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-purple-700">
                            Administradores
                        </p>

                        <p class="text-4xl font-black text-purple-800 mt-2">
                            {{ $adminCount }}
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
                                      d="M12 14l9-5-9-5-9 5 9 5zm0 0v7m0-7L3 9m9 5l9-5" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-blue-700">
                            Profesores
                        </p>

                        <p class="text-4xl font-black text-blue-800 mt-2">
                            {{ $teacherCount }}
                        </p>

                        <p class="mt-2 text-xs font-bold text-gray-400">
                            En esta página
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-emerald-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-emerald-700">
                            Estudiantes
                        </p>

                        <p class="text-4xl font-black text-emerald-800 mt-2">
                            {{ $studentCount }}
                        </p>

                        <p class="mt-2 text-xs font-bold text-gray-400">
                            En esta página
                        </p>
                    </div>
                </div>

                {{-- Contenido --}}
                @if ($users->count())

                    {{-- Cards para móvil/tablet --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:hidden gap-6 mb-8">
                        @foreach ($users as $user)
                            <div class="group bg-white rounded-3xl border border-[#E8D8F2] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden">
                                <div class="h-2
                                    @if ($user->role?->slug === 'admin') bg-[#692C93]
                                    @elseif ($user->role?->slug === 'teacher') bg-blue-500
                                    @elseif ($user->role?->slug === 'student') bg-emerald-500
                                    @else bg-gray-500
                                    @endif">
                                </div>

                                <div class="p-6">
                                    <div class="flex items-start gap-4">
                                        <div class="w-14 h-14 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center shrink-0 group-hover:scale-110 transition overflow-hidden">
                                            @if ($user->image)
                                                <img src="{{ asset('storage/' . $user->image) }}"
                                                     alt="{{ $user->fullName() ?: $user->name }}"
                                                     class="w-full h-full object-cover">
                                            @else
                                                <span class="text-xl font-black">
                                                    {{ strtoupper(mb_substr($user->name ?? 'U', 0, 1)) }}
                                                </span>
                                            @endif
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <h3 class="text-lg font-black text-gray-900 leading-tight">
                                                {{ $user->fullName() ?: $user->name }}
                                            </h3>

                                            <p class="mt-1 text-sm text-gray-500 break-all">
                                                {{ $user->email }}
                                            </p>

                                            <p class="mt-2 text-xs font-bold text-gray-400">
                                                Usuario #{{ $user->id }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-5 flex flex-wrap gap-2">
                                        @if ($user->role?->slug === 'admin')
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-purple-100 text-purple-700">
                                                Administrador
                                            </span>
                                        @elseif ($user->role?->slug === 'teacher')
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-blue-100 text-blue-700">
                                                Profesor
                                            </span>
                                        @elseif ($user->role?->slug === 'student')
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                Estudiante
                                            </span>
                                        @elseif ($user->role)
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                                {{ $user->role->name }}
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                Sin rol
                                            </span>
                                        @endif

                                        @if ($user->confirmed)
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                Confirmado
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-amber-100 text-amber-700">
                                                Sin confirmar
                                            </span>
                                        @endif

                                        @if ($user->created_at)
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                                <span data-local-datetime="{{ $user->created_at->toIso8601String() }}">
                                                    {{ $user->created_at->format('d/m/Y H:i') }}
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
                                                {{ $user->email }}
                                            </p>

                                            <p class="mt-1 text-sm text-gray-600">
                                                Slug: {{ $user->slug ?? 'Sin slug' }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Rol asignado
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700">
                                                {{ $user->role?->name ?? 'Sin rol asignado' }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Registro
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700">
                                                @if ($user->created_at)
                                                    <span data-local-datetime="{{ $user->created_at->toIso8601String() }}">
                                                        {{ $user->created_at->format('d/m/Y H:i') }}
                                                    </span>
                                                @else
                                                    Sin fecha registrada
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <a href="{{ route('admin.users.show', $user) }}"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver
                                        </a>

                                        <a href="{{ route('admin.users.edit', $user) }}"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-amber-500 text-white text-sm font-black hover:bg-amber-600 transition">
                                            Editar
                                        </a>

                                        <form method="POST"
                                              action="{{ route('admin.users.destroy', $user) }}"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');"
                                              class="sm:col-span-2">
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
                                              d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m6-6a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                        Registro
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Lista de usuarios
                                    </h3>
                                </div>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="min-w-full">
                                    <thead>
                                        <tr class="bg-[#F9F5FC] border border-[#E8D8F2]">
                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider rounded-l-2xl">
                                                Usuario
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Contacto
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Rol
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Estado
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Registro
                                            </th>

                                            <th class="px-5 py-4 text-right text-xs font-black text-[#692C93] uppercase tracking-wider rounded-r-2xl">
                                                Acciones
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-[#E8D8F2]">
                                        @foreach ($users as $user)
                                            <tr class="hover:bg-[#FDFBFF] transition">
                                                {{-- Usuario --}}
                                                <td class="px-5 py-5 align-top">
                                                    <div class="flex items-start gap-3">
                                                        <div class="w-11 h-11 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center shrink-0 overflow-hidden">
                                                            @if ($user->image)
                                                                <img src="{{ asset('storage/' . $user->image) }}"
                                                                     alt="{{ $user->fullName() ?: $user->name }}"
                                                                     class="w-full h-full object-cover">
                                                            @else
                                                                <span class="text-base font-black">
                                                                    {{ strtoupper(mb_substr($user->name ?? 'U', 0, 1)) }}
                                                                </span>
                                                            @endif
                                                        </div>

                                                        <div>
                                                            <p class="text-sm font-black text-gray-900">
                                                                {{ $user->fullName() ?: $user->name }}
                                                            </p>

                                                            <p class="text-xs text-gray-500">
                                                                Usuario #{{ $user->id }}
                                                            </p>

                                                            <p class="text-xs text-gray-500 mt-1">
                                                                Slug: {{ $user->slug ?? 'Sin slug' }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>

                                                {{-- Contacto --}}
                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm font-bold text-gray-900 break-all">
                                                        {{ $user->email }}
                                                    </p>

                                                    <p class="text-xs text-gray-500 mt-1">
                                                        Correo registrado
                                                    </p>
                                                </td>

                                                {{-- Rol --}}
                                                <td class="px-5 py-5 align-top">
                                                    @if ($user->role?->slug === 'admin')
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-purple-100 text-purple-700">
                                                            Administrador
                                                        </span>
                                                    @elseif ($user->role?->slug === 'teacher')
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-blue-100 text-blue-700">
                                                            Profesor
                                                        </span>
                                                    @elseif ($user->role?->slug === 'student')
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                            Estudiante
                                                        </span>
                                                    @elseif ($user->role)
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                                            {{ $user->role->name }}
                                                        </span>
                                                    @else
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                            Sin rol
                                                        </span>
                                                    @endif
                                                </td>

                                                {{-- Estado --}}
                                                <td class="px-5 py-5 align-top">
                                                    @if ($user->confirmed)
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                            Confirmado
                                                        </span>
                                                    @else
                                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-amber-100 text-amber-700">
                                                            Sin confirmar
                                                        </span>
                                                    @endif
                                                </td>

                                                {{-- Registro --}}
                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm font-bold text-gray-900">
                                                        @if ($user->created_at)
                                                            <span data-local-datetime="{{ $user->created_at->toIso8601String() }}">
                                                                {{ $user->created_at->format('d/m/Y H:i') }}
                                                            </span>
                                                        @else
                                                            Sin fecha
                                                        @endif
                                                    </p>

                                                    <p class="text-xs text-gray-500 mt-1">
                                                        Fecha de creación
                                                    </p>
                                                </td>

                                                {{-- Acciones --}}
                                                <td class="px-5 py-5 align-top text-right">
                                                    <div class="flex flex-wrap justify-end gap-2">
                                                        <a href="{{ route('admin.users.show', $user) }}"
                                                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                            Ver
                                                        </a>

                                                        <a href="{{ route('admin.users.edit', $user) }}"
                                                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-amber-500 text-white text-xs font-black hover:bg-amber-600 transition">
                                                            Editar
                                                        </a>

                                                        <form method="POST"
                                                              action="{{ route('admin.users.destroy', $user) }}"
                                                              onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');">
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
                        {{ $users->links() }}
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
                            No hay usuarios registrados
                        </h3>

                        <p class="text-gray-600 mt-2 max-w-xl mx-auto">
                            Cuando crees usuarios para administradores, profesores o estudiantes, aparecerán aquí.
                        </p>

                        <div class="mt-6 flex flex-col sm:flex-row justify-center gap-3">
                            <a href="{{ route('admin.users.create') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Crear usuario
                            </a>

                            <a href="{{ route('admin.dashboard') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                Volver al panel
                            </a>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>