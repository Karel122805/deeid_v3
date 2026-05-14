<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Me interesa | DEEI</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased bg-white">
        <div class="min-h-screen bg-[#692C93] relative overflow-x-hidden">

            {{-- Fondo morado completo --}}
            <div class="absolute inset-0 bg-[#692C93]"></div>

            {{-- Decoración suave --}}
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute -top-40 -left-40 w-[34rem] h-[34rem] rounded-full bg-white/5 blur-3xl"></div>
                <div class="absolute top-32 -right-40 w-[34rem] h-[34rem] rounded-full bg-white/5 blur-3xl"></div>
                <div class="absolute left-1/2 bottom-10 -translate-x-1/2 w-[42rem] h-[42rem] rounded-full bg-[#69238c]/30 blur-3xl"></div>
            </div>

            {{-- Contenido morado --}}
            <div class="relative z-10 min-h-screen flex flex-col">

                {{-- Barra superior --}}
                <header>
                    <div class="max-w-6xl mx-auto px-5 sm:px-8 py-5 flex items-center justify-between">

                        <a href="{{ url('/') }}"
                           class="text-base sm:text-lg font-extrabold tracking-wide text-white/90 hover:text-white transition lowercase">
                            deei
                        </a>

                        <nav class="flex items-center gap-5 sm:gap-10">
                            <a href="{{ url('/') }}"
                               class="text-sm sm:text-base font-extrabold tracking-[0.14em] uppercase text-white/90 hover:text-white transition">
                                Inicio
                            </a>

                            <a href="{{ route('login') }}"
                               class="text-sm sm:text-base font-extrabold tracking-[0.14em] uppercase text-white/90 hover:text-white transition">
                                Iniciar sesión
                            </a>
                        </nav>
                    </div>
                </header>

                {{-- Me interesa --}}
                <main class="flex-1 flex items-center justify-center px-4 pt-4 pb-10 sm:pt-6 sm:pb-12 lg:pt-2 lg:pb-10">
                    <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">

                        {{-- Lado izquierdo --}}
                        <section class="hidden lg:flex flex-col items-center justify-center text-center -translate-y-6">
                            <a href="{{ url('/') }}" class="inline-flex flex-col items-center">
                                <img src="{{ asset('img/deei.png') }}"
                                     alt="Logo DEEI"
                                     class="w-44 h-44 xl:w-52 xl:h-52 object-contain">

                                <span class="sr-only">
                                    DEEI
                                </span>
                            </a>

                            <div class="mt-6 max-w-md">
                                <h1 class="text-3xl xl:text-4xl font-extrabold text-white tracking-tight leading-tight">
                                    Solicita tu acceso
                                </h1>

                                <p class="mt-4 text-sm xl:text-base text-white/80 leading-relaxed">
                                    Llena este formulario para solicitar acceso como estudiante.
                                    Un administrador revisará tu solicitud y, si es aceptada,
                                    recibirás tus credenciales por correo electrónico.
                                </p>
                            </div>

                            <div class="mt-7 grid grid-cols-3 gap-3 max-w-md w-full">
                                <div class="rounded-2xl bg-white/10 border border-white/10 p-4 text-center">
                                    <p class="text-2xl font-black text-white">
                                        1
                                    </p>
                                    <p class="mt-1 text-xs font-semibold text-white/75">
                                        Envías solicitud
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-white/10 border border-white/10 p-4 text-center">
                                    <p class="text-2xl font-black text-white">
                                        2
                                    </p>
                                    <p class="mt-1 text-xs font-semibold text-white/75">
                                        Se revisa
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-white/10 border border-white/10 p-4 text-center">
                                    <p class="text-2xl font-black text-white">
                                        3
                                    </p>
                                    <p class="mt-1 text-xs font-semibold text-white/75">
                                        Recibes acceso
                                    </p>
                                </div>
                            </div>
                        </section>

                        {{-- Tarjeta formulario --}}
                        <section class="w-full max-w-lg mx-auto">
                            <div class="bg-white rounded-[2rem] shadow-2xl shadow-purple-950/20 overflow-hidden border border-white/70">

                                {{-- Encabezado móvil --}}
                                <div class="lg:hidden px-6 pt-6 text-center">
                                    <a href="{{ url('/') }}" class="inline-flex flex-col items-center">
                                        <img src="{{ asset('img/deei.png') }}"
                                             alt="Logo DEEI"
                                             class="w-28 h-28 object-contain">

                                        <span class="sr-only">
                                            DEEI
                                        </span>
                                    </a>

                                    <p class="mt-2 text-sm font-semibold text-gray-500">
                                        Solicita tu acceso
                                    </p>
                                </div>

                                <div class="p-5 sm:p-6">
                                    <div class="mb-5 text-center lg:text-left">
                                        <p class="inline-flex items-center rounded-full bg-[#7b2ca3]/10 px-3 py-1 text-[11px] sm:text-xs font-extrabold uppercase tracking-wide text-[#7b2ca3] mb-3">
                                            Pre-registro
                                        </p>

                                        <h2 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                                            Me interesa
                                        </h2>

                                        <p class="mt-1 text-sm text-gray-500 leading-relaxed">
                                            Completa tus datos correctamente para enviar tu solicitud.
                                        </p>
                                    </div>

                                    @if (session('success'))
                                        <div class="mb-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm font-semibold">
                                            {{ session('success') }}
                                        </div>
                                    @endif

                                    @if (session('error'))
                                        <div class="mb-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm font-semibold">
                                            {{ session('error') }}
                                        </div>
                                    @endif

                                    @if ($errors->any())
                                        <div class="mb-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 px-4 py-3">
                                            <h3 class="font-bold mb-2">
                                                Revisa los siguientes errores:
                                            </h3>

                                            <ul class="list-disc list-inside text-sm space-y-1">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <form action="{{ route('public.pre-register.store') }}" method="POST" class="space-y-3">
                                        @csrf

                                        {{-- Nombre --}}
                                        <div>
                                            <label for="name" class="block text-sm font-bold text-gray-700">
                                                Nombre
                                            </label>

                                            <div class="relative mt-1.5">
                                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                                    <svg class="w-5 h-5 text-[#7b2ca3]/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                    </svg>
                                                </div>

                                                <input type="text"
                                                       name="name"
                                                       id="name"
                                                       value="{{ old('name') }}"
                                                       required
                                                       autofocus
                                                       class="block w-full rounded-2xl border-gray-200 bg-gray-50 pl-12 py-2.5 text-gray-800 placeholder:text-gray-400 focus:border-[#7b2ca3] focus:ring-[#7b2ca3]"
                                                       placeholder="Ingresa tu nombre">
                                            </div>

                                            @error('name')
                                                <p class="text-sm text-red-600 mt-1">
                                                    {{ $message }}
                                                </p>
                                            @enderror
                                        </div>

                                        {{-- Apellidos --}}
                                        <div>
                                            <label for="last_name" class="block text-sm font-bold text-gray-700">
                                                Apellidos
                                            </label>

                                            <div class="relative mt-1.5">
                                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                                    <svg class="w-5 h-5 text-[#7b2ca3]/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m10-4.13a4 4 0 10-8 0 4 4 0 008 0z" />
                                                    </svg>
                                                </div>

                                                <input type="text"
                                                       name="last_name"
                                                       id="last_name"
                                                       value="{{ old('last_name') }}"
                                                       required
                                                       class="block w-full rounded-2xl border-gray-200 bg-gray-50 pl-12 py-2.5 text-gray-800 placeholder:text-gray-400 focus:border-[#7b2ca3] focus:ring-[#7b2ca3]"
                                                       placeholder="Ingresa tus apellidos">
                                            </div>

                                            @error('last_name')
                                                <p class="text-sm text-red-600 mt-1">
                                                    {{ $message }}
                                                </p>
                                            @enderror
                                        </div>

                                        {{-- Domicilio --}}
                                        <div>
                                            <label for="address" class="block text-sm font-bold text-gray-700">
                                                Domicilio
                                            </label>

                                            <div class="relative mt-1.5">
                                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                                    <svg class="w-5 h-5 text-[#7b2ca3]/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m4-8v8m5 0a2 2 0 002-2v-7.5a2 2 0 00-.586-1.414l-7-7a2 2 0 00-2.828 0l-7 7A2 2 0 003 10.5V18a2 2 0 002 2h14z" />
                                                    </svg>
                                                </div>

                                                <input type="text"
                                                       name="address"
                                                       id="address"
                                                       value="{{ old('address') }}"
                                                       required
                                                       class="block w-full rounded-2xl border-gray-200 bg-gray-50 pl-12 py-2.5 text-gray-800 placeholder:text-gray-400 focus:border-[#7b2ca3] focus:ring-[#7b2ca3]"
                                                       placeholder="Calle, número, colonia, ciudad">
                                            </div>

                                            @error('address')
                                                <p class="text-sm text-red-600 mt-1">
                                                    {{ $message }}
                                                </p>
                                            @enderror
                                        </div>

                                        {{-- Teléfono --}}
                                        <div>
                                            <label for="phone" class="block text-sm font-bold text-gray-700">
                                                Teléfono
                                            </label>

                                            <div class="relative mt-1.5">
                                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                                    <svg class="w-5 h-5 text-[#7b2ca3]/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.68l1.5 4.49a1 1 0 01-.5 1.21l-2.26 1.13a11.04 11.04 0 005.52 5.52l1.13-2.26a1 1 0 011.21-.5l4.49 1.5a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.72 21 3 14.28 3 6V5z" />
                                                    </svg>
                                                </div>

                                                <input type="text"
                                                       name="phone"
                                                       id="phone"
                                                       value="{{ old('phone') }}"
                                                       required
                                                       class="block w-full rounded-2xl border-gray-200 bg-gray-50 pl-12 py-2.5 text-gray-800 placeholder:text-gray-400 focus:border-[#7b2ca3] focus:ring-[#7b2ca3]"
                                                       placeholder="Ejemplo: 7711234567">
                                            </div>

                                            @error('phone')
                                                <p class="text-sm text-red-600 mt-1">
                                                    {{ $message }}
                                                </p>
                                            @enderror
                                        </div>

                                        {{-- Correo --}}
                                        <div>
                                            <label for="email" class="block text-sm font-bold text-gray-700">
                                                Correo electrónico
                                            </label>

                                            <div class="relative mt-1.5">
                                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                                    <svg class="w-5 h-5 text-[#7b2ca3]/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M16 12H8m8 0a4 4 0 10-8 0m8 0a4 4 0 01-8 0m13 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </div>

                                                <input type="email"
                                                       name="email"
                                                       id="email"
                                                       value="{{ old('email') }}"
                                                       required
                                                       class="block w-full rounded-2xl border-gray-200 bg-gray-50 pl-12 py-2.5 text-gray-800 placeholder:text-gray-400 focus:border-[#7b2ca3] focus:ring-[#7b2ca3]"
                                                       placeholder="ejemplo@gmail.com">
                                            </div>

                                            <p class="text-xs text-gray-500 mt-1">
                                                Usa un correo real. Ahí recibirás tus credenciales si tu solicitud es aceptada.
                                            </p>

                                            @error('email')
                                                <p class="text-sm text-red-600 mt-1">
                                                    {{ $message }}
                                                </p>
                                            @enderror
                                        </div>

                                        {{-- Mensaje --}}
                                        <div>
                                            <label for="message" class="block text-sm font-bold text-gray-700">
                                                Mensaje adicional
                                                <span class="text-gray-400 font-normal">
                                                    opcional
                                                </span>
                                            </label>

                                            <textarea name="message"
                                                      id="message"
                                                      rows="3"
                                                      class="mt-1.5 block w-full rounded-2xl border-gray-200 bg-gray-50 py-2.5 text-gray-800 placeholder:text-gray-400 focus:border-[#7b2ca3] focus:ring-[#7b2ca3]"
                                                      placeholder="Puedes escribir algún comentario o motivo de interés...">{{ old('message') }}</textarea>

                                            @error('message')
                                                <p class="text-sm text-red-600 mt-1">
                                                    {{ $message }}
                                                </p>
                                            @enderror
                                        </div>

                                        {{-- Botones --}}
                                        <div class="pt-1 space-y-2">
                                            <button type="submit"
                                                    class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 bg-[#7b2ca3] border border-transparent rounded-2xl font-black text-sm text-white uppercase tracking-widest shadow-lg shadow-purple-900/20 hover:bg-[#642286] hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-[#7b2ca3] focus:ring-offset-2 transition">
                                                Enviar solicitud
                                            </button>

                                            <a href="{{ url('/') }}"
                                               class="w-full inline-flex items-center justify-center px-5 py-2.5 rounded-2xl bg-gray-100 text-gray-800 font-bold hover:bg-gray-200 transition">
                                                Volver al inicio
                                            </a>
                                        </div>
                                    </form>

                                    <div class="mt-4 text-center">
                                        <p class="text-sm text-gray-600">
                                            ¿Ya tienes cuenta?
                                            <a href="{{ route('login') }}"
                                               class="font-black text-[#7b2ca3] hover:text-[#642286] transition">
                                                Inicia sesión
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            
                        </section>
                    </div>
                </main>
            </div>
        </div>

        {{-- Footer blanco normal, ya no se encima con el formulario --}}
        {{-- Footer blanco normal, fuera del fondo morado --}}
<footer class="bg-white shadow-[0_-20px_50px_rgba(50,0,80,0.10)]">
    <div class="max-w-6xl mx-auto px-6 py-6 text-center">

        {{-- Iconos de redes sociales --}}
        <div class="flex items-center justify-center gap-4 mb-4">

            {{-- Instagram --}}
            <a href="#"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="Instagram"
               class="w-11 h-11 rounded-full bg-gradient-to-br from-pink-500 via-red-500 to-yellow-400 text-white flex items-center justify-center shadow-md transition hover:-translate-y-1 hover:shadow-lg">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M7.75 2h8.5A5.76 5.76 0 0 1 22 7.75v8.5A5.76 5.76 0 0 1 16.25 22h-8.5A5.76 5.76 0 0 1 2 16.25v-8.5A5.76 5.76 0 0 1 7.75 2Zm0 2A3.75 3.75 0 0 0 4 7.75v8.5A3.75 3.75 0 0 0 7.75 20h8.5A3.75 3.75 0 0 0 20 16.25v-8.5A3.75 3.75 0 0 0 16.25 4h-8.5Zm8.75 2.25a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"/>
                </svg>
            </a>

            {{-- Facebook --}}
            <a href="#"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="Facebook"
               class="w-11 h-11 rounded-full bg-[#1877f2] text-white flex items-center justify-center shadow-md transition hover:-translate-y-1 hover:shadow-lg">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M22 12.06C22 6.48 17.52 2 11.94 2S2 6.48 2 12.06c0 5.02 3.66 9.19 8.44 9.94v-7.03H7.9v-2.91h2.54V9.84c0-2.51 1.49-3.9 3.77-3.9 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.9h2.78l-.44 2.91h-2.34V22C18.34 21.25 22 17.08 22 12.06Z"/>
                </svg>
            </a>

            {{-- TikTok --}}
            <a href="#"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="TikTok"
               class="w-11 h-11 rounded-full bg-black text-white flex items-center justify-center shadow-md transition hover:-translate-y-1 hover:shadow-lg">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M16.6 5.82a5.5 5.5 0 0 0 3.17 1.01v3.09a8.53 8.53 0 0 1-4.95-1.59v6.95A6.72 6.72 0 1 1 8.1 8.56c.35 0 .69.03 1.02.08v3.18a3.55 3.55 0 1 0 2.55 3.4V2h3.16a5.5 5.5 0 0 0 1.77 3.82Z"/>
                </svg>
            </a>
        </div>

        <p class="text-xs font-medium text-gray-400">
            © {{ date('Y') }} DEEI. Todos los derechos reservados.
        </p>
    </div>
</footer>
    </body>
</html>