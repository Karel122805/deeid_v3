<x-app-layout>
    <div class="min-h-screen bg-[#F6F0FB]">
        <div class="bg-[#692C93]">
            <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-black text-white">Nuevo mensaje privado</h1>
            </div>
        </div>

        <div class="mx-auto -mt-6 max-w-4xl px-4 pb-12 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-[#E8D8F2] bg-white p-6 shadow-xl">
                <div class="mb-6 flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F1E3FA]">
                        <img src="{{ asset('img/deei.png') }}" alt="DEEI" class="h-8 w-8 object-contain">
                    </div>
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.25em] text-[#692C93]">DEEI V3</p>
                        <h2 class="text-xl font-black text-slate-900">Enviar mensaje</h2>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-bold text-red-700">
                        Revisa la información del formulario.
                    </div>
                @endif

                <form method="POST" action="{{ route('messages.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="receiver_id" class="mb-2 block text-sm font-black text-slate-700">
                            Para
                        </label>

                        <select id="receiver_id"
                                name="receiver_id"
                                class="w-full rounded-2xl border-[#E8D8F2] bg-[#FBF8FE] text-sm font-bold text-slate-700 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                required>
                            <option value="">Selecciona un usuario</option>

                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @selected(old('receiver_id') == $user->id)>
    {{ $user->fullName() }}
</option>
                            @endforeach
                        </select>

                        @error('receiver_id')
                            <p class="mt-2 text-sm font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="body" class="mb-2 block text-sm font-black text-slate-700">
                            Mensaje
                        </label>

                        <textarea id="body"
                                  name="body"
                                  rows="7"
                                  class="w-full rounded-2xl border-[#E8D8F2] bg-[#FBF8FE] text-sm font-medium text-slate-700 shadow-sm focus:border-[#692C93] focus:ring-[#692C93]"
                                  placeholder="Escribe tu mensaje privado..."
                                  required>{{ old('body') }}</textarea>

                        @error('body')
                            <p class="mt-2 text-sm font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#E8D8F2] pt-5">
                        <a href="{{ route('messages.index') }}"
                           class="rounded-2xl border border-[#E8D8F2] bg-white px-5 py-3 text-sm font-black uppercase tracking-wide text-slate-600 transition hover:bg-[#F6F0FB]">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="rounded-2xl bg-[#692C93] px-6 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg transition hover:bg-[#4B1F69]">
                            Enviar mensaje
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>