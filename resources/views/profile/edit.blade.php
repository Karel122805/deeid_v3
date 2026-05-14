@php
    $roleSlug = $user->role?->slug;

    $roleProfile = null;
    $phoneValue = null;

    if ($roleSlug === 'admin') {
        $roleProfile = $user->administrator;
        $phoneValue = $user->administrator?->phone;
    } elseif ($roleSlug === 'teacher') {
        $roleProfile = $user->teacher;
        $phoneValue = $user->teacher?->phone;
    } elseif ($roleSlug === 'student') {
        $roleProfile = $user->student;
        $phoneValue = $user->student?->phone;
    }
@endphp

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
                @if (session('status') === 'profile-updated')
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
                                Perfil actualizado correctamente.
                            </p>
                        </div>
                    </div>
                @endif

                @if (session('status') === 'password-updated')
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
                                Contraseña actualizada correctamente.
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

                {{-- Encabezado principal --}}
                <div class="mb-8">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div>
                            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Perfil de usuario
                            </div>

                            <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                                Configuración de mi perfil
                            </h1>


                        </div>

            
                    </div>
                </div>

                {{-- Resumen superior --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                    <div class="lg:col-span-2 bg-white rounded-3xl shadow-xl border border-[#E8D8F2] overflow-hidden">
                        <div class="p-7 sm:p-8">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-6">
                                <div class="w-24 h-24 rounded-3xl bg-[#F1E3FA] border border-[#E3C8F2] flex items-center justify-center p-3 shrink-0 overflow-hidden">
                                    @if (!empty($user->image))
                                        <img src="{{ asset('storage/' . $user->image) }}"
                                             alt="{{ $user->name }}"
                                             class="w-full h-full object-cover rounded-2xl">
                                    @else
                                        <div class="w-full h-full rounded-2xl bg-[#692C93] text-white flex items-center justify-center">
                                            <svg class="w-12 h-12"
                                                 fill="currentColor"
                                                 viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                      d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                                      clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex-1">
                                    <p class="text-sm font-black uppercase tracking-[0.20em] text-[#692C93]">
                                        DEEI 
                                    </p>

                                    <h2 class="mt-2 text-2xl sm:text-3xl font-black text-gray-900">
                                        {{ $user->name }} {{ $user->last_name ?? '' }}
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed break-all">
                                        {{ $user->email }}
                                    </p>

                                    
                                    <div class="mt-5 flex flex-wrap items-center gap-3">
                                        @if ($user->role)
                                            @if ($user->role->slug === 'admin')
                                                <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                                    Administrador
                                                </span>
                                            @elseif ($user->role->slug === 'teacher')
                                                <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-blue-100 text-blue-700">
                                                    Profesor
                                                </span>
                                            @elseif ($user->role->slug === 'student')
                                                <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                    Estudiante
                                                </span>
                                            @else
                                                <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                                    {{ $user->role->name }}
                                                </span>
                                            @endif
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
                                                Pendiente de confirmar
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                  

                </div>

                <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

                    {{-- Tarjeta lateral del perfil --}}
                    <div class="lg:col-span-1">
                        <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-[#E8D8F2] sticky top-28">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6 text-center">

                                <div class="mx-auto w-36 h-36 rounded-full overflow-hidden bg-[#F1E3FA] flex items-center justify-center border-4 border-white shadow-xl ring-4 ring-[#E8D8F2]">
                                    @if (!empty($user->image))
                                        <img src="{{ asset('storage/' . $user->image) }}"
                                             alt="{{ $user->name }}"
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-[#F1E3FA] text-[#692C93]">
                                            <svg class="w-20 h-20"
                                                 fill="currentColor"
                                                 viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                      d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                                      clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <h3 class="mt-5 text-xl font-black text-gray-900">
                                    {{ $user->name }}
                                    {{ $user->last_name ?? '' }}
                                </h3>

                                <p class="mt-1 text-sm text-gray-500 break-all">
                                    {{ $user->email }}
                                </p>

                                <div class="mt-4">
                                    @if ($user->role)
                                        @if ($user->role->slug === 'admin')
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                                Administrador
                                            </span>
                                        @elseif ($user->role->slug === 'teacher')
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-blue-100 text-blue-700">
                                                Profesor
                                            </span>
                                        @elseif ($user->role->slug === 'student')
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                Estudiante
                                            </span>
                                        @else
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                                {{ $user->role->name }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                            Sin rol
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-6 border-t border-[#E8D8F2] pt-5 text-left space-y-4">
                                    <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Estado
                                        </p>

                                        @if ($user->confirmed)
                                            <p class="mt-1 text-sm font-bold text-emerald-700">
                                                Cuenta confirmada
                                            </p>
                                        @else
                                            <p class="mt-1 text-sm font-bold text-amber-700">
                                                Cuenta pendiente de confirmar
                                            </p>
                                        @endif
                                    </div>

                                    <div class="rounded-2xl bg-white border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Teléfono
                                        </p>

                                        <p class="mt-1 text-sm text-gray-700">
                                            {{ $phoneValue ?: 'Sin teléfono registrado' }}
                                        </p>
                                    </div>

                                    @if ($roleSlug === 'student')
                                        <div class="rounded-2xl bg-white border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Domicilio
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700">
                                                {{ $user->student?->address ?: 'Sin domicilio registrado' }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-white border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Escuela
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700">
                                                {{ $user->student?->school ?: 'Sin escuela registrada' }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-white border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Carrera
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700">
                                                {{ $user->student?->career ?: 'Sin carrera registrada' }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-white border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Semestre o grado
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700">
                                                {{ $user->student?->semester ?: 'Sin semestre registrado' }}
                                            </p>
                                        </div>
                                    @elseif ($roleSlug === 'teacher')
                                        <div class="rounded-2xl bg-white border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Especialidad
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700">
                                                {{ $user->teacher?->specialty ?: 'Sin especialidad registrada' }}
                                            </p>
                                        </div>
                                    @elseif ($roleSlug === 'admin')
                                        <div class="rounded-2xl bg-white border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Puesto
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700">
                                                {{ $user->administrator?->position ?: 'Sin puesto registrado' }}
                                            </p>
                                        </div>
                                    @endif

                                    <div class="rounded-2xl bg-white border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Fecha de registro
                                        </p>

                                        <p class="mt-1 text-sm text-gray-700">
                                            @if ($user->created_at)
                                                <span data-local-datetime="{{ $user->created_at->toIso8601String() }}">
                                                    {{ $user->created_at->format('d/m/Y H:i') }}
                                                </span>
                                            @else
                                                No disponible
                                            @endif
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Formularios del perfil --}}
                    <div class="lg:col-span-3 space-y-6">

                        {{-- Información de perfil --}}
                        <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-[#E8D8F2]">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6 sm:p-8">
                                <div class="mb-7">
                                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#F1E3FA] text-[#692C93] text-sm font-black mb-4">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        Datos personales
                                    </div>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Información de la cuenta
                                    </h3>

                                    <p class="text-sm text-gray-500 mt-2">
                                        Actualiza tu información principal, foto de perfil y datos adicionales según tu rol.
                                    </p>
                                </div>

                                <form method="POST"
                                      action="{{ route('profile.update') }}"
                                      enctype="multipart/form-data"
                                      class="space-y-6"
                                      id="profile-form">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="cropped_image" id="cropped_image">

                                    {{-- Foto de perfil --}}
                                    <div class="border border-[#E8D8F2] rounded-3xl p-5 bg-[#FDFBFF]">
                                        <div class="flex items-center gap-3 mb-5">
                                            <div class="w-11 h-11 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M3 7h4l2-3h6l2 3h4v13H3V7z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M12 11a4 4 0 100 8 4 4 0 000-8z" />
                                                </svg>
                                            </div>

                                            <div>
                                                <h4 class="text-lg font-black text-gray-900">
                                                    Foto de perfil
                                                </h4>

                                                <p class="text-sm text-gray-500">
                                                    Selecciona y ajusta tu imagen antes de guardarla.
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex flex-col md:flex-row md:items-center gap-6">
                                            <div class="w-36 h-36 rounded-full overflow-hidden bg-[#F1E3FA] border-4 border-white shadow-xl ring-4 ring-[#E8D8F2] flex items-center justify-center shrink-0">
                                                @if (!empty($user->image))
                                                    <img id="profile-preview"
                                                         src="{{ asset('storage/' . $user->image) }}"
                                                         alt="{{ $user->name }}"
                                                         class="w-full h-full object-cover">
                                                @else
                                                    <img id="profile-preview"
                                                         src=""
                                                         alt="Vista previa"
                                                         class="hidden w-full h-full object-cover">

                                                    <div id="profile-placeholder"
                                                         class="w-full h-full flex items-center justify-center bg-[#F1E3FA] text-[#692C93]">
                                                        <svg class="w-20 h-20"
                                                             fill="currentColor"
                                                             viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd"
                                                                  d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                                                  clip-rule="evenodd" />
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="flex-1">
                                                <label for="image" class="block text-sm font-black text-gray-700">
                                                    Cambiar foto
                                                </label>

                                                <input id="image"
                                                       name="image"
                                                       type="file"
                                                       accept="image/jpeg,image/png,image/jpg,image/webp"
                                                       class="mt-2 block w-full text-sm text-gray-700 file:mr-4 file:py-3 file:px-5 file:rounded-2xl file:border-0 file:text-sm file:font-black file:bg-[#F1E3FA] file:text-[#692C93] hover:file:bg-[#E8D8F2]">

                                                <p class="text-xs text-gray-500 mt-2">
                                                    Al seleccionar una imagen podrás ajustar el zoom, moverla, centrarla y guardarla recortada.
                                                </p>

                                                <div class="mt-4 flex flex-wrap gap-2">
                                                    <button type="button"
                                                            id="open-cropper-button"
                                                            class="hidden inline-flex items-center justify-center gap-2 px-5 py-3 bg-[#692C93] border border-transparent rounded-2xl font-black text-xs text-white uppercase tracking-widest hover:bg-[#57247A] transition shadow-lg shadow-purple-200">
                                                        Ajustar foto
                                                    </button>

                                                    <button type="button"
                                                            id="remove-image-selection-button"
                                                            class="hidden inline-flex items-center justify-center gap-2 px-5 py-3 bg-gray-700 border border-transparent rounded-2xl font-black text-xs text-white uppercase tracking-widest hover:bg-gray-800 transition">
                                                        Quitar selección
                                                    </button>
                                                </div>

                                                @error('image')
                                                    <p class="mt-2 text-sm text-rose-600 font-semibold">
                                                        {{ $message }}
                                                    </p>
                                                @enderror

                                                @error('cropped_image')
                                                    <p class="mt-2 text-sm text-rose-600 font-semibold">
                                                        {{ $message }}
                                                    </p>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Datos principales --}}
                                    <div class="border border-[#E8D8F2] rounded-3xl p-5 bg-white">
                                        <div class="flex items-center gap-3 mb-5">
                                            <div class="w-11 h-11 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                                </svg>
                                            </div>

                                            <div>
                                                <h4 class="text-lg font-black text-gray-900">
                                                    Datos principales
                                                </h4>

                                                <p class="text-sm text-gray-500">
                                                    Información básica para identificar tu cuenta.
                                                </p>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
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
                                                       autocomplete="name"
                                                       class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]">

                                                @error('name')
                                                    <p class="mt-2 text-sm text-rose-600 font-semibold">
                                                        {{ $message }}
                                                    </p>
                                                @enderror
                                            </div>

                                            <div>
                                                <label for="last_name" class="block text-sm font-black text-gray-700">
                                                    Apellidos <span class="text-rose-600">*</span>
                                                </label>

                                                <input id="last_name"
                                                       name="last_name"
                                                       type="text"
                                                       value="{{ old('last_name', $user->last_name) }}"
                                                       required
                                                       autocomplete="family-name"
                                                       class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]">

                                                @error('last_name')
                                                    <p class="mt-2 text-sm text-rose-600 font-semibold">
                                                        {{ $message }}
                                                    </p>
                                                @enderror
                                            </div>

                                            <div>
                                                <label for="email" class="block text-sm font-black text-gray-700">
                                                    Correo electrónico <span class="text-rose-600">*</span>
                                                </label>

                                                <input id="email"
                                                       name="email"
                                                       type="email"
                                                       value="{{ old('email', $user->email) }}"
                                                       required
                                                       autocomplete="username"
                                                       class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]">

                                                @error('email')
                                                    <p class="mt-2 text-sm text-rose-600 font-semibold">
                                                        {{ $message }}
                                                    </p>
                                                @enderror
                                            </div>

                                            <div>
                                                <label for="phone" class="block text-sm font-black text-gray-700">
                                                    Teléfono <span class="text-rose-600">*</span>
                                                </label>

                                                <input id="phone"
                                                       name="phone"
                                                       type="text"
                                                       value="{{ old('phone', $phoneValue) }}"
                                                       required
                                                       autocomplete="tel"
                                                       class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                                       placeholder="Ejemplo: 7711234567">

                                                @error('phone')
                                                    <p class="mt-2 text-sm text-rose-600 font-semibold">
                                                        {{ $message }}
                                                    </p>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Datos extra por rol --}}
                                    @if ($roleSlug === 'student')
                                        <div class="border border-[#E8D8F2] rounded-3xl p-5 bg-white">
                                            <div class="flex items-center gap-3 mb-5">
                                                <div class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                                    </svg>
                                                </div>

                                                <div>
                                                    <h4 class="text-lg font-black text-gray-900">
                                                        Datos del estudiante
                                                    </h4>

                                                    <p class="text-sm text-gray-500">
                                                        Estos datos son opcionales y ayudan a completar tu información académica.
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                                <div class="md:col-span-2">
                                                    <label for="address" class="block text-sm font-black text-gray-700">
                                                        Domicilio
                                                    </label>

                                                    <input id="address"
                                                           name="address"
                                                           type="text"
                                                           value="{{ old('address', $user->student?->address) }}"
                                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                                           placeholder="Calle, número, colonia, ciudad">

                                                    @error('address')
                                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                                            {{ $message }}
                                                        </p>
                                                    @enderror
                                                </div>

                                                <div>
                                                    <label for="school" class="block text-sm font-black text-gray-700">
                                                        Escuela
                                                    </label>

                                                    <input id="school"
                                                           name="school"
                                                           type="text"
                                                           value="{{ old('school', $user->student?->school) }}"
                                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                                           placeholder="Nombre de la escuela">

                                                    @error('school')
                                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                                            {{ $message }}
                                                        </p>
                                                    @enderror
                                                </div>

                                                <div>
                                                    <label for="career" class="block text-sm font-black text-gray-700">
                                                        Carrera
                                                    </label>

                                                    <input id="career"
                                                           name="career"
                                                           type="text"
                                                           value="{{ old('career', $user->student?->career) }}"
                                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                                           placeholder="Carrera o área">

                                                    @error('career')
                                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                                            {{ $message }}
                                                        </p>
                                                    @enderror
                                                </div>

                                                <div>
                                                    <label for="semester" class="block text-sm font-black text-gray-700">
                                                        Semestre o grado
                                                    </label>

                                                    <input id="semester"
                                                           name="semester"
                                                           type="text"
                                                           value="{{ old('semester', $user->student?->semester) }}"
                                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                                           placeholder="Ejemplo: 5to semestre">

                                                    @error('semester')
                                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                                            {{ $message }}
                                                        </p>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    @elseif ($roleSlug === 'teacher')
                                        <div class="border border-[#E8D8F2] rounded-3xl p-5 bg-white">
                                            <div class="flex items-center gap-3 mb-5">
                                                <div class="w-11 h-11 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M12 14l9-5-9-5-9 5 9 5z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M12 14l6.16-3.422A12.083 12.083 0 0118 14.5c0 2.485-2.686 4.5-6 4.5s-6-2.015-6-4.5c0-1.397.19-2.708.54-3.922L12 14z" />
                                                    </svg>
                                                </div>

                                                <div>
                                                    <h4 class="text-lg font-black text-gray-900">
                                                        Datos del profesor
                                                    </h4>

                                                    <p class="text-sm text-gray-500">
                                                        Estos datos son opcionales y ayudan a completar tu información profesional.
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="grid grid-cols-1 gap-5">
                                                <div>
                                                    <label for="specialty" class="block text-sm font-black text-gray-700">
                                                        Especialidad
                                                    </label>

                                                    <input id="specialty"
                                                           name="specialty"
                                                           type="text"
                                                           value="{{ old('specialty', $user->teacher?->specialty) }}"
                                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                                           placeholder="Ejemplo: Matemáticas, Salud, Educación">

                                                    @error('specialty')
                                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                                            {{ $message }}
                                                        </p>
                                                    @enderror
                                                </div>

                                                <div>
                                                    <label for="biography" class="block text-sm font-black text-gray-700">
                                                        Biografía
                                                    </label>

                                                    <textarea id="biography"
                                                              name="biography"
                                                              rows="5"
                                                              class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                                              placeholder="Escribe una breve biografía profesional...">{{ old('biography', $user->teacher?->biography) }}</textarea>

                                                    @error('biography')
                                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                                            {{ $message }}
                                                        </p>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    @elseif ($roleSlug === 'admin')
                                        <div class="border border-[#E8D8F2] rounded-3xl p-5 bg-white">
                                            <div class="flex items-center gap-3 mb-5">
                                                <div class="w-11 h-11 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M4 6a2 2 0 012-2h4a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h4a2 2 0 012 2v4a2 2 0 01-2 2h-4a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h4a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h4a2 2 0 012 2v2a2 2 0 01-2 2h-4a2 2 0 01-2-2v-2z" />
                                                    </svg>
                                                </div>

                                                <div>
                                                    <h4 class="text-lg font-black text-gray-900">
                                                        Datos del administrador
                                                    </h4>

                                                    <p class="text-sm text-gray-500">
                                                        Estos datos son opcionales y ayudan a identificar tu función dentro del sistema.
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="grid grid-cols-1 gap-5">
                                                <div>
                                                    <label for="position" class="block text-sm font-black text-gray-700">
                                                        Puesto
                                                    </label>

                                                    <input id="position"
                                                           name="position"
                                                           type="text"
                                                           value="{{ old('position', $user->administrator?->position) }}"
                                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                                           placeholder="Ejemplo: Coordinador, Administrador general">

                                                    @error('position')
                                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                                            {{ $message }}
                                                        </p>
                                                    @enderror
                                                </div>

                                                <div>
                                                    <label for="description" class="block text-sm font-black text-gray-700">
                                                        Descripción
                                                    </label>

                                                    <textarea id="description"
                                                              name="description"
                                                              rows="5"
                                                              class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                                              placeholder="Describe brevemente tu función dentro de DEEI V3...">{{ old('description', $user->administrator?->description) }}</textarea>

                                                    @error('description')
                                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                                            {{ $message }}
                                                        </p>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="flex items-center justify-end gap-3 pt-5 border-t border-[#E8D8F2]">
                                        <button type="submit"
                                                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-[#692C93] border border-transparent rounded-2xl font-black text-xs text-white uppercase tracking-widest hover:bg-[#57247A] transition shadow-lg shadow-purple-200">
                                            Guardar cambios
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        {{-- Contraseña --}}
                        <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-[#E8D8F2]">
                            <div class="h-2 bg-[#B15CE0]"></div>

                            <div class="p-6 sm:p-8">
                                <div class="mb-6">
                                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#F1E3FA] text-[#692C93] text-sm font-black mb-4">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 11c0-1.105.895-2 2-2s2 .895 2 2v2h1a2 2 0 012 2v4a2 2 0 01-2 2H7a2 2 0 01-2-2v-4a2 2 0 012-2h1v-2a4 4 0 118 0" />
                                        </svg>
                                        Seguridad
                                    </div>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Cambiar contraseña
                                    </h3>

                                    <p class="text-sm text-gray-500 mt-2">
                                        Escribe tu contraseña actual y la nueva contraseña dos veces para confirmar.
                                    </p>
                                </div>

                                <div class="max-w-2xl">
                                    @include('profile.partials.update-password-form')
                                </div>
                            </div>
                        </div>

                        <div class="bg-[#F1E3FA] border border-[#D8BFE8] rounded-3xl p-6">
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
                                        Seguridad de la cuenta
                                    </h3>

                                    <p class="mt-2 text-sm text-[#4B1F69] leading-relaxed">
                                        Por seguridad, los cambios importantes de la cuenta deben realizarse desde esta sección.
                                        La eliminación de cuentas queda reservada para el administrador del sistema.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>

    {{-- Modal para recortar foto --}}
    <div id="cropper-modal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 px-4 py-8">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden border border-[#E8D8F2]">
            <div class="p-6 bg-[#692C93] text-white relative overflow-hidden">
                <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full bg-white/10"></div>
                <div class="absolute -left-10 -bottom-10 w-36 h-36 rounded-full bg-white/10"></div>

                <div class="relative">
                    <h3 class="text-xl font-black">
                        Ajustar foto de perfil
                    </h3>

                    <p class="text-sm text-white/80 mt-1">
                        Usa el zoom, arrastra la imagen y céntrala como prefieras.
                    </p>
                </div>
            </div>

            <div class="p-6">
                <div class="flex flex-col lg:flex-row gap-6 items-center">
                    <div class="w-full lg:w-auto flex justify-center">
                        <div class="relative w-[320px] max-w-full aspect-square bg-gray-900 rounded-3xl overflow-hidden flex items-center justify-center shadow-xl">
                            <canvas id="cropper-canvas"
                                    width="320"
                                    height="320"
                                    class="w-full h-full cursor-move select-none"></canvas>

                            <div class="pointer-events-none absolute inset-0 border-[999px] border-black/35 rounded-full"></div>

                            <div class="pointer-events-none absolute inset-0 rounded-full border-4 border-white shadow-inner"></div>
                        </div>
                    </div>

                    <div class="flex-1 w-full space-y-5">
                        <div>
                            <label for="zoom-range" class="block text-sm font-black text-gray-700">
                                Zoom
                            </label>

                            <input id="zoom-range"
                                   type="range"
                                   min="1"
                                   max="3"
                                   step="0.01"
                                   value="1"
                                   class="mt-2 w-full accent-[#692C93]">
                        </div>

                        <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                            <p class="text-sm font-black text-gray-900">
                                Instrucciones
                            </p>

                            <ul class="mt-2 text-sm text-gray-600 space-y-1 list-disc list-inside">
                                <li>Arrastra la imagen para acomodarla.</li>
                                <li>Usa el zoom para acercar o alejar.</li>
                                <li>Presiona “Usar imagen” para guardar el recorte.</li>
                            </ul>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <button type="button"
                                    id="center-crop-button"
                                    class="inline-flex items-center justify-center px-4 py-3 bg-gray-700 border border-transparent rounded-2xl font-black text-xs text-white uppercase tracking-widest hover:bg-gray-800 transition">
                                Centrar
                            </button>

                            <button type="button"
                                    id="clear-crop-button"
                                    class="inline-flex items-center justify-center px-4 py-3 bg-rose-600 border border-transparent rounded-2xl font-black text-xs text-white uppercase tracking-widest hover:bg-rose-700 transition">
                                Quitar selección
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap items-center justify-end gap-3 border-t border-[#E8D8F2] pt-5">
                    <button type="button"
                            id="cancel-crop-button"
                            class="inline-flex items-center justify-center px-5 py-3 bg-gray-100 border border-gray-200 rounded-2xl font-black text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200 transition">
                        Cancelar
                    </button>

                    <button type="button"
                            id="save-crop-button"
                            class="inline-flex items-center justify-center px-5 py-3 bg-[#692C93] border border-transparent rounded-2xl font-black text-xs text-white uppercase tracking-widest hover:bg-[#57247A] transition shadow-lg shadow-purple-200">
                        Usar imagen
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const profileForm = document.getElementById('profile-form');
        const imageInput = document.getElementById('image');
        const croppedImageInput = document.getElementById('cropped_image');
        const profilePreview = document.getElementById('profile-preview');
        const profilePlaceholder = document.getElementById('profile-placeholder');

        const cropperModal = document.getElementById('cropper-modal');
        const cropperCanvas = document.getElementById('cropper-canvas');
        const cropperContext = cropperCanvas ? cropperCanvas.getContext('2d') : null;
        const zoomRange = document.getElementById('zoom-range');

        const openCropperButton = document.getElementById('open-cropper-button');
        const removeImageSelectionButton = document.getElementById('remove-image-selection-button');
        const centerCropButton = document.getElementById('center-crop-button');
        const clearCropButton = document.getElementById('clear-crop-button');
        const cancelCropButton = document.getElementById('cancel-crop-button');
        const saveCropButton = document.getElementById('save-crop-button');

        let selectedImageFile = null;
        let cropperImage = null;
        let cropperImageSource = null;
        let cropScale = 1;
        let cropOffsetX = 0;
        let cropOffsetY = 0;
        let isDragging = false;
        let lastPointerX = 0;
        let lastPointerY = 0;
        let hasSavedCrop = false;

        function showCropperModal() {
            if (!cropperModal) {
                return;
            }

            cropperModal.classList.remove('hidden');
            cropperModal.classList.add('flex');
            drawCropper();
        }

        function hideCropperModal() {
            if (!cropperModal) {
                return;
            }

            cropperModal.classList.add('hidden');
            cropperModal.classList.remove('flex');
        }

        function resetCropperPosition() {
            cropScale = 1;
            cropOffsetX = 0;
            cropOffsetY = 0;

            if (zoomRange) {
                zoomRange.value = 1;
            }

            drawCropper();
        }

        function drawCropper() {
            if (!cropperContext || !cropperImage) {
                return;
            }

            const canvasSize = cropperCanvas.width;
            cropperContext.clearRect(0, 0, canvasSize, canvasSize);

            cropperContext.fillStyle = '#111827';
            cropperContext.fillRect(0, 0, canvasSize, canvasSize);

            const imageWidth = cropperImage.width;
            const imageHeight = cropperImage.height;

            const baseScale = Math.max(canvasSize / imageWidth, canvasSize / imageHeight);
            const finalScale = baseScale * cropScale;

            const drawWidth = imageWidth * finalScale;
            const drawHeight = imageHeight * finalScale;

            const drawX = (canvasSize - drawWidth) / 2 + cropOffsetX;
            const drawY = (canvasSize - drawHeight) / 2 + cropOffsetY;

            cropperContext.drawImage(cropperImage, drawX, drawY, drawWidth, drawHeight);
        }

        function updateMainPreviewFromCanvas() {
            if (!cropperCanvas || !profilePreview) {
                return;
            }

            const finalCanvas = document.createElement('canvas');
            const finalContext = finalCanvas.getContext('2d');
            const size = 600;

            finalCanvas.width = size;
            finalCanvas.height = size;

            finalContext.drawImage(cropperCanvas, 0, 0, size, size);

            const dataUrl = finalCanvas.toDataURL('image/png');

            croppedImageInput.value = dataUrl;
            profilePreview.src = dataUrl;
            profilePreview.classList.remove('hidden');

            if (profilePlaceholder) {
                profilePlaceholder.classList.add('hidden');
            }

            hasSavedCrop = true;
        }

        function clearSelectedImage() {
            selectedImageFile = null;
            cropperImage = null;
            cropperImageSource = null;
            croppedImageInput.value = '';
            hasSavedCrop = false;

            if (imageInput) {
                imageInput.value = '';
            }

            if (openCropperButton) {
                openCropperButton.classList.add('hidden');
            }

            if (removeImageSelectionButton) {
                removeImageSelectionButton.classList.add('hidden');
            }

            @if (!empty($user->image))
                if (profilePreview) {
                    profilePreview.src = "{{ asset('storage/' . $user->image) }}";
                    profilePreview.classList.remove('hidden');
                }
            @else
                if (profilePreview) {
                    profilePreview.src = '';
                    profilePreview.classList.add('hidden');
                }

                if (profilePlaceholder) {
                    profilePlaceholder.classList.remove('hidden');
                }
            @endif

            hideCropperModal();
        }

        if (imageInput) {
            imageInput.addEventListener('change', function (event) {
                const file = event.target.files[0];

                if (!file) {
                    clearSelectedImage();
                    return;
                }

                selectedImageFile = file;
                hasSavedCrop = false;

                const reader = new FileReader();

                reader.onload = function (e) {
                    cropperImageSource = e.target.result;

                    cropperImage = new Image();

                    cropperImage.onload = function () {
                        resetCropperPosition();

                        if (openCropperButton) {
                            openCropperButton.classList.remove('hidden');
                        }

                        if (removeImageSelectionButton) {
                            removeImageSelectionButton.classList.remove('hidden');
                        }

                        showCropperModal();
                    };

                    cropperImage.src = cropperImageSource;
                };

                reader.readAsDataURL(file);
            });
        }

        if (openCropperButton) {
            openCropperButton.addEventListener('click', function () {
                if (cropperImage) {
                    showCropperModal();
                }
            });
        }

        if (removeImageSelectionButton) {
            removeImageSelectionButton.addEventListener('click', clearSelectedImage);
        }

        if (zoomRange) {
            zoomRange.addEventListener('input', function () {
                cropScale = parseFloat(this.value);
                drawCropper();
            });
        }

        if (centerCropButton) {
            centerCropButton.addEventListener('click', resetCropperPosition);
        }

        if (clearCropButton) {
            clearCropButton.addEventListener('click', clearSelectedImage);
        }

        if (cancelCropButton) {
            cancelCropButton.addEventListener('click', hideCropperModal);
        }

        if (saveCropButton) {
            saveCropButton.addEventListener('click', function () {
                updateMainPreviewFromCanvas();
                hideCropperModal();
            });
        }

        if (cropperCanvas) {
            cropperCanvas.addEventListener('mousedown', function (event) {
                isDragging = true;
                lastPointerX = event.clientX;
                lastPointerY = event.clientY;
            });

            window.addEventListener('mouseup', function () {
                isDragging = false;
            });

            window.addEventListener('mousemove', function (event) {
                if (!isDragging) {
                    return;
                }

                const deltaX = event.clientX - lastPointerX;
                const deltaY = event.clientY - lastPointerY;

                cropOffsetX += deltaX;
                cropOffsetY += deltaY;

                lastPointerX = event.clientX;
                lastPointerY = event.clientY;

                drawCropper();
            });

            cropperCanvas.addEventListener('touchstart', function (event) {
                if (!event.touches || event.touches.length === 0) {
                    return;
                }

                isDragging = true;
                lastPointerX = event.touches[0].clientX;
                lastPointerY = event.touches[0].clientY;
            }, { passive: true });

            window.addEventListener('touchend', function () {
                isDragging = false;
            });

            window.addEventListener('touchmove', function (event) {
                if (!isDragging || !event.touches || event.touches.length === 0) {
                    return;
                }

                const deltaX = event.touches[0].clientX - lastPointerX;
                const deltaY = event.touches[0].clientY - lastPointerY;

                cropOffsetX += deltaX;
                cropOffsetY += deltaY;

                lastPointerX = event.touches[0].clientX;
                lastPointerY = event.touches[0].clientY;

                drawCropper();
            }, { passive: true });
        }

        if (profileForm) {
            profileForm.addEventListener('submit', function (event) {
                if (!selectedImageFile || hasSavedCrop) {
                    return;
                }

                event.preventDefault();

                updateMainPreviewFromCanvas();

                setTimeout(function () {
                    profileForm.submit();
                }, 100);
            });
        }
    </script>
</x-app-layout>