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
                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                        </svg>

                        Editar usuario
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Editar usuario
                    </h1>
                </div>

                {{-- Resumen superior --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                    <div class="lg:col-span-2 bg-white rounded-3xl shadow-xl border border-[#E8D8F2] overflow-hidden">
                        <div class="p-7 sm:p-8">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-6">
                                <div class="w-24 h-24 rounded-3xl bg-[#F1E3FA] border border-[#E3C8F2] flex items-center justify-center p-3 shrink-0">
                                    @if ($user->image)
                                        <img src="{{ str_starts_with($user->image, 'http') ? $user->image : asset('storage/' . $user->image) }}"
                                             alt="Foto de {{ $user->name }}"
                                             class="w-full h-full object-cover rounded-2xl">
                                    @else
                                        <img src="{{ asset('img/deei.png') }}"
                                             alt="Logo DEEI"
                                             class="w-full h-full object-contain rounded-2xl">
                                    @endif
                                </div>

                                <div class="flex-1">
                                    <p class="text-sm font-black uppercase tracking-[0.20em] text-[#692C93]">
                                        DEEI V3
                                    </p>

                                    <h2 class="mt-2 text-2xl sm:text-3xl font-black text-gray-900">
                                        {{ $user->name }} {{ $user->last_name }}
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 break-all">
                                        {{ $user->email }}
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        <a href="{{ route('admin.users.show', $user) }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver detalle

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('admin.users.index') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Volver al listado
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
                                          d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Rol actual
                            </p>

                            <p class="mt-1 text-4xl font-black leading-tight">
                                {{ $user->role ? $user->role->name : 'Sin rol' }}
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                {{ $user->confirmed ? 'Cuenta confirmada' : 'Cuenta sin confirmar' }}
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
                                Edición de usuario
                            </h3>

                            <p class="mt-2 text-sm leading-relaxed">
                                Puedes actualizar la información del usuario, cambiar su rol, confirmar su cuenta o modificar su contraseña.
                                Si no deseas cambiar la contraseña, deja los campos de contraseña vacíos.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Formulario --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                    <div class="h-2 bg-[#692C93]"></div>

                    <form method="POST"
                          action="{{ route('admin.users.update', $user) }}"
                          class="p-6 sm:p-8 space-y-8">
                        @csrf
                        @method('PUT')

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
                                           value="{{ old('name', $user->name) }}"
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
                                           value="{{ old('last_name', $user->last_name) }}"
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
                                           value="{{ old('email', $user->email) }}"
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
                                            <option value="{{ $role->id }}"
                                                {{ (string) old('role_id', $user->role_id) === (string) $role->id ? 'selected' : '' }}>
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

                                {{-- Slug --}}
                                <div>
                                    <label for="slug" class="block text-sm font-black text-gray-700">
                                        Slug
                                    </label>

                                    <input id="slug"
                                           name="slug"
                                           type="text"
                                           value="{{ old('slug', $user->slug) }}"
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="slug-del-usuario">

                                    <p class="text-xs text-gray-500 mt-2">
                                        Si lo dejas vacío, el sistema puede generarlo automáticamente.
                                    </p>

                                    @error('slug')
                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Imagen --}}
                                <div>
                                    <label for="image" class="block text-sm font-black text-gray-700">
                                        Imagen
                                    </label>

                                    <input id="image"
                                           name="image"
                                           type="text"
                                           value="{{ old('image', $user->image) }}"
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Ruta o URL de imagen">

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
                                        Acceso y confirmación
                                    </h3>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                {{-- Nueva contraseña --}}
                                <div>
                                    <label for="password" class="block text-sm font-black text-gray-700">
                                        Nueva contraseña
                                    </label>

                                    <input id="password"
                                           name="password"
                                           type="password"
                                           autocomplete="new-password"
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Déjalo vacío si no cambia">

                                    <p class="text-xs text-gray-500 mt-2">
                                        Déjalo vacío si no deseas cambiar la contraseña.
                                    </p>

                                    @error('password')
                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Confirmar nueva contraseña --}}
                                <div>
                                    <label for="password_confirmation" class="block text-sm font-black text-gray-700">
                                        Confirmar nueva contraseña
                                    </label>

                                    <input id="password_confirmation"
                                           name="password_confirmation"
                                           type="password"
                                           autocomplete="new-password"
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Repite la nueva contraseña">

                                    @error('password_confirmation')
                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Confirmado --}}
                                <div>
                                    <label for="confirmed" class="block text-sm font-black text-gray-700">
                                        Confirmado <span class="text-rose-600">*</span>
                                    </label>

                                    <select id="confirmed"
                                            name="confirmed"
                                            required
                                            class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]">
                                        <option value="1" {{ (string) old('confirmed', $user->confirmed ? '1' : '0') === '1' ? 'selected' : '' }}>
                                            Sí
                                        </option>

                                        <option value="0" {{ (string) old('confirmed', $user->confirmed ? '1' : '0') === '0' ? 'selected' : '' }}>
                                            No
                                        </option>
                                    </select>

                                    @error('confirmed')
                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Código de confirmación --}}
                                <div>
                                    <label for="confirmation_code" class="block text-sm font-black text-gray-700">
                                        Código de confirmación
                                    </label>

                                    <input id="confirmation_code"
                                           name="confirmation_code"
                                           type="text"
                                           value="{{ old('confirmation_code', $user->confirmation_code) }}"
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Código de confirmación">

                                    @error('confirmation_code')
                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </section>

                        {{-- Información del registro --}}
                        <section class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-white text-[#692C93] border border-[#E8D8F2] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M8 7V3m8 4V3M5 11h14M7 21h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                        Registro
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Información del registro
                                    </h3>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="rounded-3xl bg-white border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Slug actual
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900 break-all">
                                        {{ $user->slug ?? 'Sin slug' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-white border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Rol actual
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        {{ $user->role ? $user->role->name : 'Sin rol asignado' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-white border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Fecha de registro
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        @if ($user->created_at)
                                            <span data-local-datetime="{{ $user->created_at->toIso8601String() }}">
                                                {{ $user->created_at->format('d/m/Y H:i') }}
                                            </span>
                                        @else
                                            Sin fecha
                                        @endif
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-white border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Última actualización
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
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
                                        Cambio de rol
                                    </h3>

                                    <p class="mt-2 text-sm text-[#4B1F69] leading-relaxed">
                                        Si cambias el rol del usuario, el controlador debe crear o asegurar el perfil relacionado
                                        de administrador, profesor o estudiante.
                                    </p>
                                </div>
                            </div>
                        </section>

                        {{-- Botones --}}
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pt-5 border-t border-[#E8D8F2]">
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Guardar cambios

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M5 13l4 4L19 7" />
                                </svg>
                            </button>

                            <div class="flex flex-col sm:flex-row gap-3">
                                <a href="{{ route('admin.users.show', $user) }}"
                                   class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Ver detalle
                                </a>

                                <a href="{{ route('admin.users.index') }}"
                                   class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-gray-100 text-gray-700 text-sm font-black hover:bg-gray-200 transition">
                                    Cancelar
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>