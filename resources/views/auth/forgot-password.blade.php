<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Recuperar contraseña | {{ config('app.name', 'DEEI V3') }}</title>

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
                <div class="absolute left-1/2 bottom-10 -translate-x-1/2 w-[42rem] h-[42rem] rounded-full bg-[#4B1F69]/30 blur-3xl"></div>
            </div>

            {{-- Patrón decorativo --}}
            <div class="absolute inset-0 opacity-20 pointer-events-none"
                 style="background-image: radial-gradient(circle at 18px 18px, rgba(255,255,255,0.35) 2px, transparent 0); background-size: 34px 34px;">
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

                            <a href="{{ route('public.pre-register.create') }}"
                               class="hidden sm:inline text-sm sm:text-base font-extrabold tracking-[0.14em] uppercase text-white/90 hover:text-white transition">
                                Me interesa
                            </a>
                        </nav>
                    </div>
                </header>

                {{-- Recuperar contraseña --}}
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
                                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                    </svg>

                                    Recuperar acceso
                                </div>

                                <h1 class="text-3xl xl:text-4xl font-extrabold text-white tracking-tight leading-tight">
                                    Restablece tu contraseña
                                </h1>

                                <p class="mt-4 text-sm xl:text-base text-white/80 leading-relaxed">
                                    Ingresa tu correo electrónico y te enviaremos un enlace para crear una nueva contraseña de acceso a DEEI V3.
                                </p>
                            </div>
                        </section>

                        {{-- Tarjeta recuperar contraseña --}}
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
                                        Recuperar acceso
                                    </p>
                                </div>

                                <div class="p-6 sm:p-8">
                                    <div class="mb-7 text-center lg:text-left">
                                        <p class="inline-flex items-center rounded-full bg-[#7b2ca3]/10 px-3 py-1 text-[11px] sm:text-xs font-extrabold uppercase tracking-wide text-[#7b2ca3] mb-4">
                                            Recuperación de contraseña
                                        </p>

                                        <h2 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                                            ¿Olvidaste tu contraseña?
                                        </h2>

                                        <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                                            Escribe tu correo electrónico y recibirás un enlace para crear una nueva contraseña.
                                        </p>
                                    </div>

                                    {{-- Mensaje inmediato al dar clic --}}
                                    <div id="sending-message"
                                         class="hidden mb-5 rounded-2xl bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3">
                                        <div class="flex items-start gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                                            stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor"
                                                          d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                                </svg>
                                            </div>

                                            <div>
                                                <p class="text-sm font-black">
                                                    Enviando enlace...
                                                </p>

                                                <p class="text-sm leading-relaxed mt-1">
                                                    Espera un momento mientras procesamos tu solicitud.
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Mensaje de éxito --}}
                                    @if (session('status'))
                                        <div class="mb-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3">
                                            <div class="flex items-start gap-3">
                                                <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </div>

                                                <div>
                                                    <p class="text-sm font-black">
                                                        Correo enviado
                                                    </p>

                                                    <p class="text-sm font-bold leading-relaxed mt-1">
                                                        {{ session('status') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Mensaje de error --}}
                                    @if (session('error'))
                                        <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3">
                                            <div class="flex items-start gap-3">
                                                <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M12 9v2m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                                    </svg>
                                                </div>

                                                <div>
                                                    <p class="text-sm font-black">
                                                        No se pudo enviar
                                                    </p>

                                                    <p class="text-sm font-bold leading-relaxed mt-1">
                                                        {{ session('error') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Errores de validación --}}
                                    @if ($errors->any())
                                        <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3">
                                            <div class="flex items-start gap-3">
                                                <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M12 9v2m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                                    </svg>
                                                </div>

                                                <div>
                                                    <p class="text-sm font-black mb-1">
                                                        Revisa los siguientes errores:
                                                    </p>

                                                    <ul class="list-disc list-inside text-sm space-y-1">
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Mensaje de espera para reenviar --}}
                                    <div id="cooldown-message"
                                         class="hidden mb-5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3">
                                        <div class="flex items-start gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>

                                            <div>
                                                <p class="text-sm font-black">
                                                    Espera antes de reenviar
                                                </p>

                                                <p class="text-sm font-bold leading-relaxed mt-1">
                                                    Ya solicitaste un correo de recuperación. Podrás enviar otro en
                                                    <span id="cooldown-timer">02:00</span>.
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <form id="forgot-password-form"
                                          method="POST"
                                          action="{{ route('password.email') }}"
                                          class="space-y-5">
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
                                                              :value="session('clear_email') ? '' : old('email')"
                                                              required
                                                              autofocus
                                                              autocomplete="username"
                                                              placeholder="ejemplo@correo.com" />
                                            </div>

                                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                        </div>

                                        {{-- Botón --}}
                                        <button id="submit-button"
                                                type="submit"
                                                class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 bg-[#7b2ca3] border border-transparent rounded-2xl font-black text-sm text-white uppercase tracking-widest shadow-lg shadow-purple-900/20 hover:bg-[#642286] hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-[#7b2ca3] focus:ring-offset-2 transition disabled:opacity-70 disabled:cursor-not-allowed disabled:hover:translate-y-0">
                                            <svg id="button-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-18 8h18a2 2 0 002-2V6a2 2 0 00-2-2H3a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                            </svg>

                                            <svg id="button-spinner" class="hidden w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                        stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor"
                                                      d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                            </svg>

                                            <span id="submit-button-text">
                                                Enviar enlace
                                            </span>
                                        </button>
                                    </form>

                                    {{-- Volver / Me interesa --}}
                                    <div class="mt-7 rounded-2xl bg-gray-50 border border-gray-100 p-4 text-center">
                                        <p class="text-sm text-gray-600">
                                            ¿Recordaste tu contraseña?
                                        </p>

                                        <a href="{{ route('login') }}"
                                           class="mt-2 inline-flex items-center justify-center text-sm font-black text-[#7b2ca3] hover:text-[#642286] transition">
                                            Iniciar sesión
                                        </a>
                                    </div>

                                    <div class="mt-5 text-center">
                                        <a href="{{ route('public.pre-register.create') }}"
                                           class="inline-flex items-center justify-center text-sm font-bold text-gray-500 hover:text-[#7b2ca3] transition">
                                            Solicitar acceso en “Me interesa”
                                        </a>
                                    </div>
                                </div>
                            </div>

                           
                        </section>
                    </div>
                </main>
            </div>
        </div>

        {{-- Footer con redes sociales, sin bloque blanco de logo --}}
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

        {{-- Script para mostrar mensaje, limpiar correo y bloquear reenvío --}}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const form = document.getElementById('forgot-password-form');
                const emailInput = document.getElementById('email');

                const sendingMessage = document.getElementById('sending-message');
                const cooldownMessage = document.getElementById('cooldown-message');
                const cooldownTimer = document.getElementById('cooldown-timer');

                const submitButton = document.getElementById('submit-button');
                const submitButtonText = document.getElementById('submit-button-text');
                const buttonIcon = document.getElementById('button-icon');
                const buttonSpinner = document.getElementById('button-spinner');

                const cooldownSecondsFromServer = Number('{{ session('cooldown_seconds', 0) }}');
                const cooldownKey = 'deei_password_reset_cooldown_until';

                function formatTime(seconds) {
                    const minutes = Math.floor(seconds / 60);
                    const remainingSeconds = seconds % 60;

                    return String(minutes).padStart(2, '0') + ':' + String(remainingSeconds).padStart(2, '0');
                }

                function disableButton() {
                    if (submitButton) {
                        submitButton.disabled = true;
                    }

                    if (submitButtonText) {
                        submitButtonText.textContent = 'Espera para reenviar';
                    }

                    if (buttonIcon) {
                        buttonIcon.classList.remove('hidden');
                    }

                    if (buttonSpinner) {
                        buttonSpinner.classList.add('hidden');
                    }
                }

                function enableButton() {
                    if (submitButton) {
                        submitButton.disabled = false;
                    }

                    if (submitButtonText) {
                        submitButtonText.textContent = 'Enviar enlace';
                    }

                    if (buttonIcon) {
                        buttonIcon.classList.remove('hidden');
                    }

                    if (buttonSpinner) {
                        buttonSpinner.classList.add('hidden');
                    }

                    if (cooldownMessage) {
                        cooldownMessage.classList.add('hidden');
                    }

                    localStorage.removeItem(cooldownKey);
                }

                function startCooldown(seconds) {
                    const until = Date.now() + (seconds * 1000);
                    localStorage.setItem(cooldownKey, String(until));
                    runCooldown();
                }

                function runCooldown() {
                    const until = Number(localStorage.getItem(cooldownKey));

                    if (!until) {
                        enableButton();
                        return;
                    }

                    const interval = setInterval(function () {
                        const secondsLeft = Math.ceil((until - Date.now()) / 1000);

                        if (secondsLeft <= 0) {
                            clearInterval(interval);
                            enableButton();
                            return;
                        }

                        if (cooldownMessage) {
                            cooldownMessage.classList.remove('hidden');
                        }

                        if (cooldownTimer) {
                            cooldownTimer.textContent = formatTime(secondsLeft);
                        }

                        disableButton();
                    }, 250);
                }

                if (cooldownSecondsFromServer > 0) {
                    startCooldown(cooldownSecondsFromServer);
                } else {
                    runCooldown();
                }

                if (form) {
                    form.addEventListener('submit', function () {
                        if (!form.checkValidity()) {
                            return;
                        }

                        if (sendingMessage) {
                            sendingMessage.classList.remove('hidden');
                        }

                        if (submitButton) {
                            submitButton.disabled = true;
                        }

                        if (submitButtonText) {
                            submitButtonText.textContent = 'Enviando enlace...';
                        }

                        if (buttonIcon) {
                            buttonIcon.classList.add('hidden');
                        }

                        if (buttonSpinner) {
                            buttonSpinner.classList.remove('hidden');
                        }
                    });
                }

                @if (session('clear_email'))
                    if (emailInput) {
                        emailInput.value = '';
                    }
                @endif
            });
        </script>
    </body>
</html>