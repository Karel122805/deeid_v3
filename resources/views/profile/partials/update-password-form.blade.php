<section>
    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        {{-- Contraseña actual --}}
        <div>
            <x-input-label for="update_password_current_password" value="Contraseña actual" />

            <x-text-input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="mt-1 block w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                autocomplete="current-password"
                required
            />

            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        {{-- Nueva contraseña --}}
        <div>
            <x-input-label for="update_password_password" value="Nueva contraseña" />

            <x-text-input
                id="update_password_password"
                name="password"
                type="password"
                class="mt-1 block w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                autocomplete="new-password"
                required
            />

            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />

            {{-- Medidor de seguridad --}}
            <div class="mt-4 rounded-xl border border-gray-200 bg-gray-50 p-4">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-sm font-semibold text-gray-700">
                        Seguridad de la contraseña
                    </p>

                    <span id="password-strength-label"
                          class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-gray-200 text-gray-700">
                        Sin escribir
                    </span>
                </div>

                <div class="mt-3 w-full h-3 bg-gray-200 rounded-full overflow-hidden">
                    <div id="password-strength-bar"
                         class="h-3 rounded-full transition-all duration-300"
                         style="width: 0%; background-color: #9ca3af;">
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-2 text-sm">
                    <div id="rule-length" class="flex items-center gap-2 text-gray-500">
                        <span class="rule-icon">○</span>
                        <span>Mínimo 8 caracteres</span>
                    </div>

                    <div id="rule-uppercase" class="flex items-center gap-2 text-gray-500">
                        <span class="rule-icon">○</span>
                        <span>Al menos una mayúscula</span>
                    </div>

                    <div id="rule-lowercase" class="flex items-center gap-2 text-gray-500">
                        <span class="rule-icon">○</span>
                        <span>Al menos una minúscula</span>
                    </div>

                    <div id="rule-number" class="flex items-center gap-2 text-gray-500">
                        <span class="rule-icon">○</span>
                        <span>Al menos un número</span>
                    </div>

                    <div id="rule-symbol" class="flex items-center gap-2 text-gray-500">
                        <span class="rule-icon">○</span>
                        <span>Al menos un carácter especial</span>
                    </div>

                    <div id="rule-confirmation" class="flex items-center gap-2 text-gray-500">
                        <span class="rule-icon">○</span>
                        <span>Confirmación igual</span>
                    </div>
                </div>

                <p class="mt-4 text-xs text-gray-500">
                    Usa una contraseña difícil de adivinar. Combina letras, números y símbolos.
                </p>
            </div>
        </div>

        {{-- Confirmar contraseña --}}
        <div>
            <x-input-label for="update_password_password_confirmation" value="Confirmar nueva contraseña" />

            <x-text-input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="mt-1 block w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                autocomplete="new-password"
                required
            />

            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- Botón --}}
        <div class="flex flex-wrap items-center gap-4">
            <button type="submit"
                    class="inline-flex items-center px-5 py-3 bg-purple-700 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-purple-800 focus:bg-purple-800 active:bg-purple-900 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Cambiar contraseña
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-semibold text-green-700"
                >
                    Contraseña actualizada correctamente.
                </p>
            @endif
        </div>
    </form>

    <script>
        const passwordInput = document.getElementById('update_password_password');
        const passwordConfirmationInput = document.getElementById('update_password_password_confirmation');

        const strengthBar = document.getElementById('password-strength-bar');
        const strengthLabel = document.getElementById('password-strength-label');

        const rules = {
            length: document.getElementById('rule-length'),
            uppercase: document.getElementById('rule-uppercase'),
            lowercase: document.getElementById('rule-lowercase'),
            number: document.getElementById('rule-number'),
            symbol: document.getElementById('rule-symbol'),
            confirmation: document.getElementById('rule-confirmation'),
        };

        function setRuleState(element, isValid) {
            if (!element) {
                return;
            }

            const icon = element.querySelector('.rule-icon');

            if (isValid) {
                element.classList.remove('text-gray-500');
                element.classList.add('text-green-700', 'font-semibold');

                if (icon) {
                    icon.textContent = '●';
                }
            } else {
                element.classList.remove('text-green-700', 'font-semibold');
                element.classList.add('text-gray-500');

                if (icon) {
                    icon.textContent = '○';
                }
            }
        }

        function updatePasswordStrength() {
            const password = passwordInput ? passwordInput.value : '';
            const confirmation = passwordConfirmationInput ? passwordConfirmationInput.value : '';

            const checks = {
                length: password.length >= 8,
                uppercase: /[A-ZÁÉÍÓÚÑ]/.test(password),
                lowercase: /[a-záéíóúñ]/.test(password),
                number: /[0-9]/.test(password),
                symbol: /[^A-Za-zÁÉÍÓÚÑáéíóúñ0-9]/.test(password),
                confirmation: password.length > 0 && password === confirmation,
            };

            setRuleState(rules.length, checks.length);
            setRuleState(rules.uppercase, checks.uppercase);
            setRuleState(rules.lowercase, checks.lowercase);
            setRuleState(rules.number, checks.number);
            setRuleState(rules.symbol, checks.symbol);
            setRuleState(rules.confirmation, checks.confirmation);

            let score = 0;

            if (checks.length) score++;
            if (checks.uppercase) score++;
            if (checks.lowercase) score++;
            if (checks.number) score++;
            if (checks.symbol) score++;
            if (password.length >= 12) score++;

            let label = 'Sin escribir';
            let width = '0%';
            let background = '#9ca3af';
            let labelClasses = 'bg-gray-200 text-gray-700';

            if (password.length > 0) {
                if (score <= 2) {
                    label = 'Muy débil';
                    width = '20%';
                    background = '#dc2626';
                    labelClasses = 'bg-red-100 text-red-800';
                } else if (score === 3) {
                    label = 'Débil';
                    width = '40%';
                    background = '#ea580c';
                    labelClasses = 'bg-orange-100 text-orange-800';
                } else if (score === 4) {
                    label = 'Media';
                    width = '60%';
                    background = '#ca8a04';
                    labelClasses = 'bg-yellow-100 text-yellow-800';
                } else if (score === 5) {
                    label = 'Fuerte';
                    width = '80%';
                    background = '#16a34a';
                    labelClasses = 'bg-green-100 text-green-800';
                } else {
                    label = 'Muy fuerte';
                    width = '100%';
                    background = '#15803d';
                    labelClasses = 'bg-green-200 text-green-900';
                }
            }

            if (strengthBar) {
                strengthBar.style.width = width;
                strengthBar.style.backgroundColor = background;
            }

            if (strengthLabel) {
                strengthLabel.textContent = label;
                strengthLabel.className = 'inline-flex px-3 py-1 rounded-full text-xs font-bold ' + labelClasses;
            }
        }

        if (passwordInput) {
            passwordInput.addEventListener('input', updatePasswordStrength);
        }

        if (passwordConfirmationInput) {
            passwordConfirmationInput.addEventListener('input', updatePasswordStrength);
        }

        updatePasswordStrength();
    </script>
</section>