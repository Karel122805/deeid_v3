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

                @php
                    $answers = $question->answers ?? collect();

                    $activeAnswers = $answers->filter(function ($answer) {
                        return (bool) ($answer->active ?? true);
                    });

                    $answersCount = $answers->count();
                    $activeAnswersCount = $activeAnswers->count();

                    $teacherName = trim(($course->teacher?->user?->name ?? '') . ' ' . ($course->teacher?->user?->last_name ?? ''));

                    $questionIsActive = (bool) ($question->active ?? true);

                    $questionStatus = $questionIsActive ? 'Disponible' : 'No disponible';

                    $alreadyAnswered = ! is_null($existingResult ?? null);

                    $selectedAnswerId = old('answer_id', $existingResult?->answer_id);

                    $resultStatus = null;

                    if ($alreadyAnswered) {
                        $resultStatus = $existingResult->is_correct ? 'Correcta' : 'Incorrecta';
                    }
                @endphp

                {{-- Encabezado --}}
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.672 2.83-.767.203-1.328.89-1.328 1.684V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                        </svg>

                        Responder pregunta
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                        Pregunta de la lección
                    </h1>
                </div>

                {{-- Card principal --}}
                <div class="bg-white rounded-3xl shadow-xl border border-[#E8D8F2] overflow-hidden mb-8">

                    {{-- Parte superior morada --}}
                    <div class="relative bg-[#692C93] text-white overflow-hidden">
                        <div class="absolute inset-0 opacity-20"
                             style="background-image: radial-gradient(circle at 18px 18px, rgba(255,255,255,0.35) 2px, transparent 0); background-size: 34px 34px;">
                        </div>

                        <div class="relative p-7 sm:p-8">
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">

                                {{-- Información --}}
                                <div class="lg:col-span-2">
                                    <p class="text-sm font-black uppercase tracking-[0.20em] text-white/80">
                                        DEEI V3
                                    </p>

                                    <h2 class="mt-3 text-3xl sm:text-4xl font-black leading-tight">
                                        Responder pregunta
                                    </h2>

                                    <p class="mt-3 text-sm text-white/75 leading-relaxed">
                                        Curso:
                                        <span class="font-black">
                                            {{ $course->name ?? 'Curso no disponible' }}
                                        </span>
                                    </p>

                                    <p class="mt-1 text-sm text-white/75 leading-relaxed">
                                        Lección:
                                        <span class="font-black">
                                            {{ $lesson->title ?? 'Lección no disponible' }}
                                        </span>
                                    </p>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-7">
                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Estado
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $questionStatus }}
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Respuestas
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $activeAnswersCount }}
                                            </p>
                                        </div>

                                        <div class="rounded-3xl bg-white/10 border border-white/20 p-5">
                                            <p class="text-sm font-bold text-white/80">
                                                Avance
                                            </p>

                                            <p class="mt-2 text-2xl font-black">
                                                {{ $alreadyAnswered ? 'Respondida' : 'Pendiente' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Estado visual --}}
                                <div class="lg:col-span-1">
                                    <div class="h-full rounded-3xl bg-white/10 border border-white/20 p-3 shadow-xl shadow-purple-950/20">
                                        <div class="h-64 lg:h-full min-h-[260px] rounded-2xl bg-white/10 border border-white/20 flex flex-col items-center justify-center text-center px-5">
                                            <div class="w-20 h-20 rounded-3xl
                                                @if ($alreadyAnswered && $existingResult->is_correct) bg-emerald-100 text-emerald-700
                                                @elseif ($alreadyAnswered && ! $existingResult->is_correct) bg-rose-100 text-rose-700
                                                @else bg-white/15 text-white
                                                @endif
                                                flex items-center justify-center mb-4">
                                                @if ($alreadyAnswered && $existingResult->is_correct)
                                                    <svg class="w-11 h-11" fill="none" stroke="currentColor" stroke-width="2"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M5 13l4 4L19 7" />
                                                    </svg>
                                                @elseif ($alreadyAnswered && ! $existingResult->is_correct)
                                                    <svg class="w-11 h-11" fill="none" stroke="currentColor" stroke-width="2"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                @else
                                                    <svg class="w-11 h-11" fill="none" stroke="currentColor" stroke-width="2"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.672 2.83-.767.203-1.328.89-1.328 1.684V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                                    </svg>
                                                @endif
                                            </div>

                                            <p class="text-sm font-black text-white">
                                                @if ($alreadyAnswered)
                                                    Ya respondiste
                                                @else
                                                    Pendiente por responder
                                                @endif
                                            </p>

                                            <p class="mt-2 text-xs text-white/70 leading-relaxed">
                                                Selecciona una respuesta para guardar tu resultado.
                                            </p>

                                            <div class="mt-5 flex flex-wrap justify-center gap-2">
                                                @if ($alreadyAnswered)
                                                    @if ($existingResult->is_correct)
                                                        <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                                            Correcta
                                                        </span>
                                                    @else
                                                        <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                                            Incorrecta
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                                        Sin responder
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Contenido principal --}}
                    <div class="p-7 sm:p-8">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#F1E3FA] text-[#692C93] text-sm font-black mb-5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.672 2.83-.767.203-1.328.89-1.328 1.684V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                            </svg>

                            Pregunta
                        </div>

                        <h3 class="text-2xl sm:text-3xl font-black text-gray-900 leading-relaxed">
                            {{ $question->question ?? 'Pregunta no disponible' }}
                        </h3>

                        <div class="mt-4 flex flex-wrap gap-2">
                            @if ($questionIsActive)
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">
                                    Activa
                                </span>
                            @else
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-rose-100 text-rose-700">
                                    Inactiva
                                </span>
                            @endif

                            <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-blue-100 text-blue-700">
                                {{ $activeAnswersCount }} respuestas disponibles
                            </span>

                            @if ($alreadyAnswered)
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black {{ $existingResult->is_correct ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ $resultStatus }}
                                </span>
                            @else
                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-black bg-[#F1E3FA] text-[#692C93]">
                                    Pendiente
                                </span>
                            @endif
                        </div>

                        @if ($alreadyAnswered)
                            <div class="mt-6 rounded-3xl border p-5
                                {{ $existingResult->is_correct ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-rose-50 border-rose-200 text-rose-900' }}">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 rounded-2xl
                                        {{ $existingResult->is_correct ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}
                                        flex items-center justify-center shrink-0">
                                        @if ($existingResult->is_correct)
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
                                        <p class="text-sm font-black">
                                            Ya respondiste esta pregunta.
                                        </p>

                                        <p class="mt-2 text-sm leading-relaxed">
                                            Tu respuesta fue:
                                            <span class="font-black">
                                                {{ $existingResult->answer?->answer ?? $existingResult->answer?->content ?? 'Respuesta no disponible' }}
                                            </span>
                                        </p>

                                        <p class="mt-1 text-sm leading-relaxed">
                                            Resultado:
                                            <span class="font-black">
                                                {{ $existingResult->is_correct ? 'Correcta' : 'Incorrecta' }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Respuestas --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                    {{-- Formulario --}}
                    <div class="lg:col-span-2 bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                        <div class="h-2 bg-[#692C93]"></div>

                        <div class="p-6 sm:p-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 12l2 2 4-4M7 4h10a2 2 0 012 2v14l-7-3-7 3V6a2 2 0 012-2z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.35em]">
                                        Respuestas
                                    </p>

                                    <h3 class="text-2xl font-black text-gray-900">
                                        Selecciona una respuesta
                                    </h3>

                                    <p class="text-sm text-gray-600 mt-1">
                                        Elige la opción que consideres correcta y guarda tu respuesta.
                                    </p>
                                </div>
                            </div>

                            @if ($activeAnswers->count())
                                <form action="{{ route('student.courses.lessons.questions.answer', [$course, $lesson, $question]) }}"
                                      method="POST"
                                      class="space-y-5">
                                    @csrf

                                    <div class="space-y-4">
                                        @foreach ($activeAnswers as $answer)
                                            <label class="group flex items-start gap-4 rounded-3xl border border-[#E8D8F2] bg-[#FDFBFF] p-5 hover:border-[#692C93] hover:bg-[#F8F0FC] transition cursor-pointer">
                                                <input type="radio"
                                                       name="answer_id"
                                                       value="{{ $answer->id }}"
                                                       required
                                                       {{ (string) $selectedAnswerId === (string) $answer->id ? 'checked' : '' }}
                                                       class="mt-1 text-[#692C93] border-[#E3C8F2] focus:ring-[#692C93]">

                                                <span class="flex-1">
                                                    <span class="block text-base font-black text-gray-900 leading-relaxed">
                                                        {{ $answer->answer ?? $answer->content ?? 'Respuesta sin texto' }}
                                                    </span>
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>

                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-end gap-3 pt-5 border-t border-[#E8D8F2]">
                                        <a href="{{ route('student.courses.lessons.show', [$course, $lesson]) }}"
                                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                            Cancelar
                                        </a>

                                        <button type="submit"
                                                class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                            Guardar respuesta
                                        </button>
                                    </div>
                                </form>
                            @else
                                <div class="rounded-3xl border border-dashed border-[#D8BFE8] bg-[#FDFBFF] p-10 text-center">
                                    <div class="mx-auto w-20 h-20 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-5">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.306-1.113 2.418-2.672 2.83-.767.203-1.328.89-1.328 1.684V15m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />
                                        </svg>
                                    </div>

                                    <h3 class="text-xl font-black text-gray-900">
                                        Esta pregunta no tiene respuestas disponibles
                                    </h3>

                                    <p class="text-gray-600 mt-2">
                                        Cuando el profesor o administrador agregue respuestas activas, podrás contestarla.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Lateral --}}
                    <div class="space-y-6">

                        {{-- Resumen --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.25em]">
                                            Resumen
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Datos rápidos
                                        </h3>
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Curso
                                        </p>

                                        <p class="mt-2 text-sm font-black text-gray-900">
                                            {{ $course->name ?? 'Curso no disponible' }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-[#FDFBFF] border border-[#E8D8F2] p-5">
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-wide">
                                            Lección
                                        </p>

                                        <p class="mt-2 text-sm font-black text-gray-900">
                                            {{ $lesson->title ?? 'Lección no disponible' }}
                                        </p>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="rounded-2xl bg-blue-50 border border-blue-200 p-4 text-center">
                                            <p class="text-2xl font-black text-blue-800">
                                                {{ $answersCount }}
                                            </p>

                                            <p class="text-xs font-bold text-blue-700">
                                                Respuestas
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-center">
                                            <p class="text-2xl font-black text-emerald-800">
                                                {{ $activeAnswersCount }}
                                            </p>

                                            <p class="text-xs font-bold text-emerald-700">
                                                Activas
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Avance --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 {{ $alreadyAnswered ? ($existingResult->is_correct ? 'bg-emerald-500' : 'bg-rose-500') : 'bg-blue-500' }}"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="w-12 h-12 rounded-2xl
                                        @if ($alreadyAnswered && $existingResult->is_correct) bg-emerald-100 text-emerald-700
                                        @elseif ($alreadyAnswered && ! $existingResult->is_correct) bg-rose-100 text-rose-700
                                        @else bg-blue-100 text-blue-700
                                        @endif
                                        flex items-center justify-center">
                                        @if ($alreadyAnswered && $existingResult->is_correct)
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M5 13l4 4L19 7" />
                                            </svg>
                                        @elseif ($alreadyAnswered && ! $existingResult->is_correct)
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        @else
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        @endif
                                    </div>

                                    <div>
                                        <p class="text-xs font-black uppercase tracking-[0.25em]
                                            @if ($alreadyAnswered && $existingResult->is_correct) text-emerald-700
                                            @elseif ($alreadyAnswered && ! $existingResult->is_correct) text-rose-700
                                            @else text-blue-700
                                            @endif">
                                            Avance
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Estado
                                        </h3>
                                    </div>
                                </div>

                                @if ($alreadyAnswered)
                                    <p class="text-sm text-gray-700 leading-relaxed">
                                        Esta pregunta ya fue contestada.
                                    </p>

                                    <p class="mt-3 text-base font-black {{ $existingResult->is_correct ? 'text-emerald-700' : 'text-rose-700' }}">
                                        {{ $existingResult->is_correct ? 'Respuesta correcta' : 'Respuesta incorrecta' }}
                                    </p>

                                    @if ($existingResult->answered_at ?? $existingResult->created_at)
                                        @php
                                            $resultDate = $existingResult->answered_at ?? $existingResult->created_at;
                                        @endphp

                                        <p class="mt-3 text-xs font-bold text-gray-500">
                                            Respondida:
                                            <span data-local-datetime="{{ $resultDate->toIso8601String() }}">
                                                {{ $resultDate->format('d/m/Y H:i') }}
                                            </span>
                                        </p>
                                    @endif
                                @else
                                    <p class="text-sm text-gray-700 leading-relaxed">
                                        Esta pregunta está pendiente por responder.
                                    </p>

                                    <p class="mt-3 text-base font-black text-blue-700">
                                        Pendiente
                                    </p>
                                @endif
                            </div>
                        </div>

                        {{-- Accesos rápidos --}}
                        <div class="bg-white rounded-3xl border border-[#E8D8F2] shadow-sm overflow-hidden">
                            <div class="h-2 bg-[#692C93]"></div>

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-[#692C93] uppercase tracking-[0.25em]">
                                            Navegación
                                        </p>

                                        <h3 class="text-xl font-black text-gray-900">
                                            Accesos rápidos
                                        </h3>
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    <a href="{{ route('student.courses.lessons.show', [$course, $lesson]) }}"
                                       class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                        Ver lección
                                    </a>

                                    <a href="{{ route('student.courses.lessons.index', $course) }}"
                                       class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition">
                                        Ver lecciones
                                    </a>

                                    <a href="{{ route('student.courses.show', $course) }}"
                                       class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                        Ver curso
                                    </a>

                                    <a href="{{ route('student.dashboard') }}"
                                       class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gray-900 text-white text-sm font-black hover:bg-black transition">
                                        Panel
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