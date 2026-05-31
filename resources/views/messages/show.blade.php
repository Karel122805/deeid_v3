<x-app-layout>
    <div class="min-h-screen bg-[#F6F0FB]">
        @php
            $otherUser = $conversation->users->where('id', '!=', auth()->id())->first();
        @endphp

        <form id="bulkDeleteForm" method="POST" action="{{ route('messages.selected-messages.destroy', $conversation) }}">
            @csrf
            @method('DELETE')
        </form>

        <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl border border-[#E8D8F2] bg-white shadow-xl">

                <div class="flex items-center justify-between gap-4 border-b border-[#E8D8F2] bg-[#692C93] px-5 py-4">
                    <div class="flex min-w-0 items-center gap-3">
                        <a href="{{ route('messages.index') }}"
                           class="rounded-full bg-white/15 px-3 py-2 text-sm font-black text-white hover:bg-white/25">
                            ←
                        </a>

                        <div class="h-12 w-12 shrink-0 overflow-hidden rounded-full border border-white/30 bg-[#F1E3FA]">
                            @if ($otherUser?->image)
                                <img src="{{ asset('storage/' . $otherUser->image) }}"
                                     alt="{{ $otherUser->fullName() }}"
                                     class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full w-full items-center justify-center text-lg font-black text-[#692C93]">
                                    {{ strtoupper(substr($otherUser?->name ?? 'U', 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <h1 class="truncate text-lg font-black text-white">
                                {{ $otherUser?->fullName() ?? 'Usuario no disponible' }}
                            </h1>

                            <p class="text-xs font-bold text-white/80">
                                @if ($conversation->isPending())
                                    Solicitud pendiente
                                @elseif ($conversation->isAccepted())
                                    Conversación activa
                                @elseif ($conversation->isRejected())
                                    Solicitud rechazada
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap justify-end gap-2">
                        @if ($otherUser)
                            <form method="POST" action="{{ route('messages.block', $conversation) }}" class="confirm-block-form">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="rounded-2xl bg-red-500 px-4 py-2 text-xs font-black uppercase text-white hover:bg-red-600">
                                    Bloquear
                                </button>
                            </form>
                        @endif

                        <form method="POST" action="{{ route('messages.clear', $conversation) }}" class="confirm-clear-chat-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="rounded-2xl bg-white/15 px-4 py-2 text-xs font-black uppercase text-white hover:bg-white/25">
                                Borrar chat
                            </button>
                        </form>
                    </div>
                </div>

                @if (session('success'))
                    <div class="mx-5 mt-5 rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-bold text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mx-5 mt-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-bold text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mx-5 mt-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-bold text-red-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if ($conversation->isPending() && (int) $conversation->created_by !== (int) auth()->id())
                    <div class="mx-5 mt-5 rounded-3xl border border-yellow-200 bg-yellow-50 p-5">
                        <h3 class="text-lg font-black text-yellow-800">Solicitud de mensaje</h3>
                        <p class="mt-1 text-sm font-bold text-yellow-700">
                            {{ $otherUser?->fullName() }} quiere enviarte mensajes privados.
                        </p>

                        <div class="mt-4 flex flex-wrap gap-3">
                            <form method="POST" action="{{ route('messages.accept', $conversation) }}">
                                @csrf
                                @method('PATCH')
                                <button class="rounded-2xl bg-[#692C93] px-5 py-3 text-sm font-black uppercase text-white hover:bg-[#4B1F69]">
                                    Aceptar
                                </button>
                            </form>

                            <form method="POST" action="{{ route('messages.reject', $conversation) }}" class="confirm-reject-form">
                                @csrf
                                @method('PATCH')
                                <button class="rounded-2xl border border-yellow-300 bg-white px-5 py-3 text-sm font-black uppercase text-yellow-700 hover:bg-yellow-100">
                                    Rechazar
                                </button>
                            </form>

                            <form method="POST" action="{{ route('messages.block', $conversation) }}" class="confirm-block-form">
                                @csrf
                                @method('PATCH')
                                <button class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3 text-sm font-black uppercase text-red-700 hover:bg-red-100">
                                    Bloquear
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                <div id="selectionBar"
                     class="hidden border-b border-[#E8D8F2] bg-white px-5 py-3">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="text-sm font-black text-[#692C93]">
                            <span id="selectedCount">0</span> mensajes seleccionados
                        </p>

                        <div class="flex flex-wrap gap-2">
                            <button type="button"
                                    id="cancelSelectionBtn"
                                    class="rounded-2xl border border-[#E8D8F2] bg-white px-4 py-2 text-xs font-black uppercase text-slate-600 hover:bg-[#F6F0FB]">
                                Cancelar selección
                            </button>

                            <button type="submit"
                                    form="bulkDeleteForm"
                                    id="deleteSelectedBtn"
                                    class="rounded-2xl bg-red-600 px-4 py-2 text-xs font-black uppercase text-white hover:bg-red-700">
                                Eliminar seleccionados
                            </button>
                        </div>
                    </div>
                </div>

                <div class="max-h-[65vh] min-h-[55vh] space-y-4 overflow-y-auto bg-[#F6F0FB] p-5">
                    @forelse ($conversation->messages as $message)
                        @php
                            $isMine = (int) $message->sender_id === (int) auth()->id();
                            $editDeadline = $message->created_at?->copy()->addHour();
                            $minutesLeft = $editDeadline ? max(0, now()->diffInMinutes($editDeadline, false)) : 0;
                        @endphp

                        <div class="group flex {{ $isMine ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[82%]">

                                <div class="flex items-start gap-2 {{ $isMine ? 'flex-row-reverse' : '' }}">
                                    @if ($isMine)
                                        <label class="mt-4 hidden cursor-pointer group-hover:block">
                                            <input type="checkbox"
                                                   name="message_ids[]"
                                                   value="{{ $message->id }}"
                                                   form="bulkDeleteForm"
                                                   class="message-checkbox rounded border-[#E8D8F2] text-[#692C93] focus:ring-[#692C93]">
                                        </label>
                                    @endif

                                    <div class="{{ $isMine ? 'rounded-br-md bg-[#692C93] text-white' : 'rounded-bl-md bg-white text-slate-800' }} rounded-3xl px-5 py-3 shadow-sm">
                                        <p class="whitespace-pre-line text-sm font-medium leading-relaxed">{{ $message->body }}</p>

                                        <div class="mt-2 flex items-center justify-end gap-2 text-[11px] {{ $isMine ? 'text-white/70' : 'text-slate-400' }}">
                                            <span data-local-datetime="{{ $message->created_at?->toIso8601String() }}">
                                                {{ $message->created_at?->format('d/m/Y H:i') }}
                                            </span>

                                            @if ($message->edited_at)
                                                <span>Editado</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if ($message->reactions->count())
                                    <div class="mt-1 flex {{ $isMine ? 'justify-end' : 'justify-start' }} gap-1">
                                        @foreach ($message->reactions as $reaction)
                                            <span class="rounded-full bg-white px-2 py-1 text-xs shadow-sm">
                                                {{ $reaction->reaction }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="mt-2 flex flex-wrap gap-2 opacity-100 transition {{ $isMine ? 'justify-end' : 'justify-start' }} sm:opacity-0 sm:group-hover:opacity-100">
                                    @foreach (['👍', '❤️', '😂', '😮', '😢', '🙏'] as $reaction)
                                        <form method="POST" action="{{ route('private-messages.react', $message) }}">
                                            @csrf
                                            <input type="hidden" name="reaction" value="{{ $reaction }}">
                                            <button class="rounded-full bg-white px-2 py-1 text-xs shadow-sm hover:bg-[#F1E3FA]">
                                                {{ $reaction }}
                                            </button>
                                        </form>
                                    @endforeach

                                    @if ($isMine && $message->canBeEdited())
                                        <button type="button"
                                                class="show-edit-btn rounded-full bg-white px-3 py-1 text-xs font-black text-[#692C93] shadow-sm hover:bg-[#F1E3FA]"
                                                data-target="edit-form-{{ $message->id }}">
                                            ✏️ Editar
                                        </button>
                                    @endif

                                    <form method="POST"
                                          action="{{ route('private-messages.destroy', $message) }}"
                                          class="confirm-delete-message-form">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-full bg-red-50 px-3 py-1 text-xs font-black text-red-600 shadow-sm hover:bg-red-100">
                                            🗑️ Borrar
                                        </button>
                                    </form>
                                </div>

                                @if ($isMine && $message->canBeEdited())
                                    <div id="edit-form-{{ $message->id }}" class="hidden">
                                        <form method="POST"
                                              action="{{ route('private-messages.update', $message) }}"
                                              class="confirm-edit-save-form mt-2 space-y-2 rounded-3xl border border-[#E8D8F2] bg-white p-3 shadow-sm">
                                            @csrf
                                            @method('PATCH')

                                            <p class="text-xs font-black text-[#692C93]">
                                                Te quedan {{ $minutesLeft }} {{ $minutesLeft === 1 ? 'minuto' : 'minutos' }} para editar este mensaje.
                                            </p>

                                            <textarea name="body"
                                                      rows="2"
                                                      class="w-full rounded-2xl border-[#E8D8F2] bg-white text-sm text-slate-700 focus:border-[#692C93] focus:ring-[#692C93]"
                                                      required>{{ $message->body }}</textarea>

                                            <div class="flex flex-wrap gap-2">
                                                <button class="rounded-xl bg-[#692C93] px-4 py-2 text-xs font-black uppercase text-white shadow-sm hover:bg-[#4B1F69]">
                                                    Guardar cambios
                                                </button>

                                                <button type="button"
                                                        class="cancel-edit-btn rounded-xl border border-[#E8D8F2] bg-white px-4 py-2 text-xs font-black uppercase text-slate-600 hover:bg-[#F6F0FB]"
                                                        data-target="edit-form-{{ $message->id }}">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="rounded-3xl border border-[#E8D8F2] bg-white p-8 text-center">
                            <p class="text-sm font-bold text-slate-500">
                                Todavía no hay mensajes en esta conversación.
                            </p>
                        </div>
                    @endforelse
                </div>

                @if ($conversation->isAccepted())
                    <div class="border-t border-[#E8D8F2] bg-white p-4">
                        <form method="POST" action="{{ route('messages.reply', $conversation) }}" class="flex items-end gap-3">
                            @csrf

                            <textarea name="body"
                                      rows="2"
                                      class="flex-1 rounded-3xl border-[#E8D8F2] bg-[#FBF8FE] text-sm font-medium text-slate-700 focus:border-[#692C93] focus:ring-[#692C93]"
                                      placeholder="Escribe un mensaje..."
                                      required>{{ old('body') }}</textarea>

                            <button class="rounded-full bg-[#692C93] px-5 py-3 text-sm font-black uppercase text-white hover:bg-[#4B1F69]">
                                Enviar
                            </button>
                        </form>
                    </div>
                @elseif ($conversation->isPending())
                    <div class="border-t border-[#E8D8F2] bg-white p-5 text-sm font-bold text-slate-500">
                        La conversación está pendiente. Primero debe aceptarse la solicitud para poder responder.
                    </div>
                @else
                    <div class="border-t border-[#E8D8F2] bg-white p-5 text-sm font-bold text-red-600">
                        Esta solicitud fue rechazada.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .deei-alert-popup {
        border-radius: 28px !important;
        border: 1px solid #E8D8F2 !important;
        box-shadow: 0 24px 60px rgba(105, 44, 147, 0.22) !important;
        padding: 28px !important;
    }

    .deei-alert-title {
        color: #692C93 !important;
        font-weight: 900 !important;
        font-size: 22px !important;
    }

    .deei-alert-text {
        color: #475569 !important;
        font-weight: 600 !important;
        font-size: 15px !important;
    }

    .deei-alert-confirm,
    .deei-alert-cancel {
        border-radius: 16px !important;
        padding: 12px 22px !important;
        font-size: 12px !important;
        font-weight: 900 !important;
        text-transform: uppercase !important;
        letter-spacing: .04em !important;
    }
</style>

<script>
    function deeiConfirm(options, callback) {
        Swal.fire({
            title: options.title,
            text: options.text,
            icon: options.icon || 'warning',
            showCancelButton: true,
            confirmButtonText: options.confirmButtonText || 'Sí, continuar',
            cancelButtonText: options.cancelButtonText || 'Cancelar',
            reverseButtons: true,
            background: '#FFFFFF',
            color: '#1E293B',
            confirmButtonColor: options.confirmButtonColor || '#692C93',
            cancelButtonColor: '#94A3B8',
            customClass: {
                popup: 'deei-alert-popup',
                title: 'deei-alert-title',
                htmlContainer: 'deei-alert-text',
                confirmButton: 'deei-alert-confirm',
                cancelButton: 'deei-alert-cancel',
            }
        }).then((result) => {
            if (result.isConfirmed) {
                callback();
            }
        });
    }

    document.querySelectorAll('.show-edit-btn').forEach((button) => {
        button.addEventListener('click', function () {
            const target = document.getElementById(this.dataset.target);

            deeiConfirm({
                title: '¿Deseas editar este mensaje?',
                text: 'Se mostrará el formulario para modificar el contenido.',
                confirmButtonText: 'Sí, editar',
            }, function () {
                target.classList.remove('hidden');
                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });
    });

    document.querySelectorAll('.cancel-edit-btn').forEach((button) => {
        button.addEventListener('click', function () {
            document.getElementById(this.dataset.target).classList.add('hidden');
        });
    });

    document.querySelectorAll('.confirm-edit-save-form').forEach((form) => {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            deeiConfirm({
                title: '¿Guardar cambios?',
                text: 'El mensaje se actualizará con el nuevo texto.',
                confirmButtonText: 'Sí, guardar',
            }, function () {
                form.submit();
            });
        });
    });

    document.querySelectorAll('.confirm-delete-message-form').forEach((form) => {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            deeiConfirm({
                title: '¿Eliminar este mensaje?',
                text: 'Esta acción no se puede deshacer.',
                icon: 'warning',
                confirmButtonText: 'Sí, eliminar',
                confirmButtonColor: '#DC2626',
            }, function () {
                form.submit();
            });
        });
    });

    document.querySelectorAll('.confirm-clear-chat-form').forEach((form) => {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            deeiConfirm({
                title: '¿Borrar todo el chat?',
                text: 'Se eliminarán todos los mensajes de esta conversación.',
                icon: 'warning',
                confirmButtonText: 'Sí, borrar chat',
                confirmButtonColor: '#DC2626',
            }, function () {
                form.submit();
            });
        });
    });

    document.querySelectorAll('.confirm-block-form').forEach((form) => {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            deeiConfirm({
                title: '¿Bloquear usuario?',
                text: 'Este usuario no podrá enviarte mensajes privados.',
                icon: 'warning',
                confirmButtonText: 'Sí, bloquear',
                confirmButtonColor: '#DC2626',
            }, function () {
                form.submit();
            });
        });
    });

    document.querySelectorAll('.confirm-reject-form').forEach((form) => {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            deeiConfirm({
                title: '¿Rechazar solicitud?',
                text: 'La conversación quedará marcada como rechazada.',
                icon: 'warning',
                confirmButtonText: 'Sí, rechazar',
                confirmButtonColor: '#D97706',
            }, function () {
                form.submit();
            });
        });
    });

    const checkboxes = document.querySelectorAll('.message-checkbox');
    const selectionBar = document.getElementById('selectionBar');
    const selectedCount = document.getElementById('selectedCount');
    const bulkDeleteForm = document.getElementById('bulkDeleteForm');
    const cancelSelectionBtn = document.getElementById('cancelSelectionBtn');

    function updateSelectionBar() {
        const total = document.querySelectorAll('.message-checkbox:checked').length;

        selectedCount.textContent = total;
        selectionBar.classList.toggle('hidden', total === 0);
    }

    checkboxes.forEach((checkbox) => {
        checkbox.addEventListener('change', updateSelectionBar);
    });

    cancelSelectionBtn?.addEventListener('click', function () {
        checkboxes.forEach((checkbox) => checkbox.checked = false);
        updateSelectionBar();
    });

    bulkDeleteForm?.addEventListener('submit', function (event) {
        event.preventDefault();

        const total = document.querySelectorAll('.message-checkbox:checked').length;

        if (total === 0) {
            Swal.fire({
                title: 'Selecciona mensajes',
                text: 'Marca al menos un mensaje para eliminar.',
                icon: 'info',
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#692C93',
                background: '#FFFFFF',
                color: '#1E293B',
                customClass: {
                    popup: 'deei-alert-popup',
                    title: 'deei-alert-title',
                    htmlContainer: 'deei-alert-text',
                    confirmButton: 'deei-alert-confirm',
                }
            });

            return;
        }

        deeiConfirm({
            title: '¿Eliminar mensajes seleccionados?',
            text: 'Se eliminarán ' + total + (total === 1 ? ' mensaje.' : ' mensajes.'),
            icon: 'warning',
            confirmButtonText: 'Sí, eliminar',
            confirmButtonColor: '#DC2626',
        }, function () {
            bulkDeleteForm.submit();
        });
    });
</script>
</x-app-layout>