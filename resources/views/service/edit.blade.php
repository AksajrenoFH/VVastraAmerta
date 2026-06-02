<x-app-layout>
    <div class="mb-8">
        <h1 class="text-4xl font-800 text-[#1F2A44] tracking-tight mb-2">Edit Layanan,
            <span class="font-bold">{{ $service->service_name }}</span>
        </h1>
        <p class="text-[#1F2A44]/60 font-semibold">Ubah detail informasi layanan laundry.</p>
    </div>

    <div class="bg-white/80 backdrop-blur-md p-8 rounded-[32px] shadow-sm border border-[#F7DD7D]/30">
        <form action="{{ route('service.update', $service->id) }}" method="POST" class="space-y-6" id="editServiceForm">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                <h3 class="text-xl font-800 text-[#1F2A44] flex items-center gap-2 border-b border-gray-100 pb-3">
                    <i class="ri-list-settings-line text-[#427AB5]"></i> Informasi Layanan
                </h3>

                <div>
                    <label for="service_name" class="block text-sm font-bold text-[#1F2A44] mb-2">Nama Layanan</label>
                    <input type="text" id="service_name" name="service_name" value="{{ $service->service_name }}" required
                        class="w-full bg-gray-50 border border-gray-200 text-[#1F2A44] text-sm rounded-2xl focus:ring-[#427AB5] focus:border-[#427AB5] block p-3.5 transition-all outline-none"
                        placeholder="Contoh: Cuci Komplit, Setrika Saja">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="price" class="block text-sm font-bold text-[#1F2A44] mb-2">Harga</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[#1F2A44]/50 font-bold">Rp</span>
                            <input type="number" id="price" name="price" value="{{ $service->price }}" min="0" required
                                class="w-full bg-gray-50 border border-gray-200 text-[#1F2A44] text-sm rounded-2xl focus:ring-[#427AB5] focus:border-[#427AB5] block p-3.5 pl-12 transition-all outline-none"
                                placeholder="0">
                        </div>
                    </div>

                    <div>
                        <label for="unit" class="block text-sm font-bold text-[#1F2A44] mb-2">Satuan</label>
                        <select id="unit" name="unit" required>
                            <option value="" disabled selected>Pilih Satuan</option>
                            <option value="kg" {{ $service->unit == 'kg' ? 'selected' : '' }}>Kilogram (KG)</option>
                            <option value="pcs" {{ $service->unit == 'pcs' ? 'selected' : '' }}>Pieces (Pcs)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="estimated_day" class="block text-sm font-bold text-[#1F2A44] mb-2">Estimasi Selesai (Hari)</label>
                    <input type="number" id="estimated_day" name="estimated_day" value="{{ $service->estimated_day }}"
                        min="1" required
                        class="w-full bg-gray-50 border border-gray-200 text-[#1F2A44] text-sm rounded-2xl focus:ring-[#427AB5] focus:border-[#427AB5] block p-3.5 transition-all outline-none"
                        placeholder="Contoh: 2 (hari)">
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-gray-100">
                <a href="{{ route('service.index') }}"
                    class="px-6 py-3.5 rounded-2xl font-bold text-gray-500 bg-gray-100 hover:bg-gray-200 transition-all">
                    Kembali
                </a>
                <button type="submit" id="submitBtn"
                    class="bg-[#427AB5] text-white px-8 py-3.5 rounded-2xl font-bold flex items-center gap-2 shadow-lg hover:scale-105 transition-all">
                    <i class="ri-save-3-line text-[#F7DD7D] text-xl"></i> Simpan Layanan
                </button>
            </div>
        </form>
    </div>

    <script>
        const form = document.getElementById('editServiceForm');
        const submitBtn = document.getElementById('submitBtn');
        const unitSelect = document.getElementById('unit');

        const tsInstance = new TomSelect(unitSelect, {
            onChange: function() {
                validateForm();
            }
        });

        function validateForm() {
            if (form.checkValidity()) {
                submitBtn.removeAttribute('disabled');
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                submitBtn.setAttribute('disabled', 'disabled');
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
        }

        form.addEventListener('input', validateForm);
        form.addEventListener('change', validateForm);

        validateForm();
    </script>
</x-app-layout>