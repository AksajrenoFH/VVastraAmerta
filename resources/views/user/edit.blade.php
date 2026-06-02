<x-app-layout>
    <div class="mb-8">
        <h1 class="text-4xl font-800 text-[#1F2A44] tracking-tight mb-2">Edit Pelanggan,
            <span class="font-bold">{{ $customers->shortname }}</span>
        </h1>
        <p class="text-[#1F2A44]/60 font-semibold">Masukkan informasi detail untuk mengedit pelanggan.</p>
    </div>

    <div class="bg-white/80 backdrop-blur-md p-8 rounded-[32px] shadow-sm border border-[#F7DD7D]/30">
        <form action="{{ route('user.update', $customers->user_id) }}" method="POST" class="space-y-6" id="editForm">
            @csrf
            @method('PUT')

            <!-- buat yaitulah. login -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-5">
                    <h3 class="text-xl font-800 text-[#1F2A44] flex items-center gap-2 border-b border-gray-100 pb-3">
                        <i class="ri-user-settings-line text-[#427AB5]"></i> Informasi Akun
                    </h3>

                    <div>
                        <label for="name" class="block text-sm font-bold text-[#1F2A44] mb-2">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $customers->user->name) }}" required
                            class="w-full bg-gray-50 border border-gray-200 text-[#1F2A44] text-sm rounded-2xl focus:ring-[#427AB5] focus:border-[#427AB5] block p-3.5 transition-all outline-none"
                            placeholder="Masukkan nama lengkap">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-bold text-[#1F2A44] mb-2">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $customers->user->email) }}" required
                            class="w-full bg-gray-50 border border-gray-200 text-[#1F2A44] text-sm rounded-2xl focus:ring-[#427AB5] focus:border-[#427AB5] block p-3.5 transition-all outline-none"
                            placeholder="contoh@email.com">
                    </div>

                    <div>
                        <div class="flex justify-between">
                            <label for="password" class="block text-sm font-bold text-[#1F2A44] mb-2">Password
                                (Kosongkan
                                jika tidak ingin diubah)</label>
                            <span class="text-gray-400 text-sm font-bold">Min. 8 huruf</span>
                        </div>
                        <div class="relative">
                            <input type="password" id="password" name="password" minlength="8"
                                class="w-full bg-gray-50 border border-gray-200 text-[#1F2A44] text-sm rounded-2xl focus:ring-[#427AB5] focus:border-[#427AB5] block p-3.5 pr-10 transition-all outline-none"
                                placeholder="••••••••" autocomplete="new-password">
                            <i id="togglePassword"
                                class="ri-eye-line absolute right-4 top-1/2 -translate-y-1/2 text-[#1F2A44] cursor-pointer"></i>
                        </div>
                    </div>
                </div>

                <!-- data si pelangagn -->
                <div class="space-y-5">
                    <h3 class="text-xl font-800 text-[#1F2A44] flex items-center gap-2 border-b border-gray-100 pb-3">
                        <i class="ri-profile-line text-[#427AB5]"></i> Detail Pelanggan
                    </h3>

                    <div>
                        <label for="shortname" class="block text-sm font-bold text-[#1F2A44] mb-2">Nama
                            Panggilan</label>
                        <input type="text" id="shortname" name="shortname"
                            value="{{ old('shortname', $customers->shortname) }}" required
                            class="w-full bg-gray-50 border border-gray-200 text-[#1F2A44] text-sm rounded-2xl focus:ring-[#427AB5] focus:border-[#427AB5] block p-3.5 transition-all outline-none"
                            placeholder="Nama panggilan">
                    </div>

                    <div>
                        <label for="phone_number" class="block text-sm font-bold text-[#1F2A44] mb-2">Nomor
                            Telepon</label>

                        <input type="hidden" name="full_phone_number" id="full_phone_number">

                        <div class="relative">
                            <input type="tel" id="phone_number" name="phone_number"
                                value="{{ old('phone_number', $customers->phone_number) }}" required
                                class="w-full bg-gray-50 border border-gray-200 text-[#1F2A44] text-sm rounded-2xl focus:ring-[#427AB5] focus:border-[#427AB5] block p-3.5 transition-all outline-none"
                                placeholder="8xx-xxxx-xxxx">
                        </div>
                        <p id="phone-error" class="text-red-500 text-xs font-semibold mt-1.5 hidden">Nomor telepon tidak valid untuk negara yang dipilih.</p>
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-bold text-[#1F2A44] mb-2">Alamat Lengkap</label>
                        <textarea id="address" name="address" rows="3" required
                            class="w-full bg-gray-50 border border-gray-200 text-[#1F2A44] text-sm rounded-2xl focus:ring-[#427AB5] focus:border-[#427AB5] block p-3.5 transition-all outline-none resize-none"
                            placeholder="Masukkan alamat lengkap pelanggan...">{{ old('address', $customers->address) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-gray-100">
                <a href="{{ route('user.index') }}"
                    class="px-6 py-3.5 rounded-2xl font-bold text-gray-500 bg-gray-100 hover:bg-gray-200 transition-all">
                    Kembali
                </a>
                <button type="submit" id="submitBtn"
                    class="bg-[#427AB5] text-white px-8 py-3.5 rounded-2xl font-bold flex items-center gap-2 shadow-lg hover:scale-105 transition-all">
                    <i class="ri-save-3-line text-[#F7DD7D] text-xl"></i> Simpan Data
                </button>
            </div>
        </form>
    </div>

    <script>
        const password = document.getElementById('password');
        const togglepw = document.getElementById('togglePassword');

        togglepw.addEventListener('click', function () {
            if (password.type === 'password') {
                password.type = 'text';
                password.placeholder = 'password'
                togglepw.classList.remove('ri-eye-line');
                togglepw.classList.add('ri-eye-off-line');
            } else {
                password.type = 'password';
                password.placeholder = '••••••••'
                togglepw.classList.remove('ri-eye-off-line');
                togglepw.classList.add('ri-eye-line');
            }
        })

        const phoneInput = document.getElementById('phone_number');
        const phoneError = document.getElementById('phone-error');
        const hiddenPhoneInput = document.getElementById('full_phone_number');

        const iti = window.intlTelInput(phoneInput, {
            initialCountry: 'id',
            separateDialCode: true,
            countrySearch: true,
            utilsScript:
                "https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.0/build/js/utils.js",
        });

        const form = document.getElementById('editForm');
        const submitBtn = document.getElementById('submitBtn');

        function validateForm() {
            let isPhoneValid = false;
            
            if (phoneInput.value.trim() === "") {
                isPhoneValid = false;
                phoneError.classList.add('hidden');
                phoneInput.classList.remove('border-red-500');
                hiddenPhoneInput.value = "";
            } else if (window.intlTelInputUtils) {
                isPhoneValid = iti.isValidNumber();
                if (isPhoneValid) {
                    phoneError.classList.add('hidden');
                    phoneInput.classList.remove('border-red-500');
                    hiddenPhoneInput.value = iti.getNumber();
                } else {
                    phoneError.classList.remove('hidden');
                    phoneInput.classList.add('border-red-500');
                    hiddenPhoneInput.value = "";
                }
            } else {
                // Fallback before utilsScript loads
                isPhoneValid = phoneInput.value.trim().length >= 8;
                phoneError.classList.add('hidden');
                phoneInput.classList.remove('border-red-500');
                
                const countryData = iti.getSelectedCountryData();
                const dialCode = countryData ? countryData.dialCode : "62";
                hiddenPhoneInput.value = "+" + dialCode + phoneInput.value.replace(/\D/g, "");
            }

            if (form.checkValidity() && isPhoneValid) {
                submitBtn.removeAttribute('disabled');
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed')
            } else {
                submitBtn.setAttribute('disabled', 'disabled');
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed')
            }
        }

        form.addEventListener('input', validateForm);
        phoneInput.addEventListener('countrychange', validateForm);

        form.addEventListener('submit', function () {
            if (window.intlTelInputUtils && iti.isValidNumber()) {
                hiddenPhoneInput.value = iti.getNumber();
            }
        });

        // Check on initial load
        setTimeout(validateForm, 100);
    </script>
</x-app-layout>