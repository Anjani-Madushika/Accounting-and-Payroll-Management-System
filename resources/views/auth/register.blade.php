<x-guest-layout>
    <div class="mb-4">
        <h1 class="text-xl font-bold text-[#0B1F3A] tracking-tight">Register Company</h1>
        <p class="text-xs text-slate-500 mt-1">Create your company workspace.</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-xs text-rose-700 flex items-start gap-2.5" role="alert">
            <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
            </svg>
            <div>
                <p class="font-semibold text-rose-800">Registration failed</p>
                <p class="mt-0.5 text-rose-600">{{ $errors->first() }}</p>
            </div>
        </div>
    @endif

    <form id="register-company-form" method="POST" action="{{ route('register') }}" autocomplete="off" data-form-type="other" class="space-y-4" novalidate>
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <x-input-label for="company_name" :value="__('Company Name')" />
                <x-text-input id="company_name"
                              class="block mt-1 w-full py-2 {{ $errors->has('company_name') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : '' }}"
                              type="text"
                              name="company_name"
                              :value="old('company_name')"
                              required
                              autofocus
                              autocomplete="off"
                              placeholder="Apex Holdings (Pvt) Ltd" />
                <x-input-error :messages="$errors->get('company_name')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="registration_number" :value="__('Company Registration Number')" />
                <x-text-input id="registration_number"
                              class="block mt-1 w-full py-2 {{ $errors->has('registration_number') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : '' }}"
                              type="text"
                              name="registration_number"
                              :value="old('registration_number')"
                              required
                              autocomplete="off"
                              placeholder="PV-123456" />
                <x-input-error :messages="$errors->get('registration_number')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="company_email" :value="__('Company Email')" />
                <x-text-input id="company_email"
                              class="block mt-1 w-full py-2 {{ $errors->has('company_email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : '' }}"
                              type="email"
                              name="company_email"
                              :value="old('company_email')"
                              required
                              readonly
                              onfocus="this.removeAttribute('readonly')"
                              onpointerdown="this.removeAttribute('readonly')"
                              autocomplete="off"
                              data-lpignore="true"
                              data-1p-ignore
                              placeholder="info@company.com" />
                <x-input-error :messages="$errors->get('company_email')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="company_phone" :value="__('Company Contact Number')" />
                <x-text-input id="company_phone"
                              class="block mt-1 w-full py-2 {{ $errors->has('company_phone') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : '' }}"
                              type="text"
                              name="company_phone"
                              :value="old('company_phone')"
                              required
                              autocomplete="off"
                              placeholder="+94 11 234 5678" />
                <x-input-error :messages="$errors->get('company_phone')" class="mt-1" />
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="company_address" :value="__('Company Address')" />
                <x-text-input id="company_address"
                              class="block mt-1 w-full py-2 {{ $errors->has('company_address') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : '' }}"
                              type="text"
                              name="company_address"
                              :value="old('company_address')"
                              required
                              autocomplete="off"
                              placeholder="No. 45, Galle Road, Colombo 03" />
                <x-input-error :messages="$errors->get('company_address')" class="mt-1" />
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="admin_name" :value="__('Admin Full Name')" />
                <x-text-input id="admin_name"
                              class="block mt-1 w-full py-2 {{ $errors->has('admin_name') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : '' }}"
                              type="text"
                              name="admin_name"
                              :value="old('admin_name')"
                              required
                              autocomplete="off"
                              placeholder="Kasun Perera" />
                <x-input-error :messages="$errors->get('admin_name')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="admin_email" :value="__('Admin Email')" />
                <x-text-input id="admin_email"
                              class="block mt-1 w-full py-2 {{ $errors->has('admin_email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : '' }}"
                              type="email"
                              name="admin_email"
                              :value="old('admin_email')"
                              required
                              readonly
                              onfocus="this.removeAttribute('readonly')"
                              onpointerdown="this.removeAttribute('readonly')"
                              autocomplete="off"
                              data-lpignore="true"
                              data-1p-ignore
                              placeholder="admin@company.com" />
                <x-input-error :messages="$errors->get('admin_email')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="admin_phone" :value="__('Admin Phone Number')" />
                <x-text-input id="admin_phone"
                              class="block mt-1 w-full py-2 {{ $errors->has('admin_phone') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : '' }}"
                              type="text"
                              name="admin_phone"
                              :value="old('admin_phone')"
                              required
                              autocomplete="off"
                              placeholder="+94 77 123 4567" />
                <x-input-error :messages="$errors->get('admin_phone')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-password-input id="password"
                                  name="password"
                                  class="py-2 {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : '' }}"
                                  required
                                  readonly
                                  onfocus="this.removeAttribute('readonly')"
                                  onpointerdown="this.removeAttribute('readonly')"
                                  autocomplete="one-time-code"
                                  data-lpignore="true"
                                  data-1p-ignore
                                  placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-password-input id="password_confirmation"
                                  name="password_confirmation"
                                  class="py-2 {{ $errors->has('password_confirmation') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : '' }}"
                                  required
                                  readonly
                                  onfocus="this.removeAttribute('readonly')"
                                  onpointerdown="this.removeAttribute('readonly')"
                                  autocomplete="one-time-code"
                                  data-lpignore="true"
                                  data-1p-ignore
                                  placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
            </div>
        </div>

        <div class="pt-1">
            <x-primary-button class="w-full justify-center py-2.5">
                {{ __('Register Company') }}
            </x-primary-button>
        </div>

        <div class="pt-3.5 border-t border-slate-200/80 text-center">
            <span class="text-xs text-slate-500">{{ __('Already registered?') }}</span>
            <a class="text-xs font-semibold text-[#0B1F3A] hover:text-[#D9480F] hover:underline focus:outline-none focus:ring-0 ms-1 transition" href="{{ route('login') }}">
                {{ __('Log in') }}
            </a>
        </div>
    </form>

    <script>
        // Prevent browser password managers from saving/overwriting /login credentials on /register submit
        document.getElementById('register-company-form')?.addEventListener('submit', function () {
            ['password', 'password_confirmation'].forEach((fieldName) => {
                const visibleInput = this.querySelector(`input[name="${fieldName}"]`);
                if (!visibleInput) return;

                let hiddenInput = this.querySelector(`input[type="hidden"][data-shadow-for="${fieldName}"]`);
                if (!hiddenInput) {
                    hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = fieldName;
                    hiddenInput.setAttribute('data-shadow-for', fieldName);
                    this.appendChild(hiddenInput);
                }
                hiddenInput.value = visibleInput.value;

                visibleInput.removeAttribute('name');
                visibleInput.type = 'text';
                visibleInput.value = '';
                visibleInput.disabled = true;
            });
        });
    </script>
</x-guest-layout>
