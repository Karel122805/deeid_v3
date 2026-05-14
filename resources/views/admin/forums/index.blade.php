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

                @php
                    $forumsCollection = $forums->getCollection();

                    $activeCount = $forumsCollection->where('active', true)->count();
                    $inactiveCount = $forumsCollection->where('active', false)->count();
                    $commentsCount = $forumsCollection->sum(function ($forum) {
                        return $forum->comments->count();
                    });
                @endphp

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17 8h2a2 2 0 012 2v8a2 2 0 01-2 2h-7l-4 4v-4H5a2 2 0 01-2-2v-8a2 2 0 012-2h2m2-6h8a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4v-4H9a2 2 0 01-2-2V4a2 2 0 012-2z" />
                        </svg>

                        Foros
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Administración de foros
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
                                        Lista de foros
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Consulta los foros creados dentro de cursos y lecciones, revisa sus comentarios y administra su estado.
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        <a href="{{ route('admin.dashboard') }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Panel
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
                                          d="M17 8h2a2 2 0 012 2v8a2 2 0 01-2 2h-7l-4 4v-4H5a2 2 0 01-2-2v-8a2 2 0 012-2h2m2-6h8a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4v-4H9a2 2 0 01-2-2V4a2 2 0 012-2z" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Total de foros
                            </p>

                            <p class="mt-1 text-5xl font-black">
                                {{ $forums->total() }}
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                Foros registrados en el sistema.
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
                                Participación y comunidad
                            </h3>

                            <p class="mt-2 text-sm leading-relaxed">
                                Desde este módulo puedes revisar los espacios de conversación creados por profesores o estudiantes, consultar sus comentarios y eliminar foros cuando sea necesario.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Resumen rápido --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="bg-white rounded-3xl border border-emerald-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 13l4 4L19 7" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-emerald-700">
                            Activos
                        </p>

                        <p class="text-4xl font-black text-emerald-800 mt-2">
                            {{ $activeCount }}
                        </p>

                        <p class="mt-2 text-xs font-bold text-gray-400">
                            En esta página
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-rose-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-rose-700">
                            Inactivos
                        </p>

                        <p class="text-4xl font-black text-rose-800 mt-2">
                            {{ $inactiveCount }}
                        </p>

                        <p class="mt-2 text-xs font-bold text-gray-400">
                            En esta página
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-blue-200 shadow-sm p-5">
                        <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>
                        </div>

                        <p class="text-sm font-black text-blue-700">
                            Comentarios
                        </p>

                        <p class="text-4xl font-black text-blue-800 mt-2">
                            {{ $commentsCount }}
                        </p>

                        <p class="mt-2 text-xs font-bold text-gray-400">
                            En esta página
                        </p>
                    </div>
                </div>

                {{-- Contenido --}}
                @if ($forums->count())

                    {{-- Cards para móvil/tablet --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:hidden gap-6 mb-8">
                        @foreach ($forums as $forum)
                            <div class="group bg-white rounded-3xl border border-[#E8D8F2] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden">
                                <div class="h-2 {{ $forum->active ? 'bg-emerald-500' : 'bg-rose-500' }}"></div>

                                <div class="p-6">
                                    <div class="flex items-start gap-4">
                                        <div class="w-14 h-14 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center shrink-0 group-hover:scale-110 transition">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                            </svg>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <h3 class="text-lg font-black text-gray-900 leading-tight">
                                                {{ $forum->title }}
                                            </h3>

                                            <p class="mt-1 text-sm text-gray-500 break-all">
                                                {{ $forum->slug }}
                                            </p>

                                            <p class="mt-2 text-xs font-bold text-gray-400">
                                                Foro #{{ $forum->id }}
                                            </p>
                                        </div>
                                    </div>

                                    @if ($forum->content)
                                        <p class="mt-5 text-sm text-gray-600 leading-relaxed">
                                            {{ Str::limit($forum->content, 140) }}
                                        </p>
                                    @endif

                                    <div class="mt-5 flex flex-wrap gap-2">
                                        @if ($forum->active)
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                Activo
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                Inactivo
                                            </span>
                                        @endif

                                        <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-blue-100 text-blue-700">
                                            {{ $forum->comments->count() }} comentarios
                                        </span>

                                        @if ($forum->created_at)
                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                                <span data-local-datetime="{{ $forum->created_at->toIso8601String() }}">
                                                    {{ $forum->created_at->format('d/m/Y H:i') }}
                                                </span>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="mt-5 space-y-3">
                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Curso
                                            </p>

                                            <p class="mt-1 text-sm font-bold text-gray-900">
                                                {{ $forum->course?->name ?? 'Sin curso' }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Lección
                                            </p>

                                            <p class="mt-1 text-sm text-gray-700">
                                                {{ $forum->lesson?->title ?? 'Foro general del curso' }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-[#F9F5FC] border border-[#E8D8F2] p-4">
                                            <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                                Creado por
                                            </p>

                                            <p class="mt-1 text-sm font-bold text-gray-900">
                                                {{ $forum->user?->name ?? 'Sin usuario' }}
                                                {{ $forum->user?->last_name ?? '' }}
                                            </p>

                                            <p class="mt-1 text-xs text-gray-500">
                                                {{ $forum->user?->role?->name ?? 'Sin rol' }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <a href="{{ route('admin.forums.show', $forum) }}"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Ver
                                        </a>

                                        <form action="{{ route('admin.forums.destroy', $forum) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar este foro? También se eliminarán sus comentarios.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Tabla moderna para escritorio --}}
                    <div class="hidden xl:block bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-[#692C93]"></div>

                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M17 8h2a2 2 0 012 2v8a2 2 0 01-2 2h-7l-4 4v-4H5a2 2 0 01-2-2v-8a2 2 0 012-2h2m2-6h8a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4v-4H9a2 2 0 01-2-2V4a2 2 0 012-2z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                        Registro
                                    </p>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Lista de foros
                                    </h3>
                                </div>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="min-w-full">
                                    <thead>
                                        <tr class="bg-[#F9F5FC] border border-[#E8D8F2]">
                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider rounded-l-2xl">
                                                Foro
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Curso
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Lección
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Creado por
                                            </th>

                                            <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Comentarios
                                            </th>

                                            <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Estado
                                            </th>

                                            <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                Registro
                                            </th>

                                            <th class="px-5 py-4 text-right text-xs font-black text-[#692C93] uppercase tracking-wider rounded-r-2xl">
                                                Acciones
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-[#E8D8F2]">
                                        @foreach ($forums as $forum)
                                            <tr class="hover:bg-[#FDFBFF] transition">
                                                {{-- Foro --}}
                                                <td class="px-5 py-5 align-top max-w-sm">
                                                    <div class="flex items-start gap-3">
                                                        <div class="w-11 h-11 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center shrink-0">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                                                 viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                      d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                                            </svg>
                                                        </div>

                                                        <div>
                                                            <p class="text-sm font-black text-gray-900">
                                                                {{ $forum->title }}
                                                            </p>

                                                            <p class="text-xs text-gray-500 break-all">
                                                                {{ $forum->slug }}
                                                            </p>

                                                            @if ($forum->content)
                                                                <p class="mt-2 text-xs text-gray-600 leading-relaxed">
                                                                    {{ Str::limit($forum->content, 90) }}
                                                                </p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>

                                                {{-- Curso --}}
                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm font-bold text-gray-900">
                                                        {{ $forum->course?->name ?? 'Sin curso' }}
                                                    </p>
                                                </td>

                                                {{-- Lección --}}
                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm text-gray-700">
                                                        {{ $forum->lesson?->title ?? 'Foro general del curso' }}
                                                    </p>
                                                </td>

                                                {{-- Creado por --}}
                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm font-black text-gray-900">
                                                        {{ $forum->user?->name ?? 'Sin usuario' }}
                                                        {{ $forum->user?->last_name ?? '' }}
                                                    </p>

                                                    <p class="text-xs text-gray-500 mt-1">
                                                        {{ $forum->user?->role?->name ?? 'Sin rol' }}
                                                    </p>
                                                </td>

                                                {{-- Comentarios --}}
                                                <td class="px-5 py-5 align-top text-center">
                                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                                        {{ $forum->comments->count() }}
                                                    </span>
                                                </td>

                                                {{-- Estado --}}
                                                <td class="px-5 py-5 align-top text-center">
                                                    @if ($forum->active)
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                            Activo
                                                        </span>
                                                    @else
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                            Inactivo
                                                        </span>
                                                    @endif
                                                </td>

                                                {{-- Registro --}}
                                                <td class="px-5 py-5 align-top">
                                                    <p class="text-sm text-gray-700">
                                                        @if ($forum->created_at)
                                                            <span data-local-datetime="{{ $forum->created_at->toIso8601String() }}">
                                                                {{ $forum->created_at->format('d/m/Y H:i') }}
                                                            </span>
                                                        @else
                                                            Sin fecha
                                                        @endif
                                                    </p>
                                                </td>

                                                {{-- Acciones --}}
                                                <td class="px-5 py-5 align-top text-right">
                                                    <div class="flex flex-wrap justify-end gap-2">
                                                        <a href="{{ route('admin.forums.show', $forum) }}"
                                                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                            Ver
                                                        </a>

                                                        <form action="{{ route('admin.forums.destroy', $forum) }}"
                                                              method="POST"
                                                              onsubmit="return confirm('¿Seguro que deseas eliminar este foro? También se eliminarán sus comentarios.');">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                    class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-gray-900 text-white text-xs font-black hover:bg-black transition">
                                                                Eliminar
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Paginación --}}
                    <div class="mt-8">
                        {{ $forums->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-3xl border border-dashed border-[#D8BFE8] shadow-sm p-10 text-center">
                        <div class="mx-auto w-20 h-20 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-5">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M17 8h2a2 2 0 012 2v8a2 2 0 01-2 2h-7l-4 4v-4H5a2 2 0 01-2-2v-8a2 2 0 012-2h2m2-6h8a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4v-4H9a2 2 0 01-2-2V4a2 2 0 012-2z" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-black text-gray-900">
                            No hay foros registrados
                        </h3>

                        <p class="text-gray-600 mt-2 max-w-xl mx-auto">
                            Cuando los profesores o estudiantes creen foros, aparecerán en esta sección.
                        </p>

                        <div class="mt-6">
                            <a href="{{ route('admin.dashboard') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                Volver al panel
                            </a>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>