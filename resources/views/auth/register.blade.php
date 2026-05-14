<x-guest-layout>
    <div class="min-h-screen bg-gray-950 flex items-center justify-center px-4 py-10 relative overflow-hidden">

        {{-- Fondo decorativo --}}
        <div class="absolute inset-0">
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-indigo-600 rounded-full blur-3xl opacity-30"></div>
            <div class="absolute top-40 -right-32 w-96 h-96 bg-purple-600 rounded-full blur-3xl opacity-25"></div>
            <div class="absolute bottom-0 left-1/3 w-96 h-96 bg-blue-600 rounded-full blur-3xl opacity-20"></div>
        </div>

        <div class="relative z-10 w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">

            {{-- Lado izquierdo --}}
            <div class="hidden lg:block text-white">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3 mb-8">
                    <div class="w-14 h-14 rounded-2xl bg-white text-indigo-700 flex items-center justify-center font-extrabold text-2xl shadow-lg">
                        D
                    </div>

                    <div>
                        <p class="text-2xl font-extrabold leading-tight">
                            DEEI V3
                        </p>
                        <p class="text-sm text-gray-300 leading-tight">
                            Plataforma educativa
                        </p>
                    </div>
                </a>

                <h1 class="text-5xl font-extrabold leading-tight">
                    Crea tu cuenta
                </h1>

                <p class="mt-5 text-lg text-gray-300 leading-relaxed max-w-xl">
                    Regístrate en DEEI V3 para acceder a cursos, foros, avances,
                    resultados y notificaciones según tu rol dentro de la plataforma.
                </p>

                <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-2xl">
                    <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                        <p class="text-2xl font-extrabold">Aprende</p>
                        <p class="text-sm text-gray-300 mt-1">
                            Cursos y lecciones
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                        <p class="text-2xl font-extrabold">Participa</p>
                        <p class="text-sm text-gray-300 mt-1">
                            Foros educativos
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                        <p class="text-2xl font-extrabold">Avanza</p>
                        <p class="text-sm text-gray-300 mt-1">
                            Seguimiento claro
                        </p>
                    </div>
                </div>
            </div>

            {{-- Tarjeta registro --}}
            <div class="w-full max-w-md mx-auto">
                <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

                    {{-- Encabezado móvil --}}
                    <div class="lg:hidden px-8 pt-8 text-center">
                        <a href="{{ url('/') }}" class="inline-flex flex-col items-center">
                            <div class="w-16 h-16 rounded-2xl bg-indigo-600 text-white flex items-center justify-center font-extrabold text-2xl shadow-lg">
                                D
                            </div>

                            <p class="mt-3 text-2xl font-extrabold text-gray-900">
                                DEEI V3
                            </p>

                            <p class="text-sm text-gray-500">
                                Plataforma educativa
                            </p>
                        </a>
                    </div>

                    <div class="p-8">
                        <div class="mb-6">
                            <h2 class="text-2xl font-extrabold text-gray-900">
                                Registrarse
                            </h2>

                            <p class="mt-2 text-sm text-gray-500">
                                Completa tus datos para crear una cuenta.
                            </p>
                        </div>

                        <form method="POST" action="{{ route('register') }}" class="space-y-5">
                            @csrf

                            {{-- Nombre --}}
                            <div>
                                <x-input-label for="name" value="Nombre" class="text-gray-700 font-semibold" />

                                <x-text-input id="name"
                                              class="block mt-2 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                              type="text"
                                              name="name"
                                              :value="old('name')"
                                              required
                                              autofocus
                                              autocomplete="name"
                                              placeholder="Ingresa tu nombre" />

                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            {{-- Correo --}}
                            <div>
                                <x-input-label for="email" value="Correo electrónico" class="text-gray-700 font-semibold" />

                                <x-text-input id="email"
                                              class="block mt-2 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                              type="email"
                                              name="email"
                                              :value="old('email')"
                                              required
                                              autocomplete="username"
                                              placeholder="ejemplo@correo.com" />

                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            {{-- Contraseña --}}
                            <div>
                                <x-input-label for="password" value="Contraseña" class="text-gray-700 font-semibold" />

                                <x-text-input id="password"
                                              class="block mt-2 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                              type="password"
                                              name="password"
                                              required
                                              autocomplete="new-password"
                                              placeholder="Crea una contraseña" />

                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            {{-- Confirmar contraseña --}}
                            <div>
                                <x-input-label for="password_confirmation" value="Confirmar contraseña" class="text-gray-700 font-semibold" />

                                <x-text-input id="password_confirmation"
                                              class="block mt-2 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                              type="password"
                                              name="password_confirmation"
                                              required
                                              autocomplete="new-password"
                                              placeholder="Repite tu contraseña" />

                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            </div>

                            {{-- Botón --}}
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center px-5 py-3 bg-gray-900 border border-transparent rounded-2xl font-extrabold text-sm text-white uppercase tracking-widest hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                                Crear cuenta
                            </button>
                        </form>

                        {{-- Login --}}
                        <div class="mt-6 text-center">
                            <p class="text-sm text-gray-600">
                                ¿Ya tienes una cuenta?
                                <a href="{{ route('login') }}"
                                   class="font-bold text-indigo-600 hover:text-indigo-800 transition">
                                    Inicia sesión aquí
                                </a>
                            </p>
                        </div>

                        {{-- Volver --}}
                        <div class="mt-6 text-center">
                            <a href="{{ url('/') }}"
                               class="text-sm font-semibold text-gray-500 hover:text-gray-800 transition">
                                Volver al inicio
                            </a>
                        </div>
                    </div>
                </div>

                <p class="mt-6 text-center text-sm text-gray-400">
                    © {{ date('Y') }} DEEI V3. Todos los derechos reservados.
                </p>
            </div>

        </div>
    </div>
</x-guest-layout>