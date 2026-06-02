<x-app-layout>
    <div class="mb-8">
        <p class="text-xs font-bold text-[#427AB5] uppercase tracking-widest mb-1">
            <a href="{{ route('transaction.index') }}" class="hover:underline">Transaksi</a> /
            <a href="{{ route('transaction.show', $transaction->id) }}" class="hover:underline">{{ $transaction->invoice_id }}</a> / Edit
        </p>
        <h1 class="text-3xl font-800 text-[#1F2A44] tracking-tight mb-1">Edit Transaksi</h1>
        <p class="text-[#1F2A44]/60 font-semibold">Perbarui informasi transaksi {{ $transaction->invoice_id }}.</p>
    </div>

    <div class="bg-white/80 backdrop-blur-md p-8 rounded-[32px] shadow-sm border border-[#F7DD7D]/30">
        <form action="{{ route('transaction.update', $transaction->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6" id="editTrxForm">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-5">
                    <h3 class="text-xl font-800 text-[#1F2A44] flex items-center gap-2 border-b border-gray-100 pb-3">
                        <i class="ri-receipt-line text-[#427AB5]"></i> Informasi Transaksi
                    </h3>

                    <div>
                        <label class="block text-sm font-bold text-[#1F2A44] mb-2">Invoice ID</label>
                        <input type="text" value="{{ $transaction->invoice_id }}" disabled
                            class="w-full bg-gray-100 border border-gray-200 text-[#1F2A44]/60 text-sm rounded-2xl block p-3.5 cursor-not-allowed">
                    </div>

                    <div>
                        <label for="customer_id" class="block text-sm font-bold text-[#1F2A44] mb-2">Pelanggan</label>
                        <select id="customer_id" name="customer_id">
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}"
                                    {{ $transaction->customer_id == $c->id ? 'selected' : '' }}>
                                    {{ $c->user->name }} ({{ $c->shortname }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-3">
                        <label class="block text-sm font-bold text-[#1F2A44]">Pilih Layanan</label>
                        <div id="services-container" class="space-y-3.5">
                            </div>
                        <button type="button" id="addServiceBtn"
                            class="bg-[#427AB5]/10 text-[#427AB5] hover:bg-[#427AB5] hover:text-white px-4 py-2.5 rounded-2xl font-bold text-xs flex items-center gap-1.5 transition-all shadow-sm">
                            <i class="ri-add-circle-line text-sm"></i> Tambah Layanan
                        </button>
                    </div>

                    <div class="bg-[#427AB5]/5 border border-[#427AB5]/20 rounded-2xl p-4">
                        <p class="text-xs font-bold text-[#1F2A44]/50 uppercase tracking-widest mb-1">Total Harga</p>
                        <p id="totalPreview" class="text-2xl font-black text-[#427AB5]">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="space-y-5">
                    <h3 class="text-xl font-800 text-[#1F2A44] flex items-center gap-2 border-b border-gray-100 pb-3">
                        <i class="ri-settings-3-line text-[#427AB5]"></i> Status & Pembayaran
                    </h3>

                    <div>
                        <label for="status" class="block text-sm font-bold text-[#1F2A44] mb-2">Status Cucian</label>
                        <select id="status" name="status">
                            <option value="queue"  {{ $transaction->status == 'queue'  ? 'selected' : '' }}>Anrian</option>
                            <option value="washed" {{ $transaction->status == 'washed' ? 'selected' : '' }}>Dicuci</option>
                            <option value="ironed" {{ $transaction->status == 'ironed' ? 'selected' : '' }}>Disetrika</option>
                            <option value="ready"  {{ $transaction->status == 'ready'  ? 'selected' : '' }}>Siap Diambil</option>
                            <option value="done"   {{ $transaction->status == 'done'   ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    <div>
                        <label for="payment_method" class="block text-sm font-bold text-[#1F2A44] mb-2">Metode Pembayaran</label>
                        <select id="payment_method" name="payment_method">
                            <option value="cash"     {{ $transaction->payment_method == 'cash'     ? 'selected' : '' }}>Cash / Tunai</option>
                            <option value="transfer" {{ $transaction->payment_method == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="qris"     {{ $transaction->payment_method == 'qris'     ? 'selected' : '' }}>QRIS</option>
                        </select>
                    </div>

                    <div>
                        <label for="paid_amount" class="block text-sm font-bold text-[#1F2A44] mb-2">Uang yang Dibayar (Rp)</label>
                        <input type="number" id="paid_amount" name="paid_amount" min="0" value="{{ old('paid_amount', $transaction->paid_amount) }}" placeholder="Isi 0 jika bayar akhir"
                            class="w-full bg-white border border-gray-200 text-[#1F2A44] text-sm rounded-2xl focus:ring-[#427AB5] focus:border-[#427AB5] block p-3.5 transition-all outline-none">
                    </div>

                    @if($transaction->payment_method === 'transfer' || $transaction->payment_method === 'qris')
                    <div>
                        <label for="payment_status" class="block text-sm font-bold text-[#1F2A44] mb-2">Status Pembayaran</label>
                        <select id="payment_status" name="payment_status">
                            <option value="unpaid" {{ $transaction->payment_status == 'unpaid' ? 'selected' : '' }}>Belum Bayar</option>
                            <option value="paid"   {{ $transaction->payment_status == 'paid'   ? 'selected' : '' }}>Sudah Lunas</option>
                        </select>
                    </div>

                    <div>
                        <label for="payment_proof" class="block text-sm font-bold text-[#1F2A44] mb-2">
                            Bukti Pembayaran <span class="font-normal text-[#1F2A44]/40">(opsional, ganti jika ada baru)</span>
                        </label>
                        @if($transaction->payment_proof)
                            <div class="mb-3">
                                <p class="text-xs text-[#1F2A44]/50 mb-2">Bukti saat ini:</p>
                                <img src="{{ asset('storage/' . $transaction->payment_proof) }}"
                                    class="max-h-32 rounded-xl border border-gray-200 object-cover font-bold text-gray-500">
                            </div>
                        @endif
                        <input type="file" id="payment_proof" name="payment_proof" accept="image/*"
                            class="w-full bg-gray-50 border border-gray-200 text-[#1F2A44] text-sm rounded-2xl focus:ring-[#427AB5] focus:border-[#427AB5] block p-3.5 transition-all outline-none file:mr-4 file:py-1 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#427AB5]/10 file:text-[#427AB5]">
                    </div>
                    @endif
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-gray-100">
                <a href="{{ route('transaction.show', $transaction->id) }}"
                    class="px-6 py-3.5 rounded-2xl font-bold text-gray-500 bg-gray-100 hover:bg-gray-200 transition-all">
                    Kembali
                </a>
                <button type="submit" id="submitBtn"
                    class="bg-[#427AB5] text-white px-8 py-3.5 rounded-2xl font-bold flex items-center gap-2 shadow-lg hover:scale-105 transition-all">
                    <i class="ri-save-3-line text-[#F7DD7D] text-xl"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <div id="toast-warning" class="fixed top-5 right-5 z-50 flex items-center p-4 gap-5 w-full max-w-xs text-[#FFE8BE] bg-[#1f2a44]/80 backdrop-blur-md rounded-xl shadow-xl border-l-4 border-red-600 transform transition-all duration-300 translate-x-[120%] opacity-0 pointer-events-none" role="alert">
        <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-red-600 bg-red-100 rounded-lg">
            <i class="ri-close-circle-fill text-xl"></i>
        </div>
        <div class="flex flex-col gap-1">
            <div class="text-sm font-bold text-[#FFE8BE]">⚠️ PERINGATAN</div>
            <div class="text-xs font-normal text-[#FFE8BE]">Uang dibayar tidak boleh melebihi total harga!</div>
        </div>
        <button type="button" class="ml-auto -mx-1.5 -my-1.5 bg-transparent text-gray-400 hover:text-gray-900 rounded-lg p-1.5 inline-flex items-center justify-center h-8 w-8 transition-colors" onclick="this.parentElement.classList.add('translate-x-[120%]', 'opacity-0', 'pointer-events-none')">
            <i class="ri-close-line text-lg"></i>
        </button>
    </div>

    <script>
        const servicesData = @json($services);
        let currentTotal = 0; 
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('editTrxForm');
            const submitBtn = document.getElementById('submitBtn');
            const customerSelect = document.getElementById('customer_id');
            const statusSelect = document.getElementById('status');
            const paymentSelect = document.getElementById('payment_method');
            const paymentStatusSelect = document.getElementById('payment_status');
            const servicesContainer = document.getElementById('services-container');
            const addServiceBtn = document.getElementById('addServiceBtn');
            const paidAmountInput = document.getElementById('paid_amount');
            const toast = document.getElementById('toast-warning');

            if (customerSelect) new TomSelect(customerSelect, { create: false, sortField: { field: "text", direction: "asc" } });
            if (statusSelect) new TomSelect(statusSelect);
            if (paymentSelect) new TomSelect(paymentSelect);
            if (paymentStatusSelect) new TomSelect(paymentStatusSelect);

            let serviceRowIndex = 0;

            function showToast(show) {
                if (show) {
                    toast.classList.remove('translate-x-[120%]', 'opacity-0', 'pointer-events-none');
                    toast.classList.add('translate-x-0', 'opacity-100');
                } else {
                    toast.classList.remove('translate-x-0', 'opacity-100');
                    toast.classList.add('translate-x-[120%]', 'opacity-0', 'pointer-events-none');
                }
            }

            function addServiceRow(selectedServiceId = '', quantityValue = '', packageTypeValue = 'reguler') {
                const index = serviceRowIndex++;
                const row = document.createElement('div');
                row.className = 'service-row bg-gray-50/50 border border-gray-100 rounded-2xl p-4 flex flex-col sm:flex-row gap-4 items-end relative';
                row.id = `service-row-${index}`;
                row.setAttribute('data-index', index);

                let optionsHtml = '<option value="" disabled selected>-- Pilih Layanan --</option>';
                servicesData.forEach(s => {
                    const selected = selectedServiceId == s.id ? 'selected' : '';
                    optionsHtml += `<option value="${s.id}" data-price="${s.price}" data-unit="${s.unit}" ${selected}>${s.service_name} (Rp ${parseInt(s.price).toLocaleString('id-ID')}/${s.unit})</option>`;
                });

                row.innerHTML = `
                    <div class="flex-1 w-full">
                        <label class="block text-xs font-bold text-[#1F2A44]/60 mb-1.5">Layanan</label>
                        <select name="services[${index}][service_id]" class="service-select w-full">
                            ${optionsHtml}
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <div class="w-1/2">
                            <label class="qty-label block text-xs font-bold text-[#1F2A44]/60 mb-1.5">Jumlah <span class="unit-label text-[#1F2A44]/40"></span></label>
                            <input type="number" name="services[${index}][weight]" value="${quantityValue}" min="1"
                                class="weight-input w-full bg-white border border-gray-200 text-[#1F2A44] text-sm rounded-xl focus:ring-[#427AB5] focus:border-[#427AB5] block p-2.5 transition-all outline-none"
                                placeholder="Jumlah">
                        </div>
                        <div class="w-1/2">
                            <label class="block text-xs font-bold text-[#1F2A44]/60 mb-1.5">Paket</label>
                            <select name="services[${index}][package_type]" class="package-select w-full bg-white border border-gray-200 text-[#1F2A44] text-sm rounded-xl focus:ring-[#427AB5] focus:border-[#427AB5] block p-2.5 transition-all outline-none">
                                <option value="reguler" ${packageTypeValue === 'reguler' ? 'selected' : ''}>Reguler</option>
                                <option value="kilat" ${packageTypeValue === 'kilat' ? 'selected' : ''}>Kilat</option>
                            </select>
                        </div>
                    </div>
                    <div class="w-full sm:w-32 text-right pb-2.5 flex justify-between sm:block">
                        <span class="text-xs font-semibold text-[#1F2A44]/40 block sm:mb-1">Subtotal</span>
                        <span class="row-total font-black text-[#427AB5] text-sm">Rp 0</span>
                    </div>
                    <div class="pb-1">
                        <button type="button" class="remove-row-btn p-2.5 text-red-500 hover:bg-red-50 rounded-xl transition-all" title="Hapus Layanan">
                            <i class="ri-delete-bin-line text-lg"></i>
                        </button>
                    </div>
                `;

                servicesContainer.appendChild(row);

                const selectEl = row.querySelector('.service-select');
                const weightInput = row.querySelector('.weight-input');
                const packageSelect = row.querySelector('.package-select');
                const removeBtn = row.querySelector('.remove-row-btn');
                const unitLabel = row.querySelector('.unit-label');
                const rowTotal = row.querySelector('.row-total');

                const tsInstance = new TomSelect(selectEl, {
                    create: false,
                    onChange: function(value) {
                        updateRowDetail(value);
                        updateTotal();
                        validateForm();
                    }
                });

                function updateRowDetail(currentValue = '') {
                    const selectedValue = currentValue || selectEl.value;
                    const selectedService = servicesData.find(s => s.id == selectedValue);
                    
                    const unit = selectedService ? selectedService.unit : '';
                    let price = selectedService ? parseFloat(selectedService.price) : 0;
                    const weight = parseInt(weightInput.value || 0);
                    const packageType = packageSelect.value;
                    
                    if (packageType === 'kilat') {
                        price = price * 1.5;
                    }

                    const qtyLabel = row.querySelector('.qty-label');
                    const labelText = unit === 'pcs' ? 'Jumlah' : unit === 'kg' ? 'Berat' : 'Jumlah / Berat';

                    unitLabel.textContent = unit ? `(${unit})` : '';
                    if (qtyLabel) qtyLabel.childNodes[0].textContent = labelText + ' ';
                    weightInput.placeholder = labelText;

                    if (price && weight) {
                        rowTotal.textContent = 'Rp ' + (price * weight).toLocaleString('id-ID');
                    } else {
                        rowTotal.textContent = 'Rp 0';
                    }
                }

                weightInput.addEventListener('input', () => {
                    updateRowDetail();
                    updateTotal();
                    validateForm();
                });

                packageSelect.addEventListener('change', () => {
                    updateRowDetail();
                    updateTotal();
                    validateForm();
                });

                removeBtn.addEventListener('click', () => {
                    if (servicesContainer.querySelectorAll('.service-row').length <= 1) {
                        alert('Transaksi minimal harus memiliki 1 layanan!');
                        return;
                    }
                    tsInstance.destroy();
                    row.remove();
                    updateTotal();
                    validateForm();
                });

                updateRowDetail();
            }

            function updateTotal() {
                let total = 0;
                const rows = servicesContainer.querySelectorAll('.service-row');
                rows.forEach(row => {
                    const select = row.querySelector('.service-select');
                    const weightInput = row.querySelector('.weight-input');
                    const packageSelect = row.querySelector('.package-select');
                    const selectedService = servicesData.find(s => s.id == select.value);

                    let price = selectedService ? parseFloat(selectedService.price) : 0;
                    const weight = parseInt(weightInput.value || 0);
                    const packageType = packageSelect ? packageSelect.value : 'reguler';
                    
                    if (packageType === 'kilat') {
                        price = price * 1.5;
                    }
                    
                    total += price * weight;
                });

                currentTotal = total;
                document.getElementById('totalPreview').textContent = 'Rp ' + total.toLocaleString('id-ID');
                validateForm();
            }

            function validateForm() {
                const paidAmount = parseInt(paidAmountInput.value || 0);
                const isServicesValid = form.checkValidity() && servicesContainer.querySelectorAll('.service-row').length > 0;

                if (paidAmount > currentTotal) {
                    showToast(true);
                    submitBtn.setAttribute('disabled', 'disabled');
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    submitBtn.classList.remove('hover:scale-105');
                } else {
                    showToast(false);
                    if (isServicesValid) {
                        submitBtn.removeAttribute('disabled');
                        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                        submitBtn.classList.add('hover:scale-105');
                    } else {
                        submitBtn.setAttribute('disabled', 'disabled');
                        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                        submitBtn.classList.remove('hover:scale-105');
                    }
                }
            }

            paidAmountInput.addEventListener('input', validateForm);

            addServiceBtn.addEventListener('click', () => {
                addServiceRow();
                validateForm();
            });

            form.addEventListener('input', validateForm);
            form.addEventListener('change', validateForm);

            // --- LOAD DATA EKSISTING LANGSUNG DARI RELASI TRANSACTION SERVICES ---
            @foreach($transaction->services as $ts)
                addServiceRow("{{ $ts->id }}", "{{ $ts->pivot->quantity }}", "{{ $ts->pivot->package_type ?? 'reguler' }}");
            @endforeach

            updateTotal();
        });
    </script>
</x-app-layout>