<x-app-layout>
    <div class="min-h-screen bg-[#F6F0FB]">
        <div class="bg-[#692C93]">
            <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-black text-white">Usuarios bloqueados</h1>
            </div>
        </div>

        <div class="mx-auto -mt-6 max-w-5xl px-4 pb-12 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-[#E8D8F2] bg-white p-6 shadow-xl">
                <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F1E3FA]">
                            <img src="{{ asset('img/deei.png') }}" alt="DEEI" class="h-8 w-8 object-contain">
                        </div>
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.25em] text-[#692C93]">DEEI V3</p>
                            <h2 class="text-xl font-black text-slate-900">Lista de bloqueados</h2>
                        </div>
                    </div>

                    <a href="{{ route('messages.index') }}"
                       class="rounded-2xl border border-[#E8D8F2] bg-white px-5 py-3 text-sm font-black uppercase tracking-wide text-slate-700 hover:bg-[#F6F0FB]">
                        Volver a mensajes
                    </a>
                </div>

                @if (session('success'))
                    <div class="mb-5 rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-bold text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($blockedUsers->count())
                    <div class="space-y-4">
                        @foreach ($blockedUsers as $user)
                            <div class="flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-[#E8D8F2] bg-[#FBF8FE] p-5">
                                <div class="flex items-center gap-4">
                                    <div class="h-14 w-14 overflow-hidden rounded-2xl border border-[#E8D8F2] bg-[#F1E3FA]">
                                        @if ($user->image)
                                            <img src="{{ asset('storage/' . $user->image) }}"
                                                 alt="{{ $user->fullName() }}"
                                                 class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-lg font-black text-[#692C93]">
                                                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                            </div>
                                        @endif
                                    </div>

                                    <div>
                                        <h3 class="font-black text-slate-900">
                                            {{ $user->fullName() }}
                                        </h3>
                                        <p class="text-sm font-bold text-slate-500">
                                            Este usuario no puede enviarte mensajes privados.
                                        </p>
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('messages.unblock', $user) }}">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="rounded-2xl border border-green-200 bg-green-50 px-5 py-3 text-sm font-black uppercase tracking-wide text-green-700 hover:bg-green-100">
                                        Desbloquear
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-3xl border border-dashed border-[#E8D8F2] bg-[#FBF8FE] p-10 text-center">
                        <h3 class="text-lg font-black text-slate-900">No tienes usuarios bloqueados</h3>
                        <p class="mt-2 text-sm font-medium text-slate-500">
                            Cuando bloquees a alguien, aparecerá en esta lista para que puedas desbloquearlo después.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>