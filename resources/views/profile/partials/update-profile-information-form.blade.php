<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post"
          action="{{ route('profile.update') }}"
          enctype="multipart/form-data"
          class="space-y-6"
          id="profile-information-form">
        @csrf
        @method('patch')

        {{-- Foto de perfil --}}
        <div>
            <x-input-label for="image" value="Foto de perfil" />

            <div class="mt-3 grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Vista previa circular --}}
                <div class="flex flex-col items-center">
                    <div class="relative w-56 h-56 rounded-full overflow-hidden bg-gray-200 border-4 border-purple-200 shadow">
                        <canvas id="profile-preview-canvas"
                                width="300"
                                height="300"
                                class="w-full h-full">
                        </canvas>

                        <div id="profile-preview-placeholder"
                             class="absolute inset-0 flex items-center justify-center bg-gray-100">
                            @if (!empty($user->image))
                                <img src="{{ asset('storage/' . $user->image) }}"
                                     alt="{{ $user->name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <svg class="w-24 h-24 text-gray-400"
                                     fill="currentColor"
                                     viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                          clip-rule="evenodd" />
                                </svg>
                            @endif
                        </div>
                    </div>

                    <p class="mt-3 text-xs text-gray-500 text-center">
                        Arrastra la imagen dentro del círculo para acomodarla.
                    </p>
                </div>

                {{-- Controles --}}
                <div class="space-y-4">
                    <div>
                        <input id="image"
                               name="image"
                               type="file"
                               accept="image/jpeg,image/png,image/jpg,image/webp"
                               class="block w-full text-sm text-gray-700 border border-gray-300 rounded-md cursor-pointer bg-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">

                        <input type="hidden"
                               id="cropped_image"
                               name="cropped_image">

                        <p class="mt-2 text-xs text-gray-500">
                            Formatos permitidos: JPG, JPEG, PNG o WEBP. Tamaño máximo: 4 MB.
                        </p>

                        <x-input-error class="mt-2" :messages="$errors->get('image')" />
                        <x-input-error class="mt-2" :messages="$errors->get('cropped_image')" />
                    </div>

                    <div id="profile-crop-controls" class="hidden space-y-4">
                        <div>
                            <label for="zoom_range" class="block text-sm font-medium text-gray-700">
                                Tamaño de la imagen
                            </label>

                            <input id="zoom_range"
                                   type="range"
                                   min="1"
                                   max="3"
                                   step="0.01"
                                   value="1"
                                   class="mt-2 w-full accent-purple-700">

                            <div class="flex justify-between text-xs text-gray-500 mt-1">
                                <span>Lejos</span>
                                <span>Cerca</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <button type="button"
                                    id="center_image_button"
                                    class="inline-flex items-center px-3 py-2 bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-800 transition">
                                Centrar imagen
                            </button>

                            <button type="button"
                                    id="remove_preview_button"
                                    class="inline-flex items-center px-3 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition">
                                Quitar selección
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Nombre --}}
        <div>
            <x-input-label for="name" value="Nombre" />

            <x-text-input
                id="name"
                name="name"
                type="text"
                class="mt-1 block w-full"
                :value="old('name', $user->name)"
                required
                autofocus
                autocomplete="name"
            />

            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- Correo --}}
        <div>
            <x-input-label for="email" value="Correo electrónico" />

            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-1 block w-full"
                :value="old('email', $user->email)"
                required
                autocomplete="username"
            />

            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 rounded-md border border-yellow-300 bg-yellow-50 p-4">
                    <p class="text-sm text-yellow-800">
                        Tu correo electrónico todavía no está verificado.
                    </p>

                    <button
                        form="send-verification"
                        class="mt-2 inline-flex items-center text-sm font-semibold text-purple-700 underline hover:text-purple-900 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 rounded-md"
                    >
                        Enviar correo de confirmación
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-3 text-sm font-semibold text-green-700">
                            Se envió un nuevo enlace de confirmación a tu correo electrónico.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        {{-- Botón --}}
        <div class="flex items-center gap-4">
            <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-purple-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-800 focus:bg-purple-800 active:bg-purple-900 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Guardar cambios
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-semibold text-green-700"
                >
                    Perfil actualizado correctamente.
                </p>
            @endif
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fileInput = document.getElementById('image');
            const croppedInput = document.getElementById('cropped_image');
            const canvas = document.getElementById('profile-preview-canvas');
            const placeholder = document.getElementById('profile-preview-placeholder');
            const zoomRange = document.getElementById('zoom_range');
            const controls = document.getElementById('profile-crop-controls');
            const centerButton = document.getElementById('center_image_button');
            const removeButton = document.getElementById('remove_preview_button');
            const form = document.getElementById('profile-information-form');

            if (!fileInput || !canvas || !croppedInput) {
                return;
            }

            const ctx = canvas.getContext('2d');

            let image = new Image();
            let hasImage = false;
            let scale = 1;
            let offsetX = 0;
            let offsetY = 0;
            let isDragging = false;
            let lastX = 0;
            let lastY = 0;

            function clearCanvas() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
            }

            function drawImage() {
                if (!hasImage) {
                    return;
                }

                clearCanvas();

                const canvasSize = canvas.width;
                const imageRatio = image.width / image.height;

                let baseWidth;
                let baseHeight;

                if (image.width < image.height) {
                    baseWidth = canvasSize;
                    baseHeight = canvasSize / imageRatio;
                } else {
                    baseHeight = canvasSize;
                    baseWidth = canvasSize * imageRatio;
                }

                const drawWidth = baseWidth * scale;
                const drawHeight = baseHeight * scale;

                const minX = canvasSize - drawWidth;
                const maxX = 0;
                const minY = canvasSize - drawHeight;
                const maxY = 0;

                if (drawWidth <= canvasSize) {
                    offsetX = (canvasSize - drawWidth) / 2;
                } else {
                    offsetX = Math.min(maxX, Math.max(minX, offsetX));
                }

                if (drawHeight <= canvasSize) {
                    offsetY = (canvasSize - drawHeight) / 2;
                } else {
                    offsetY = Math.min(maxY, Math.max(minY, offsetY));
                }

                ctx.save();

                ctx.beginPath();
                ctx.arc(canvasSize / 2, canvasSize / 2, canvasSize / 2, 0, Math.PI * 2);
                ctx.closePath();
                ctx.clip();

                ctx.drawImage(image, offsetX, offsetY, drawWidth, drawHeight);

                ctx.restore();

                croppedInput.value = canvas.toDataURL('image/png');
            }

            function centerImage() {
                const canvasSize = canvas.width;
                const imageRatio = image.width / image.height;

                let baseWidth;
                let baseHeight;

                if (image.width < image.height) {
                    baseWidth = canvasSize;
                    baseHeight = canvasSize / imageRatio;
                } else {
                    baseHeight = canvasSize;
                    baseWidth = canvasSize * imageRatio;
                }

                const drawWidth = baseWidth * scale;
                const drawHeight = baseHeight * scale;

                offsetX = (canvasSize - drawWidth) / 2;
                offsetY = (canvasSize - drawHeight) / 2;

                drawImage();
            }

            fileInput.addEventListener('change', function (event) {
                const file = event.target.files[0];

                if (!file) {
                    return;
                }

                if (!file.type.startsWith('image/')) {
                    alert('Selecciona una imagen válida.');
                    fileInput.value = '';
                    return;
                }

                const reader = new FileReader();

                reader.onload = function (readerEvent) {
                    image = new Image();

                    image.onload = function () {
                        hasImage = true;
                        scale = 1;
                        zoomRange.value = 1;

                        placeholder.classList.add('hidden');
                        controls.classList.remove('hidden');

                        centerImage();
                    };

                    image.src = readerEvent.target.result;
                };

                reader.readAsDataURL(file);
            });

            zoomRange.addEventListener('input', function () {
                if (!hasImage) {
                    return;
                }

                scale = parseFloat(zoomRange.value);
                drawImage();
            });

            centerButton.addEventListener('click', function () {
                if (!hasImage) {
                    return;
                }

                centerImage();
            });

            removeButton.addEventListener('click', function () {
                fileInput.value = '';
                croppedInput.value = '';
                hasImage = false;
                clearCanvas();
                placeholder.classList.remove('hidden');
                controls.classList.add('hidden');
            });

            canvas.addEventListener('mousedown', function (event) {
                if (!hasImage) {
                    return;
                }

                isDragging = true;
                lastX = event.offsetX;
                lastY = event.offsetY;
            });

            canvas.addEventListener('mousemove', function (event) {
                if (!isDragging || !hasImage) {
                    return;
                }

                const dx = event.offsetX - lastX;
                const dy = event.offsetY - lastY;

                offsetX += dx;
                offsetY += dy;

                lastX = event.offsetX;
                lastY = event.offsetY;

                drawImage();
            });

            canvas.addEventListener('mouseup', function () {
                isDragging = false;
            });

            canvas.addEventListener('mouseleave', function () {
                isDragging = false;
            });

            canvas.addEventListener('touchstart', function (event) {
                if (!hasImage) {
                    return;
                }

                isDragging = true;

                const rect = canvas.getBoundingClientRect();
                const touch = event.touches[0];

                lastX = touch.clientX - rect.left;
                lastY = touch.clientY - rect.top;
            });

            canvas.addEventListener('touchmove', function (event) {
                if (!isDragging || !hasImage) {
                    return;
                }

                event.preventDefault();

                const rect = canvas.getBoundingClientRect();
                const touch = event.touches[0];

                const currentX = touch.clientX - rect.left;
                const currentY = touch.clientY - rect.top;

                const dx = currentX - lastX;
                const dy = currentY - lastY;

                offsetX += dx;
                offsetY += dy;

                lastX = currentX;
                lastY = currentY;

                drawImage();
            }, { passive: false });

            canvas.addEventListener('touchend', function () {
                isDragging = false;
            });

            form.addEventListener('submit', function () {
                if (hasImage) {
                    drawImage();
                }
            });
        });
    </script>
</section>