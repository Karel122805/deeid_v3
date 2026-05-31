<x-app-layout>
    <div class="min-h-screen bg-[#F6F0FB]">
        <div class="bg-[#692C93]">
            <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-black text-white">Mensajes privados</h1>
            </div>
        </div>

        <div class="mx-auto -mt-6 max-w-5xl px-4 pb-12 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl border border-[#E8D8F2] bg-white shadow-xl">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#E8D8F2] p-6">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F1E3FA]">
                            <img src="{{ asset('img/deei.png') }}" alt="DEEI" class="h-8 w-8 object-contain">
                        </div>
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.25em] text-[#692C93]">DEEI V3</p>
                            <h2 class="text-xl font-black text-slate-900">Chats</h2>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('messages.blocked') }}"
                           class="rounded-2xl border border-[#E8D8F2] bg-white px-5 py-3 text-sm font-black uppercase text-slate-700 hover:bg-[#F6F0FB]">
                            Bloqueados
                        </a>

                        <a href="{{ route('messages.create') }}"
                           class="rounded-2xl bg-[#692C93] px-5 py-3 text-sm font-black uppercase text-white hover:bg-[#4B1F69]">
                            Nuevo mensaje
                        </a>
                    </div>
                </div>

                @if (session('success'))
                    <div class="mx-6 mt-5 rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-bold text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mx-6 mt-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-bold text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($conversations->count())
                    <div class="divide-y divide-[#E8D8F2]">
                        @foreach ($conversations as $conversation)
                            @php
                                $otherUser = $conversation->users->where('id', '!=', auth()->id())->first();
                                $lastMessage = $conversation->latestMessage;

                                $unreadCount = $conversation->messages()
                                    ->where('receiver_id', auth()->id())
                                    ->whereNull('read_at')
                                    ->count();

                                $isUnread = $unreadCount > 0;
                            @endphp

                            <a href="{{ route('messages.show', $conversation) }}"
                               class="block bg-white px-6 py-5 transition hover:bg-[#FBF8FE]">
                                <div class="flex items-center gap-4">
                                    <div class="relative h-14 w-14 shrink-0 overflow-hidden rounded-full border border-[#E8D8F2] bg-[#F1E3FA]">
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

                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <h3 class="truncate text-base {{ $isUnread ? 'font-black text-slate-950' : 'font-bold text-slate-800' }}">
                                                    {{ $otherUser?->fullName() ?? 'Usuario no disponible' }}
                                                </h3>

                                                <p class="mt-1 truncate text-sm {{ $isUnread ? 'font-black text-slate-900' : 'font-medium text-slate-500' }}">
                                                    @if ($lastMessage)
                                                        @if ((int) $lastMessage->sender_id === (int) auth()->id())
                                                            <span class="font-bold text-slate-500">Tú:</span>
                                                        @endif

                                                        {{ $lastMessage->body }}
                                                    @else
                                                        Aún no hay mensajes.
                                                    @endif
                                                </p>

                                                <div class="mt-2 flex flex-wrap gap-2">
                                                    @if ($conversation->isPending())
                                                        <span class="rounded-full bg-yellow-100 px-3 py-1 text-[11px] font-black uppercase text-yellow-700">
                                                            Solicitud pendiente
                                                        </span>
                                                    @elseif ($conversation->isAccepted())
                                                        <span class="rounded-full bg-green-100 px-3 py-1 text-[11px] font-black uppercase text-green-700">
                                                            Activa
                                                        </span>
                                                    @elseif ($conversation->isRejected())
                                                        <span class="rounded-full bg-red-100 px-3 py-1 text-[11px] font-black uppercase text-red-700">
                                                            Rechazada
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="flex shrink-0 flex-col items-end gap-2">
                                                @if ($conversation->last_message_at)
                                                    <span class="text-xs {{ $isUnread ? 'font-black text-[#692C93]' : 'font-bold text-slate-400' }}"
                                                          data-local-datetime="{{ $conversation->last_message_at->toIso8601String() }}">
                                                        {{ $conversation->last_message_at->format('d/m/Y H:i') }}
                                                    </span>
                                                @endif

                                                @if ($isUnread)
                                                    <span class="flex h-6 min-w-6 items-center justify-center rounded-full bg-[#692C93] px-2 text-xs font-black text-white">
                                                        {{ $unreadCount }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="border-t border-[#E8D8F2] p-6">
                        {{ $conversations->links() }}
                    </div>
                @else
                    <div class="p-10 text-center">
                        <h3 class="text-lg font-black text-slate-900">Todavía no tienes chats</h3>
                        <p class="mt-2 text-sm font-medium text-slate-500">
                            Cuando envíes o recibas mensajes, aparecerán aquí como una lista de conversaciones.
                        </p>

                        <a href="{{ route('messages.create') }}"
                           class="mt-5 inline-flex rounded-2xl bg-[#692C93] px-5 py-3 text-sm font-black uppercase text-white hover:bg-[#4B1F69]">
                            Crear primer mensaje
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>