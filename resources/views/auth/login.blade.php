<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Iniciar sesión | DEEI</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased bg-white">

        {{-- Sección morada principal --}}
        <div class="min-h-screen bg-[#692C93] relative overflow-x-hidden">

            {{-- Fondo morado completo --}}
            <div class="absolute inset-0 bg-[#7692C93]"></div>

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

                            <a href="{{ route('public.pre-register.create') }}"
                               class="text-sm sm:text-base font-extrabold tracking-[0.14em] uppercase text-white/90 hover:text-white transition">
                                Me interesa
                            </a>
                        </nav>
                    </div>
                </header>

                {{-- Login --}}
                <main class="flex-1 flex items-center justify-center px-4 pt-8 pb-10 sm:pt-10 sm:pb-12 lg:pt-6 lg:pb-10">
                    <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">

                        {{-- Lado izquierdo --}}
                        <section class="hidden lg:flex flex-col items-center justify-center text-center -translate-y-6">
                            <a href="{{ url('/') }}" class="inline-flex flex-col items-center">
                                <img src="{{ asset('img/deei.png') }}"
                                     alt="Logo DEEI"
                                     class="w-52 h-52 xl:w-56 xl:h-56 object-contain">

                                <span class="sr-only">
                                    DEEI
                                </span>
                            </a>

                            <div class="mt-7 max-w-md">
                                <h1 class="text-3xl xl:text-4xl font-extrabold text-white tracking-tight leading-tight">
                                    Bienvenido de nuevo
                                </h1>

                                <p class="mt-4 text-sm xl:text-base text-white/80 leading-relaxed">
                                    Accede a tu cuenta para continuar con tus cursos, lecciones,
                                    foros, resultados y avances dentro de la plataforma.
                                </p>
                            </div>
                        </section>

                        {{-- Tarjeta login --}}
                        <section class="w-full max-w-md mx-auto">
                            <div class="bg-white rounded-[2rem] shadow-2xl shadow-purple-950/20 overflow-hidden border border-white/70">

                                {{-- Encabezado móvil --}}
                                <div class="lg:hidden px-8 pt-8 text-center">
                                    <a href="{{ url('/') }}" class="inline-flex flex-col items-center">
                                        <img src="{{ asset('img/deei.png') }}"
                                             alt="Logo DEEI"
                                             class="w-32 h-32 object-contain">

                                        <span class="sr-only">
                                            DEEI
                                        </span>
                                    </a>

                                    <p class="mt-3 text-sm font-semibold text-gray-500">
                                        Bienvenido de nuevo
                                    </p>
                                </div>

                                <div class="p-6 sm:p-8">
                                    <div class="mb-7 text-center lg:text-left">
                                        <p class="inline-flex items-center rounded-full bg-[#7b2ca3]/10 px-3 py-1 text-[11px] sm:text-xs font-extrabold uppercase tracking-wide text-[#7b2ca3] mb-4">
                                            Acceso a la plataforma
                                        </p>

                                        <h2 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                                            Iniciar sesión
                                        </h2>

                                        <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                                            Ingresa tus datos para acceder a tu cuenta.
                                        </p>
                                    </div>

                                    {{-- Estado de sesión --}}
                                    <x-auth-session-status class="mb-4" :status="session('status')" />

                                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                                        @csrf

                                        {{-- Correo --}}
                                        <div>
                                            <x-input-label for="email" value="Correo electrónico" class="text-gray-700 font-bold" />

                                            <div class="relative mt-2">
                                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                                    <svg class="w-5 h-5 text-[#7b2ca3]/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M16 12H8m8 0a4 4 0 10-8 0m8 0a4 4 0 01-8 0m13 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </div>

                                                <x-text-input id="email"
                                                              class="block w-full rounded-2xl border-gray-200 bg-gray-50 pl-12 py-3 text-gray-800 placeholder:text-gray-400 focus:border-[#7b2ca3] focus:ring-[#7b2ca3]"
                                                              type="email"
                                                              name="email"
                                                              :value="old('email')"
                                                              required
                                                              autofocus
                                                              autocomplete="username"
                                                              placeholder="ejemplo@correo.com" />
                                            </div>

                                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                        </div>

                                        {{-- Contraseña --}}
                                        <div>
                                            <x-input-label for="password" value="Contraseña" class="text-gray-700 font-bold" />

                                            <div class="relative mt-2">
                                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                                    <svg class="w-5 h-5 text-[#7b2ca3]/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                    </svg>
                                                </div>

                                                <x-text-input id="password"
                                                              class="block w-full rounded-2xl border-gray-200 bg-gray-50 pl-12 py-3 text-gray-800 placeholder:text-gray-400 focus:border-[#7b2ca3] focus:ring-[#7b2ca3]"
                                                              type="password"
                                                              name="password"
                                                              required
                                                              autocomplete="current-password"
                                                              placeholder="Ingresa tu contraseña" />
                                            </div>

                                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                        </div>

                                        {{-- Recordarme --}}
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                                                <input id="remember_me"
                                                       type="checkbox"
                                                       class="rounded border-gray-300 text-[#7b2ca3] shadow-sm focus:ring-[#7b2ca3]"
                                                       name="remember">

                                                <span class="ms-2 text-sm font-semibold text-gray-600">
                                                    Recordarme
                                                </span>
                                            </label>

                                            @if (Route::has('password.request'))
                                                <a class="text-sm font-bold text-[#7b2ca3] hover:text-[#642286] transition"
                                                   href="{{ route('password.request') }}">
                                                    ¿Olvidaste tu contraseña?
                                                </a>
                                            @endif
                                        </div>

                                        {{-- Botón --}}
                                        <button type="submit"
                                                class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 bg-[#7b2ca3] border border-transparent rounded-2xl font-black text-sm text-white uppercase tracking-widest shadow-lg shadow-purple-900/20 hover:bg-[#642286] hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-[#7b2ca3] focus:ring-offset-2 transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h7a2 2 0 012 2v1" />
                                            </svg>
                                            Entrar
                                        </button>
                                    </form>

                                    {{-- Registro / Me interesa --}}
                                    <div class="mt-7 rounded-2xl bg-gray-50 border border-gray-100 p-4 text-center">
                                        <p class="text-sm text-gray-600">
                                            ¿Aún no tienes cuenta?
                                        </p>

                                        <a href="{{ route('public.pre-register.create') }}"
                                           class="mt-2 inline-flex items-center justify-center text-sm font-black text-[#7b2ca3] hover:text-[#642286] transition">
                                            Solicitar acceso en “Me interesa”
                                        </a>
                                    </div>

                                    {{-- Volver --}}
                                    <div class="mt-6 text-center">
                                        <a href="{{ url('/') }}"
                                           class="inline-flex items-center justify-center text-sm font-bold text-gray-500 hover:text-[#7b2ca3] transition">
                                            Volver al inicio
                                        </a>
                                    </div>
                                </div>
                            </div>

                            
                        </section>
                    </div>
                </main>
            </div>
        </div>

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