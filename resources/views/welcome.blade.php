@php
    $dashboardRoute = 'dashboard';

    if (auth()->check()) {
        if (auth()->user()->isAdmin()) {
            $dashboardRoute = 'admin.dashboard';
        } elseif (auth()->user()->isTeacher()) {
            $dashboardRoute = 'teacher.dashboard';
        } elseif (auth()->user()->isStudent()) {
            $dashboardRoute = 'student.dashboard';
        }
    }
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>DEEI</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased bg-white">

        {{-- Sección morada principal --}}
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

                        {{-- Logo texto --}}
                        <a href="{{ url('/') }}"
                           class="text-base sm:text-lg font-extrabold tracking-wide text-white/90 hover:text-white transition lowercase">
                            deei
                        </a>

                        {{-- Menú superior --}}
                        <nav class="flex items-center gap-5 sm:gap-10">
                            @auth
                                <a href="{{ route($dashboardRoute) }}"
                                   class="text-sm sm:text-base font-extrabold tracking-[0.14em] uppercase text-white/90 hover:text-white transition">
                                    Ir al panel
                                </a>
                            @else
                                <a href="{{ route('login') }}"
                                   class="text-sm sm:text-base font-extrabold tracking-[0.14em] uppercase text-white/90 hover:text-white transition">
                                    Iniciar sesión
                                </a>

                                <a href="{{ route('public.pre-register.create') }}"
                                   class="text-sm sm:text-base font-extrabold tracking-[0.14em] uppercase text-white/90 hover:text-white transition">
                                    Me interesa
                                </a>
                            @endauth
                        </nav>
                    </div>
                </header>

                {{-- Logo principal --}}
                <main class="flex-1 flex items-center justify-center px-6">
                    <div class="text-center -mt-16 sm:-mt-24">
                        <img src="{{ asset('img/deei.png') }}"
                             alt="Logo DEEI"
                             class="mx-auto w-44 h-44 sm:w-60 sm:h-60 object-contain">

                        <h1 class="sr-only">
                            DEEI
                        </h1>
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