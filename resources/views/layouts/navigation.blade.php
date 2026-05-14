@php
    $unreadNotificationsCount = auth()->check()
        ? auth()->user()->unreadAppNotifications()->count()
        : 0;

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

    $user = Auth::user();
    $userName = $user?->fullName() ?: $user?->name;
    $userInitial = strtoupper(substr($user?->name ?? 'U', 0, 1));
@endphp

<nav x-data="{ open: false }"
     class="sticky top-0 z-50 border-b border-white/10 bg-[#692C93] shadow-[0_14px_35px_rgba(45,15,75,0.25)]">

    {{-- Barra principal --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between min-h-20">

            {{-- Lado izquierdo --}}
            <div class="flex items-center">

                {{-- Logo --}}
                <div class="shrink-0 flex items-center">
                    <a href="{{ route($dashboardRoute) }}"
                       class="group flex items-center gap-3 rounded-2xl px-2 py-2 transition hover:bg-white/10">

                        <div class="h-14 w-20 sm:w-24 rounded-2xl bg-white flex items-center justify-center p-2 shadow-lg shadow-black/10 ring-1 ring-white/30 overflow-hidden">
                            <img src="{{ asset('img/deei.png') }}"
                                 alt="Logo DEEI"
                                 class="w-full h-full object-contain">
                        </div>

                        <div class="hidden sm:block">
                            <p class="text-xl font-black text-white leading-tight tracking-tight">
                                DEEI
                            </p>

                            <p class="text-sm font-bold text-white/75 leading-tight">
                                Plataforma educativa
                            </p>
                        </div>
                    </a>
                </div>

                {{-- Enlaces escritorio --}}
                <div class="hidden sm:flex sm:items-center sm:ms-8 gap-3">

                    <a href="{{ route($dashboardRoute) }}"
                       class="inline-flex items-center px-5 py-3 rounded-2xl text-base font-extrabold transition
                              {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('teacher.dashboard') || request()->routeIs('student.dashboard')
                                    ? 'bg-white text-[#692C93] shadow-lg shadow-black/10'
                                    : 'text-white/85 hover:text-white hover:bg-white/10' }}">

                        <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m4-8v8m5 0a2 2 0 002-2v-7.5a2 2 0 00-.586-1.414l-7-7a2 2 0 00-2.828 0l-7 7A2 2 0 003 10.5V18a2 2 0 002 2h14z" />
                        </svg>

                        Panel
                    </a>

                    <a href="{{ route('notifications.index') }}"
                       class="relative inline-flex items-center px-5 py-3 rounded-2xl text-base font-extrabold transition
                              {{ request()->routeIs('notifications.*')
                                    ? 'bg-white text-[#692C93] shadow-lg shadow-black/10'
                                    : 'text-white/85 hover:text-white hover:bg-white/10' }}">

                        <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0m6 0H9" />
                        </svg>

                        Notificaciones

                        <span class="ms-2 inline-flex items-center justify-center min-w-[1.6rem] h-6 px-2 rounded-full text-xs font-black
                            {{ $unreadNotificationsCount > 0 ? 'bg-rose-500 text-white shadow-sm shadow-rose-900/30' : 'bg-white/20 text-white' }}">
                            {{ $unreadNotificationsCount }}
                        </span>
                    </a>
                </div>
            </div>

            {{-- Lado derecho escritorio --}}
            <div class="hidden sm:flex sm:items-center gap-3">

               

                {{-- Dropdown usuario --}}
                <x-dropdown align="right" width="64">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-3 px-4 py-2.5 border border-white/20 text-base font-extrabold rounded-2xl text-white bg-white/10 hover:bg-white hover:text-[#692C93] focus:outline-none transition shadow-sm hover:shadow-lg">

                            @if ($user?->image)
                                <img src="{{ asset('storage/' . $user->image) }}"
                                     alt="Foto de {{ $user->name }}"
                                     class="w-10 h-10 rounded-full object-cover border-2 border-white shadow-sm">
                            @else
                                <div class="w-10 h-10 rounded-full bg-white text-[#692C93] flex items-center justify-center font-black text-base shadow-sm">
                                    {{ $userInitial }}
                                </div>
                            @endif

                            <div class="hidden lg:block text-left">
                                <p class="text-base leading-tight font-black">
                                    {{ $user?->name }}
                                </p>

                                <p class="text-sm leading-tight font-bold opacity-80">
                                    {{ $user?->role?->name ?? 'Sin rol' }}
                                </p>
                            </div>

                            <svg class="fill-current h-5 w-5"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">

                        {{-- Encabezado del dropdown --}}
                        <div class="px-4 py-4 border-b border-[#E8D8F2] bg-gradient-to-br from-[#F6F0FB] to-white">
                            <div class="flex items-center gap-3">

                                @if ($user?->image)
                                    <img src="{{ asset('storage/' . $user->image) }}"
                                         alt="Foto de {{ $user->name }}"
                                         class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-sm">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-[#692C93] text-white flex items-center justify-center font-black shadow-sm">
                                        {{ $userInitial }}
                                    </div>
                                @endif

                                <div class="min-w-0">
                                    <p class="text-base font-black text-gray-900 truncate">
                                        {{ $userName }}
                                    </p>

                                    <p class="text-sm text-gray-500 truncate">
                                        {{ $user?->email }}
                                    </p>

                                    <p class="mt-1 inline-flex items-center rounded-full bg-[#F1E3FA] px-2 py-0.5 text-xs font-bold text-[#692C93]">
                                        {{ $user?->role?->name ?? 'Sin rol' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <x-dropdown-link :href="route($dashboardRoute)">
                            <span class="inline-flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m4-8v8m5 0a2 2 0 002-2v-7.5a2 2 0 00-.586-1.414l-7-7a2 2 0 00-2.828 0l-7 7A2 2 0 003 10.5V18a2 2 0 002 2h14z" />
                                </svg>

                                Panel principal
                            </span>
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('notifications.index')">
                            <span class="inline-flex items-center justify-between w-full">
                                <span class="inline-flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0m6 0H9" />
                                    </svg>

                                    Notificaciones
                                </span>

                                <span class="ms-2 inline-flex items-center justify-center min-w-[1.25rem] h-5 px-1 rounded-full text-xs font-black
                                    {{ $unreadNotificationsCount > 0 ? 'bg-rose-600 text-white' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $unreadNotificationsCount }}
                                </span>
                            </span>
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('profile.edit')">
                            <span class="inline-flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>

                                Mi perfil
                            </span>
                        </x-dropdown-link>

                        <div class="border-t border-[#E8D8F2] my-1"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                <span class="inline-flex items-center gap-2 text-rose-700 font-semibold">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M17 16l4-4m0 0l-4-4m4 4H9m4 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
                                    </svg>

                                    Cerrar sesión
                                </span>
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- Botones móvil --}}
            <div class="-me-2 flex items-center sm:hidden">

                <a href="{{ route('notifications.index') }}"
                   class="relative inline-flex items-center justify-center p-2 me-2 rounded-2xl text-white hover:bg-white/10 transition">

                    <svg class="h-7 w-7 {{ $unreadNotificationsCount > 0 ? 'text-rose-200' : 'text-white' }}"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0m6 0H9" />
                    </svg>

                    <span class="absolute -top-1 -right-1 inline-flex items-center justify-center min-w-[1.25rem] h-5 px-1 rounded-full text-[11px] font-black ring-2 ring-[#692C93]
                        {{ $unreadNotificationsCount > 0 ? 'bg-rose-500 text-white' : 'bg-white/25 text-white' }}">
                        {{ $unreadNotificationsCount }}
                    </span>
                </a>

                <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-2xl text-white hover:bg-white/10 focus:outline-none transition">

                    <svg class="h-7 w-7" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }"
                              class="inline-flex"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />

                        <path :class="{'hidden': ! open, 'inline-flex': open }"
                              class="hidden"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Menú responsive --}}
    <div :class="{'block': open, 'hidden': ! open}"
         class="hidden sm:hidden border-t border-white/10 bg-[#692C93] shadow-lg">

        <div class="px-4 pt-3 pb-3 space-y-2">

            <a href="{{ route($dashboardRoute) }}"
               class="flex items-center gap-3 rounded-2xl px-4 py-3 text-base font-bold transition
                      {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('teacher.dashboard') || request()->routeIs('student.dashboard')
                            ? 'bg-white text-[#692C93]'
                            : 'text-white hover:bg-white/10' }}">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m4-8v8m5 0a2 2 0 002-2v-7.5a2 2 0 00-.586-1.414l-7-7a2 2 0 00-2.828 0l-7 7A2 2 0 003 10.5V18a2 2 0 002 2h14z" />
                </svg>

                Panel principal
            </a>

            <a href="{{ route('notifications.index') }}"
               class="flex items-center justify-between rounded-2xl px-4 py-3 text-base font-bold transition
                      {{ request()->routeIs('notifications.*')
                            ? 'bg-white text-[#692C93]'
                            : 'text-white hover:bg-white/10' }}">

                <span class="inline-flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0m6 0H9" />
                    </svg>

                    Notificaciones
                </span>

                <span class="inline-flex items-center justify-center min-w-[1.5rem] h-6 px-2 rounded-full text-xs font-black
                    {{ $unreadNotificationsCount > 0 ? 'bg-rose-500 text-white' : 'bg-white/25 text-white' }}">
                    {{ $unreadNotificationsCount }}
                </span>
            </a>
        </div>

        {{-- Usuario responsive --}}
        <div class="pt-4 pb-3 border-t border-white/10 bg-[#57247A]">
            <div class="px-4 flex items-center gap-3">

                @if ($user?->image)
                    <img src="{{ asset('storage/' . $user->image) }}"
                         alt="Foto de {{ $user->name }}"
                         class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-sm">
                @else
                    <div class="w-12 h-12 rounded-full bg-white text-[#692C93] flex items-center justify-center font-black shadow-sm">
                        {{ $userInitial }}
                    </div>
                @endif

                <div class="min-w-0">
                    <div class="font-black text-lg text-white truncate">
                        {{ $userName }}
                    </div>

                    <div class="font-medium text-sm text-white/70 truncate">
                        {{ $user?->email }}
                    </div>

                    <div class="mt-1 inline-flex items-center rounded-full bg-white/15 px-2 py-0.5 text-xs font-bold text-white">
                        {{ $user?->role?->name ?? 'Sin rol' }}
                    </div>
                </div>
            </div>

            <div class="mt-4 space-y-2 px-4">

                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-3 rounded-2xl px-4 py-3 text-base font-bold text-white hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>

                    Mi perfil
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); this.closest('form').submit();"
                       class="flex items-center gap-3 rounded-2xl px-4 py-3 text-base font-bold text-rose-100 hover:bg-white/10 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M17 16l4-4m0 0l-4-4m4 4H9m4 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
                        </svg>

                        Cerrar sesión
                    </a>
                </form>
            </div>
        </div>
    </div>
</nav>