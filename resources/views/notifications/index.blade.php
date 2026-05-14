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

                {{-- Encabezado principal --}}
                <div class="mb-8">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div>
                            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/20 text-white text-sm font-bold mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0m6 0H9" />
                                </svg>
                                Centro de actividad
                            </div>

                            <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                                Mis notificaciones
                            </h1>

                           
                        </div>

                       
                    </div>
                </div>

                {{-- Resumen superior --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                    {{-- Tarjeta principal --}}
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
                                        Notificaciones del sistema
                                    </h2>

                                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                        Tienes
                                        <span class="font-black text-rose-600">
                                            {{ $unreadCount }}
                                        </span>
                                        notificaciones sin leer. Puedes administrarlas de forma individual
                                        o seleccionar varias para aplicar acciones rápidas.
                                    </p>

                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                        @if (auth()->user()->isAdmin())
                                            <a href="{{ route('admin.dashboard') }}"
                                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                Volver al panel

                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                                                </svg>
                                            </a>
                                        @elseif (auth()->user()->isTeacher())
                                            <a href="{{ route('teacher.dashboard') }}"
                                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                Volver al panel

                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                                                </svg>
                                            </a>
                                        @elseif (auth()->user()->isStudent())
                                            <a href="{{ route('student.dashboard') }}"
                                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                                Volver al panel

                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                                                </svg>
                                            </a>
                                        @endif

                                        <form action="{{ route('notifications.read-all') }}" method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#692C93] text-sm font-black border border-[#E3C8F2] hover:bg-[#F8F0FC] transition">
                                                Marcar todas como leídas

                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M5 13l4 4L19 7" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Contador --}}
                    <div class="bg-[#4B1F69] rounded-3xl shadow-xl border border-white/10 overflow-hidden relative">
                        <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full bg-white/10"></div>
                        <div class="absolute -left-10 -bottom-10 w-36 h-36 rounded-full bg-white/10"></div>

                        <div class="relative p-7 sm:p-8 text-white">
                            <div class="w-14 h-14 rounded-2xl bg-white/15 flex items-center justify-center mb-5">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0m6 0H9" />
                                </svg>
                            </div>

                            <p class="text-sm text-white/80 font-semibold">
                                Sin leer
                            </p>

                            <p class="mt-1 text-5xl font-black">
                                {{ $unreadCount }}
                            </p>

                            <p class="mt-4 text-sm text-white/80 leading-relaxed">
                                Mantente al tanto de tus notificaciones.
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Acciones superiores --}}
                <div class="bg-white rounded-3xl shadow-sm border border-[#E8D8F2] p-5 sm:p-6 mb-6">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-black text-gray-900">
                                Administración rápida
                            </h3>

                            <p class="mt-1 text-sm text-gray-600">
                                Usa estas opciones para limpiar o actualizar tus notificaciones.
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <form action="{{ route('notifications.read-all') }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                    Marcar todas como leídas
                                </button>
                            </form>

                            <form action="{{ route('notifications.destroy-all') }}"
                                  method="POST"
                                  onsubmit="return confirm('¿Seguro que deseas eliminar todas tus notificaciones?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-rose-600 text-white text-sm font-black shadow-lg shadow-rose-100 hover:bg-rose-700 transition">
                                    Eliminar todas
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                @if ($notifications->count() > 0)

                    {{-- Acciones masivas --}}
                    <div class="mb-6 bg-white rounded-3xl shadow-sm border border-[#E8D8F2] p-5 sm:p-6">
                        <form id="bulk-read-form"
                              action="{{ route('notifications.bulk-read') }}"
                              method="POST"
                              class="hidden">
                            @csrf
                        </form>

                        <form id="bulk-delete-form"
                              action="{{ route('notifications.bulk-delete') }}"
                              method="POST"
                              class="hidden">
                            @csrf
                        </form>

                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                            <label for="select-all-notifications"
                                   class="inline-flex items-center gap-3 cursor-pointer">
                                <input type="checkbox"
                                       id="select-all-notifications"
                                       class="rounded border-[#D8BFE8] text-[#692C93] shadow-sm focus:ring-[#692C93]">

                                <span class="text-sm font-black text-gray-800">
                                    Seleccionar todas
                                </span>
                            </label>

                            <div class="flex flex-col sm:flex-row gap-3">
                                <button type="button"
                                        onclick="submitBulkAction('bulk-read-form')"
                                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#692C93] text-white text-sm font-black shadow-lg shadow-purple-200 hover:bg-[#57247A] transition">
                                    Marcar seleccionadas como leídas
                                </button>

                                <button type="button"
                                        onclick="submitBulkAction('bulk-delete-form', true)"
                                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-rose-600 text-white text-sm font-black shadow-lg shadow-rose-100 hover:bg-rose-700 transition">
                                    Eliminar seleccionadas
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Lista --}}
                    <div class="space-y-4">
                        @foreach ($notifications as $notification)
                            <div class="group rounded-3xl border shadow-sm hover:shadow-xl hover:-translate-y-0.5 transition duration-300 overflow-hidden
                                {{ $notification->read_at ? 'bg-white border-[#E8D8F2]' : 'bg-[#FBF7FE] border-[#D8BFE8]' }}">

                                <div class="h-2 {{ $notification->read_at ? 'bg-[#C9B3D9]' : 'bg-[#692C93]' }}"></div>

                                <div class="p-5 sm:p-6">
                                    <div class="flex flex-col md:flex-row md:items-start gap-4">

                                        <div class="flex items-center gap-4 md:block">
                                            <input type="checkbox"
                                                   name="notification_ids[]"
                                                   value="{{ $notification->id }}"
                                                   class="notification-checkbox rounded border-[#D8BFE8] text-[#692C93] shadow-sm focus:ring-[#692C93]">

                                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center shrink-0
                                                {{ $notification->read_at ? 'bg-gray-100 text-gray-500' : 'bg-[#F1E3FA] text-[#692C93]' }}">
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0m6 0H9" />
                                                </svg>
                                            </div>
                                        </div>

                                        <div class="flex-1 min-w-0">
                                            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                                                <div class="min-w-0">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        @if (is_null($notification->read_at))
                                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-rose-100 text-rose-700">
                                                                No leída
                                                            </span>
                                                        @else
                                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-gray-100 text-gray-600">
                                                                Leída
                                                            </span>
                                                        @endif

                                                        @if ($notification->type)
                                                            <span class="inline-flex px-3 py-1 text-xs font-black rounded-full bg-[#F1E3FA] text-[#692C93]">
                                                                {{ str_replace('_', ' ', $notification->type) }}
                                                            </span>
                                                        @endif
                                                    </div>

                                                    <h3 class="mt-3 text-lg sm:text-xl font-black text-gray-900">
                                                        {{ $notification->title }}
                                                    </h3>

                                                    @if ($notification->message)
                                                        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                                                            {{ $notification->message }}
                                                        </p>
                                                    @endif

                                                    <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-gray-500">
                                                        @if ($notification->actor)
                                                            <span>
                                                                Acción realizada por:
                                                                <span class="font-black text-gray-700">
                                                                    {{ $notification->actor->fullName() ?: $notification->actor->name }}
                                                                </span>
                                                            </span>

                                                            <span class="text-gray-300">•</span>
                                                        @endif

                                                        @if ($notification->created_at)
                                                            <span data-local-datetime="{{ $notification->created_at->toIso8601String() }}">
                                                                {{ $notification->created_at->format('d/m/Y H:i') }}
                                                            </span>
                                                        @else
                                                            <span>Sin fecha</span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="flex flex-col sm:flex-row lg:flex-col xl:flex-row gap-2 shrink-0">
                                                    <form action="{{ route('notifications.read', $notification) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-[#692C93] text-white text-xs font-black shadow-sm hover:bg-[#57247A] transition">
                                                            {{ $notification->url ? 'Abrir' : 'Marcar leída' }}
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('notifications.destroy', $notification) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('¿Seguro que deseas eliminar esta notificación?');">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-rose-600 text-white text-xs font-black shadow-sm hover:bg-rose-700 transition">
                                                            Eliminar
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $notifications->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-3xl border border-dashed border-[#D8BFE8] shadow-sm p-10 text-center">
                        <div class="mx-auto w-20 h-20 rounded-3xl bg-[#F1E3FA] text-[#692C93] flex items-center justify-center mb-5">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0m6 0H9" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-black text-gray-900">
                            No tienes notificaciones
                        </h3>

                        <p class="text-gray-600 mt-2 max-w-xl mx-auto">
                            Cuando haya actividad importante relacionada contigo, aparecerá aquí.
                        </p>
                    </div>
                @endif

            </div>
        </div>
    </div>

    <script>
        const selectAllCheckbox = document.getElementById('select-all-notifications');

        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function () {
                const checkboxes = document.querySelectorAll('.notification-checkbox');

                checkboxes.forEach(function (checkbox) {
                    checkbox.checked = selectAllCheckbox.checked;
                });
            });
        }

        function submitBulkAction(formId, confirmDelete = false) {
            const selected = document.querySelectorAll('.notification-checkbox:checked');

            if (selected.length === 0) {
                alert('Selecciona al menos una notificación.');
                return;
            }

            if (confirmDelete && !confirm('¿Seguro que deseas eliminar las notificaciones seleccionadas?')) {
                return;
            }

            const form = document.getElementById(formId);

            if (!form) {
                alert('No se encontró el formulario de acción.');
                return;
            }

            form.querySelectorAll('input[name="notification_ids[]"]').forEach(function (input) {
                input.remove();
            });

            selected.forEach(function (checkbox) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'notification_ids[]';
                input.value = checkbox.value;
                form.appendChild(input);
            });

            form.submit();
        }
    </script>
</x-app-layout>