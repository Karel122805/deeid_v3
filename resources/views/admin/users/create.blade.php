<x-app-layout>
    <div class="min-h-screen bg-[#F6F0FB]">
        <div class="relative overflow-hidden">

            {{-- Fondo superior --}}
            <div class="absolute inset-x-0 top-0 h-64 bg-[#692C93]"></div>

            {{-- Patrón decorativo --}}
            <div class="absolute inset-x-0 top-0 h-64 opacity-20"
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
                                  d="M18 9v3m0 0v3m0-3h3m-3 0h-3M15 7a4 4 0 11-8 0 4 4 0 018 0zM5 21a7 7 0 0114 0" />
                        </svg>

                        Usuarios
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Crear nuevo usuario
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
                                        Registro de usuario
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Registra un administrador, profesor o estudiante dentro de la plataforma.
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        <a href="{{ route('admin.users.index') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Volver al listado

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('admin.dashboard') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Panel administrador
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
                                          d="M12 11c0 1.657-1.343 3-3 3S6 12.657 6 11s1.343-3 3-3 3 1.343 3 3zm6 8v-1a4 4 0 00-4-4H4a4 4 0 00-4 4v1" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Tipo de registro
                            </p>

                            <p class="mt-1 text-4xl font-black leading-tight">
                                Manual
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                El rol seleccionado definirá el perfil relacionado del usuario.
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
                                Nota importante
                            </h3>

                            <p class="mt-2 text-sm leading-relaxed">
                                Al guardar el usuario, el sistema generará automáticamente su slug. La contraseña debe tener mínimo 8 caracteres.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Formulario --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                    <div class="h-2 bg-[#692C93]"></div>

                    <form method="POST"
                          action="{{ route('admin.users.store') }}"
                          class="p-6 sm:p-8 space-y-8">
                        @csrf

                        {{-- Datos principales --}}
                        <section class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-6">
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
                                        Datos principales
                                    </h3>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                {{-- Nombre --}}
                                <div>
                                    <label for="name" class="block text-sm font-black text-gray-700">
                                        Nombre <span class="text-rose-600">*</span>
                                    </label>

                                    <input id="name"
                                           name="name"
                                           type="text"
                                           value="{{ old('name') }}"
                                           required
                                           autofocus
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Ingresa el nombre">

                                    @error('name')
                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Apellidos --}}
                                <div>
                                    <label for="last_name" class="block text-sm font-black text-gray-700">
                                        Apellidos
                                    </label>

                                    <input id="last_name"
                                           name="last_name"
                                           type="text"
                                           value="{{ old('last_name') }}"
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Ingresa los apellidos">

                                    @error('last_name')
                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Correo --}}
                                <div>
                                    <label for="email" class="block text-sm font-black text-gray-700">
                                        Correo electrónico <span class="text-rose-600">*</span>
                                    </label>

                                    <input id="email"
                                           name="email"
                                           type="email"
                                           value="{{ old('email') }}"
                                           required
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="ejemplo@gmail.com">

                                    @error('email')
                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Rol --}}
                                <div>
                                    <label for="role_id" class="block text-sm font-black text-gray-700">
                                        Rol <span class="text-rose-600">*</span>
                                    </label>

                                    <select id="role_id"
                                            name="role_id"
                                            required
                                            class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]">
                                        <option value="">
                                            Selecciona un rol
                                        </option>

                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                                {{ $role->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('role_id')
                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Imagen --}}
                                <div class="md:col-span-2">
                                    <label for="image" class="block text-sm font-black text-gray-700">
                                        Imagen
                                    </label>

                                    <input id="image"
                                           name="image"
                                           type="text"
                                           value="{{ old('image') }}"
                                           placeholder="Ruta o URL de imagen"
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]">

                                    <p class="text-xs text-gray-500 mt-2">
                                        Puedes dejarlo vacío si el usuario todavía no tiene foto.
                                    </p>

                                    @error('image')
                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </section>

                        {{-- Seguridad --}}
                        <section class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 11c0 1.657-1.343 3-3 3S6 12.657 6 11s1.343-3 3-3 3 1.343 3 3zm6 8v-1a4 4 0 00-4-4H4a4 4 0 00-4 4v1" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                        Seguridad
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Acceso del usuario
                                    </h3>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                {{-- Contraseña --}}
                                <div>
                                    <label for="password" class="block text-sm font-black text-gray-700">
                                        Contraseña <span class="text-rose-600">*</span>
                                    </label>

                                    <input id="password"
                                           name="password"
                                           type="password"
                                           required
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Mínimo 8 caracteres">

                                    @error('password')
                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Confirmar contraseña --}}
                                <div>
                                    <label for="password_confirmation" class="block text-sm font-black text-gray-700">
                                        Confirmar contraseña <span class="text-rose-600">*</span>
                                    </label>

                                    <input id="password_confirmation"
                                           name="password_confirmation"
                                           type="password"
                                           required
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Repite la contraseña">
                                </div>

                                {{-- Confirmado --}}
                                <div class="md:col-span-2">
                                    <div class="rounded-3xl bg-white border border-[#E8D8F2] p-5">
                                        <div class="flex items-start gap-3">
                                            <input id="confirmed"
                                                   name="confirmed"
                                                   type="checkbox"
                                                   value="1"
                                                   {{ old('confirmed', true) ? 'checked' : '' }}
                                                   class="mt-1 rounded border-[#D8BFE8] text-[#692C93] shadow-sm focus:ring-[#692C93]">

                                            <div>
                                                <label for="confirmed" class="text-sm font-black text-gray-800">
                                                    Usuario confirmado
                                                </label>

                                                <p class="text-sm text-gray-600 mt-1">
                                                    Si está marcado, el usuario podrá acceder según su rol y permisos configurados.
                                                </p>
                                            </div>
                                        </div>

                                        @error('confirmed')
                                            <p class="mt-2 text-sm text-rose-600 font-semibold">
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </section>

                        {{-- Nota --}}
                        <section class="rounded-3xl bg-[#F1E3FA] border border-[#D8BFE8] p-5">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-[#692C93] text-white flex items-center justify-center shrink-0">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M13 16h-1v-4h-1m1-4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="text-sm font-black text-[#3B125A]">
                                        Creación automática de perfil
                                    </h3>

                                    <p class="mt-2 text-sm text-[#4B1F69] leading-relaxed">
                                        Al guardar, el sistema puede crear automáticamente el perfil relacionado según el rol:
                                        administrador, profesor o estudiante, siempre que el controlador ya tenga esa lógica configurada.
                                    </p>
                                </div>
                            </div>
                        </section>

                        {{-- Botones --}}
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-5 border-t border-[#E8D8F2]">
                            <a href="{{ route('admin.users.index') }}"
                               class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-gray-100 text-gray-700 text-sm font-black hover:bg-gray-200 transition">
                                Cancelar
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Guardar usuario

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M5 13l4 4L19 7" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>