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

                        Editar pre-registro
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Editar solicitud #{{ $preRegister->id }}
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
                                        {{ $preRegister->name }} {{ $preRegister->last_name }}
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Modifica los datos del solicitante antes de aceptar o rechazar la solicitud.
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        <a href="{{ route('admin.pre-registers.show', $preRegister) }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver detalle

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('admin.pre-registers.index') }}"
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
                                          d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Estado actual
                            </p>

                            <p class="mt-1 text-4xl font-black leading-tight">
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

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                Revisa la solicitud y actualiza su información.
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
                                Recuerda
                            </h3>

                            <p class="mt-2 text-sm leading-relaxed">
                                Si cambias el estado desde aquí, el sistema solo actualizará el estado de revisión.
                                Para crear automáticamente el usuario estudiante y enviar credenciales, usa el botón
                                <span class="font-black">Aceptar solicitud</span> desde esta pantalla o desde el detalle.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Formulario --}}
                <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                    <div class="h-2 bg-[#692C93]"></div>

                    <form method="POST"
                          action="{{ route('admin.pre-registers.update', $preRegister) }}"
                          class="p-6 sm:p-8 space-y-8">
                        @csrf
                        @method('PUT')

                        {{-- Datos personales --}}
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
                                        Datos personales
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
                                           value="{{ old('name', $preRegister->name) }}"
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
                                           value="{{ old('last_name', $preRegister->last_name) }}"
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Ingresa los apellidos">

                                    @error('last_name')
                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Domicilio --}}
                                <div class="md:col-span-2">
                                    <label for="address" class="block text-sm font-black text-gray-700">
                                        Domicilio
                                    </label>

                                    <input id="address"
                                           name="address"
                                           type="text"
                                           value="{{ old('address', $preRegister->address) }}"
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Calle, número, colonia, ciudad">

                                    @error('address')
                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Teléfono --}}
                                <div>
                                    <label for="phone" class="block text-sm font-black text-gray-700">
                                        Teléfono
                                    </label>

                                    <input id="phone"
                                           name="phone"
                                           type="text"
                                           value="{{ old('phone', $preRegister->phone) }}"
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Ejemplo: 7711234567">

                                    @error('phone')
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
                                           value="{{ old('email', $preRegister->email) }}"
                                           required
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="ejemplo@gmail.com">

                                    <p class="text-xs text-gray-500 mt-2">
                                        Debe ser un correo real y no estar registrado como usuario.
                                    </p>

                                    @error('email')
                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </section>

                        {{-- Datos académicos --}}
                        <section class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                        Académico
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Datos académicos
                                    </h3>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                {{-- Escuela --}}
                                <div>
                                    <label for="school" class="block text-sm font-black text-gray-700">
                                        Escuela
                                    </label>

                                    <input id="school"
                                           name="school"
                                           type="text"
                                           value="{{ old('school', $preRegister->school) }}"
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Nombre de la escuela">

                                    @error('school')
                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Carrera --}}
                                <div>
                                    <label for="career" class="block text-sm font-black text-gray-700">
                                        Carrera
                                    </label>

                                    <input id="career"
                                           name="career"
                                           type="text"
                                           value="{{ old('career', $preRegister->career) }}"
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Carrera o área">

                                    @error('career')
                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Semestre --}}
                                <div>
                                    <label for="semester" class="block text-sm font-black text-gray-700">
                                        Semestre
                                    </label>

                                    <input id="semester"
                                           name="semester"
                                           type="text"
                                           value="{{ old('semester', $preRegister->semester) }}"
                                           class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                           placeholder="Ejemplo: 5to semestre">

                                    @error('semester')
                                        <p class="mt-2 text-sm text-rose-600 font-semibold">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </section>

                        {{-- Estado --}}
                        <section class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                        Revisión
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Estado de la solicitud
                                    </h3>
                                </div>
                            </div>

                            <div>
                                <label for="status" class="block text-sm font-black text-gray-700">
                                    Estado <span class="text-rose-600">*</span>
                                </label>

                                <select id="status"
                                        name="status"
                                        required
                                        class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]">
                                    <option value="pending" @selected(old('status', $preRegister->status) === 'pending')>
                                        Pendiente
                                    </option>

                                    <option value="accepted" @selected(old('status', $preRegister->status) === 'accepted')>
                                        Aceptado
                                    </option>

                                    <option value="rejected" @selected(old('status', $preRegister->status) === 'rejected')>
                                        Rechazado
                                    </option>
                                </select>

                                <p class="text-xs text-gray-500 mt-2">
                                    Nota: cambiar a “Aceptado” desde esta pantalla no crea el usuario automáticamente.
                                    Para crear el estudiante y enviar credenciales, usa el botón “Aceptar solicitud”.
                                </p>

                                @error('status')
                                    <p class="mt-2 text-sm text-rose-600 font-semibold">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </section>

                        {{-- Mensaje --}}
                        <section class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M7 8h10M7 12h6m-6 4h8M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H9l-4 4v-4H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                        Comentario
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Mensaje adicional
                                    </h3>
                                </div>
                            </div>

                            <div>
                                <label for="message" class="block text-sm font-black text-gray-700">
                                    Mensaje
                                    <span class="text-gray-400 font-semibold">
                                        opcional
                                    </span>
                                </label>

                                <textarea id="message"
                                          name="message"
                                          rows="5"
                                          class="mt-2 block w-full rounded-2xl border-[#D8BFE8] shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                          placeholder="Escribe algún comentario o información adicional...">{{ old('message', $preRegister->message) }}</textarea>

                                @error('message')
                                    <p class="mt-2 text-sm text-rose-600 font-semibold">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </section>

                        {{-- Información de revisión --}}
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
                                        Información de revisión
                                    </h3>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="rounded-3xl bg-white border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Revisado por
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        @if ($preRegister->reviewer)
                                            {{ $preRegister->reviewer->name }}
                                            {{ $preRegister->reviewer->last_name }}
                                        @else
                                            Sin revisar
                                        @endif
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-white border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Fecha de revisión
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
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
                        </section>

                        {{-- Botones --}}
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pt-5 border-t border-[#E8D8F2]">
                            <div class="flex flex-col sm:flex-row gap-3">
                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-amber-500 text-white text-sm font-black hover:bg-amber-600 transition">
                                    Guardar cambios

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M5 13l4 4L19 7" />
                                    </svg>
                                </button>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-3">
                                <a href="{{ route('admin.pre-registers.show', $preRegister) }}"
                                   class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Ver detalle
                                </a>

                                <a href="{{ route('admin.pre-registers.index') }}"
                                   class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-gray-100 text-gray-700 text-sm font-black hover:bg-gray-200 transition">
                                    Cancelar
                                </a>
                            </div>
                        </div>
                    </form>

                    @if ($preRegister->status === 'pending')
                        <div class="mt-6 rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-6">
                            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                                <div>
                                    <h3 class="text-lg font-black text-gray-900">
                                        Acciones de revisión
                                    </h3>

                                    <p class="mt-1 text-sm text-gray-600">
                                        Puedes aceptar o rechazar esta solicitud pendiente.
                                    </p>
                                </div>

                                <div class="flex flex-col sm:flex-row gap-3">
                                    <form method="POST"
                                          action="{{ route('admin.pre-registers.accept', $preRegister) }}"
                                          onsubmit="return confirm('¿Seguro que deseas aceptar esta solicitud? Se creará un usuario estudiante y se intentará enviar correo con credenciales.');">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-emerald-600 text-white text-sm font-black hover:bg-emerald-700 transition">
                                            Aceptar solicitud
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.pre-registers.reject', $preRegister) }}"
                                          onsubmit="return confirm('¿Seguro que deseas rechazar esta solicitud?');">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-rose-600 text-white text-sm font-black hover:bg-rose-700 transition">
                                            Rechazar solicitud
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>

            </div>
        </div>
    </div>
</x-app-layout>