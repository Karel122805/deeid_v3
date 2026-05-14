<x-app-layout>
    <div class="min-h-screen bg-[#F6F0FB]">
        <div class="relative overflow-hidden">

            {{-- Fondo superior --}}
            <div class="absolute inset-x-0 top-0 h-72 bg-[#692C93]"></div>

            {{-- Patrón decorativo --}}
            <div class="absolute inset-x-0 top-0 h-72 opacity-20"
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

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 17v-6a2 2 0 012-2h8M9 17H5a2 2 0 01-2-2V7a2 2 0 012-2h4m0 12l4 4m0 0l4-4m-4 4V9" />
                        </svg>

                        Detalle del resultado
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Resultado del estudiante
                    </h1>
                </div>

                {{-- Ficha superior tipo detalle --}}
                <div class="bg-white rounded-[2rem] shadow-xl border border-[#E8D8F2] overflow-hidden mb-8">
                    <div class="grid grid-cols-1 lg:grid-cols-5">

                        {{-- Bloque morado --}}
                        <div class="lg:col-span-2 relative min-h-[300px] {{ $result->is_correct ? 'bg-[#2F7D4F]' : 'bg-[#9F1239]' }} overflow-hidden">
                            <div class="absolute inset-0 opacity-20"
                                 style="background-image: radial-gradient(circle at 18px 18px, rgba(255,255,255,0.35) 2px, transparent 0); background-size: 34px 34px;">
                            </div>

                            <div class="relative h-full min-h-[300px] p-7 flex flex-col justify-between text-white">
                                <div>
                                    <div class="w-16 h-16 rounded-3xl bg-white/15 border border-white/20 flex items-center justify-center">
                                        @if ($result->is_correct)
                                            <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M5 13l4 4L19 7" />
                                            </svg>
                                        @else
                                            <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        @endif
                                    </div>

                                    <p class="mt-6 text-xs font-black uppercase tracking-[0.20em] text-white/75">
                                        DEEI V3
                                    </p>

                                    <h2 class="mt-2 text-2xl sm:text-3xl font-black leading-tight">
                                        {{ $result->is_correct ? 'Respuesta correcta' : 'Respuesta incorrecta' }}
                                    </h2>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div class="rounded-3xl bg-white/15 border border-white/20 p-4">
                                        <p class="text-xs text-white/70 font-bold">
                                            Puntaje
                                        </p>

                                        <p class="mt-1 text-3xl font-black">
                                            {{ $result->score ?? 0 }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-white/15 border border-white/20 p-4">
                                        <p class="text-xs text-white/70 font-bold">
                                            Resultado
                                        </p>

                                        <p class="mt-1 text-xl font-black">
                                            {{ $result->is_correct ? 'Correcta' : 'Incorrecta' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Datos principales --}}
                        <div class="lg:col-span-3 p-7 sm:p-8">
                            <div class="flex flex-col xl:flex-row xl:items-start xl:justify-between gap-6">
                                <div class="flex-1">
                                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#F1E3FA] text-[#692C93] text-sm font-black mb-4">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M5.121 17.804A9 9 0 1118.879 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>

                                        Resultado #{{ $result->id }}
                                    </div>

                                    <h3 class="text-2xl sm:text-3xl font-black text-gray-900 leading-tight">
                                        {{ $result->student?->user?->name ?? 'Sin nombre' }}
                                        {{ $result->student?->user?->last_name ?? '' }}
                                    </h3>

                                    <p class="mt-3 text-sm text-gray-600 break-all">
                                        {{ $result->student?->user?->email ?? 'Sin correo registrado' }}
                                    </p>

                                    <div class="mt-5 flex flex-wrap gap-2">
                                        @if ($result->is_correct)
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                Correcta
                                            </span>
                                        @else
                                            <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                Incorrecta
                                            </span>
                                        @endif

                                        <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-blue-100 text-blue-700">
                                            {{ $result->score ?? 0 }} puntos
                                        </span>

                                        <span class="inline-flex px-4 py-2 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                            {{ $result->course?->name ?? 'Sin curso' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-7 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Curso
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        {{ $result->course?->name ?? 'Sin curso' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl bg-[#F9F5FC] border border-[#E8D8F2] p-5">
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                        Lección
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-gray-900">
                                        {{ $result->lesson?->title ?? 'Sin lección' }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-7 flex flex-wrap items-center gap-3">
                                <a href="{{ route('teacher.results.index') }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                    Ver resultados
                                </a>

                                <a href="{{ route('teacher.advances.index') }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                    Ver avances
                                </a>

                                <a href="{{ route('teacher.dashboard') }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-800 text-white text-sm font-black hover:bg-gray-900 transition">
                                    Panel
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Contenido --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    {{-- Columna principal --}}
                    <div class="lg:col-span-8 space-y-6">

                        {{-- Pregunta --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-5">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M8.228 9c.549-1.165 1.945-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.667 2.83-.73.194-1.333.836-1.333 1.587V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                            Pregunta
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Pregunta contestada
                                        </h3>
                                    </div>
                                </div>

                                <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                    <p class="text-base font-black text-gray-900 leading-relaxed">
                                        {{ $result->question?->question ?? $result->question?->title ?? 'Sin pregunta registrada' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Respuestas --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 {{ $result->is_correct ? 'bg-emerald-500' : 'bg-rose-500' }}"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-5">
                                    <div class="w-12 h-12 rounded-2xl {{ $result->is_correct ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }} flex items-center justify-center">
                                        @if ($result->is_correct)
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M5 13l4 4L19 7" />
                                            </svg>
                                        @else
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        @endif
                                    </div>

                                    <div>
                                        <p class="text-xs font-black {{ $result->is_correct ? 'text-emerald-700' : 'text-rose-700' }} uppercase tracking-[0.20em]">
                                            Respuesta
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Comparación de respuestas
                                        </h3>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                    {{-- Respuesta elegida --}}
                                    <div class="rounded-3xl border {{ $result->is_correct ? 'border-emerald-200 bg-emerald-50' : 'border-rose-200 bg-rose-50' }} p-5">
                                        <p class="text-xs font-black {{ $result->is_correct ? 'text-emerald-700' : 'text-rose-700' }} uppercase tracking-wide">
                                            Respuesta elegida
                                        </p>

                                        <p class="mt-3 text-base font-black {{ $result->is_correct ? 'text-emerald-900' : 'text-rose-900' }} leading-relaxed">
                                            {{ $result->answer?->answer ?? $result->answer?->content ?? 'Sin respuesta registrada' }}
                                        </p>

                                        <p class="mt-3 text-sm {{ $result->is_correct ? 'text-emerald-700' : 'text-rose-700' }}">
                                            Esta fue la respuesta seleccionada por el estudiante.
                                        </p>
                                    </div>

                                    {{-- Respuesta correcta --}}
                                    <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-5">
                                        <p class="text-xs font-black text-emerald-700 uppercase tracking-wide">
                                            Respuesta correcta
                                        </p>

                                        <p class="mt-3 text-base font-black text-emerald-900 leading-relaxed">
                                            @if ($correctAnswer)
                                                {{ $correctAnswer->answer ?? $correctAnswer->content ?? 'Respuesta correcta no disponible' }}
                                            @elseif ($result->is_correct)
                                                {{ $result->answer?->answer ?? $result->answer?->content ?? 'Respuesta correcta no disponible' }}
                                            @else
                                                No se encontró la respuesta correcta registrada.
                                            @endif
                                        </p>

                                        <p class="mt-3 text-sm text-emerald-700">
                                            Esta es la opción marcada como correcta para la pregunta.
                                        </p>
                                    </div>
                                </div>

                                {{-- Opciones --}}
                                @if ($result->question?->answers && $result->question->answers->count() > 0)
                                    <div class="mt-6">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em] mb-4">
                                            Todas las opciones registradas
                                        </p>

                                        <div class="space-y-3">
                                            @foreach ($result->question->answers as $answer)
                                                <div class="rounded-3xl border border-[#E8D8F2] bg-[#FDFBFF] p-5">
                                                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                                                        <div class="min-w-0">
                                                            <p class="text-sm font-black text-gray-900 leading-relaxed">
                                                                {{ $answer->answer ?? $answer->content ?? 'Respuesta sin texto' }}
                                                            </p>
                                                        </div>

                                                        <div class="flex flex-wrap gap-2 shrink-0">
                                                            @if ($answer->is_correct)
                                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-emerald-100 text-emerald-700">
                                                                    Correcta
                                                                </span>
                                                            @else
                                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-gray-100 text-gray-700">
                                                                    Incorrecta
                                                                </span>
                                                            @endif

                                                            @if ($result->answer_id === $answer->id)
                                                                <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                                                    Seleccionada
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Historial del estudiante en este curso --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#B15CE0]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#B15CE0] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M9 17v-6a2 2 0 012-2h8M9 17H5a2 2 0 01-2-2V7a2 2 0 012-2h4m0 12l4 4m0 0l4-4m-4 4V9" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#B15CE0] uppercase tracking-[0.20em]">
                                            Historial
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Respuestas del estudiante en este curso
                                        </h3>
                                    </div>
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="min-w-full">
                                        <thead>
                                            <tr class="bg-[#F9F5FC] border border-[#E8D8F2]">
                                                <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider rounded-l-2xl">
                                                    Lección
                                                </th>

                                                <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                    Pregunta
                                                </th>

                                                <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                    Respuesta
                                                </th>

                                                <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                    Resultado
                                                </th>

                                                <th class="px-5 py-4 text-center text-xs font-black text-[#692C93] uppercase tracking-wider">
                                                    Puntos
                                                </th>

                                                <th class="px-5 py-4 text-left text-xs font-black text-[#692C93] uppercase tracking-wider rounded-r-2xl">
                                                    Respondido
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody class="divide-y divide-[#E8D8F2]">
                                            @forelse ($studentCourseResults as $courseResult)
                                                <tr class="{{ $courseResult->id === $result->id ? 'bg-[#F1E3FA]' : 'hover:bg-[#FDFBFF]' }} transition">
                                                    <td class="px-5 py-5 align-top">
                                                        <p class="text-sm font-black text-gray-900">
                                                            {{ $courseResult->lesson?->title ?? 'Sin lección' }}
                                                        </p>
                                                    </td>

                                                    <td class="px-5 py-5 align-top max-w-xs">
                                                        <p class="text-sm text-gray-800">
                                                            {{ $courseResult->question?->question ?? $courseResult->question?->title ?? 'Sin pregunta' }}
                                                        </p>
                                                    </td>

                                                    <td class="px-5 py-5 align-top max-w-xs">
                                                        <p class="text-sm text-gray-700">
                                                            {{ $courseResult->answer?->answer ?? $courseResult->answer?->content ?? 'Sin respuesta' }}
                                                        </p>
                                                    </td>

                                                    <td class="px-5 py-5 align-top text-center">
                                                        @if ($courseResult->is_correct)
                                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                                Correcta
                                                            </span>
                                                        @else
                                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                                Incorrecta
                                                            </span>
                                                        @endif
                                                    </td>

                                                    <td class="px-5 py-5 align-top text-center">
                                                        <span class="inline-flex items-center justify-center min-w-10 px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-xs font-black">
                                                            {{ $courseResult->score ?? 0 }}
                                                        </span>
                                                    </td>

                                                    <td class="px-5 py-5 align-top">
                                                        <p class="text-sm text-gray-700">
                                                            @if ($courseResult->answered_at)
                                                                <span data-local-datetime="{{ $courseResult->answered_at->toIso8601String() }}">
                                                                    {{ $courseResult->answered_at->format('d/m/Y H:i') }}
                                                                </span>
                                                            @elseif ($courseResult->created_at)
                                                                <span data-local-datetime="{{ $courseResult->created_at->toIso8601String() }}">
                                                                    {{ $courseResult->created_at->format('d/m/Y H:i') }}
                                                                </span>
                                                            @else
                                                                No disponible
                                                            @endif
                                                        </p>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="px-5 py-10 text-center">
                                                        <p class="text-sm font-bold text-gray-500">
                                                            No hay más respuestas registradas para este estudiante en este curso.
                                                        </p>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Columna lateral --}}
                    <div class="lg:col-span-4 space-y-6">

                        {{-- Resumen --}}
                        <div class="bg-[#4B1F69] rounded-3xl shadow-xl border border-white/10 overflow-hidden relative">
                            <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full bg-white/10"></div>
                            <div class="absolute -left-10 -bottom-10 w-36 h-36 rounded-full bg-white/10"></div>

                            <div class="relative p-6 text-white">
                                <div class="w-14 h-14 rounded-2xl bg-white/15 flex items-center justify-center mb-5">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 17v-6a2 2 0 012-2h8M9 17H5a2 2 0 01-2-2V7a2 2 0 012-2h4m0 12l4 4m0 0l4-4m-4 4V9" />
                                    </svg>
                                </div>

                                <p class="text-sm text-white/80 font-semibold">
                                    Resumen
                                </p>

                                <p class="mt-1 text-5xl font-black">
                                    {{ $result->score ?? 0 }}
                                </p>

                                <p class="mt-3 text-sm text-white/80 leading-relaxed">
                                    Puntaje obtenido en esta respuesta.
                                </p>

                                <div class="mt-6 space-y-3">
                                    <div class="flex items-center justify-between border-t border-white/10 pt-3">
                                        <span class="text-sm text-white/75">
                                            Resultado
                                        </span>

                                        <span class="text-sm font-black text-white">
                                            {{ $result->is_correct ? 'Correcta' : 'Incorrecta' }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between border-t border-white/10 pt-3">
                                        <span class="text-sm text-white/75">
                                            ID resultado
                                        </span>

                                        <span class="text-sm font-black text-white">
                                            #{{ $result->id }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Fechas --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#F59E0B]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M8 7V3m8 4V3M5 11h14M7 21h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-amber-700 uppercase tracking-[0.20em]">
                                            Registro
                                        </p>

                                        <h3 class="text-lg font-black text-gray-900">
                                            Fechas
                                        </h3>
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Respondido
                                        </p>

                                        <p class="mt-1 text-sm font-bold text-gray-900">
                                            @if ($result->answered_at)
                                                <span data-local-datetime="{{ $result->answered_at->toIso8601String() }}">
                                                    {{ $result->answered_at->format('d/m/Y H:i') }}
                                                </span>
                                            @elseif ($result->created_at)
                                                <span data-local-datetime="{{ $result->created_at->toIso8601String() }}">
                                                    {{ $result->created_at->format('d/m/Y H:i') }}
                                                </span>
                                            @else
                                                No disponible
                                            @endif
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-4">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Última actualización
                                        </p>

                                        <p class="mt-1 text-sm font-bold text-gray-900">
                                            @if ($result->updated_at)
                                                <span data-local-datetime="{{ $result->updated_at->toIso8601String() }}">
                                                    {{ $result->updated_at->format('d/m/Y H:i') }}
                                                </span>
                                            @else
                                                No disponible
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Accesos rápidos --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-5">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.20em]">
                                            Navegación
                                        </p>

                                        <h3 class="text-lg font-black text-gray-900">
                                            Accesos rápidos
                                        </h3>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <a href="{{ route('teacher.results.index') }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                        Ver resultados
                                    </a>

                                    <a href="{{ route('teacher.advances.index') }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-white text-[#692C93] text-xs font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                        Ver avances
                                    </a>

                                    @if ($result->course)
                                        <a href="{{ route('teacher.courses.show', $result->course) }}"
                                           class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-white text-[#692C93] text-xs font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Ver curso
                                        </a>
                                    @endif

                                    <a href="{{ route('teacher.dashboard') }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-gray-100 text-gray-700 text-xs font-black hover:bg-gray-200 transition">
                                        Panel profesor
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>