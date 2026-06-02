<x-app-layout>
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold uppercase tracking-tighter text-[#1F2A44]">
            Transaction <span class="text-[#427AB5]">Management</span>
        </h2>
    </div>

    <div class="mb-10 flex flex-col xl:flex-row justify-between items-start xl:items-center gap-6">
        <!-- Kiri: Filter -->
        <form action="{{ route('transaction.index') }}" method="GET"
            class="flex flex-wrap items-center gap-4 w-full xl:w-auto">
            <div class="relative group w-full sm:w-auto flex-1 sm:flex-none">
                <select name="status"
                    class="bg-white/50 border border-[#1F2A44]/10 rounded-2xl px-6 py-3 text-xs font-bold uppercase tracking-wider focus:outline-none focus:border-[#427AB5] focus:ring-1 focus:ring-[#427AB5] w-full appearance-none pr-10 text-[#1F2A44]/70 cursor-pointer transition-all">
                    <option value="">Semua Status</option>
                    <option value="queue" {{ request('status') == 'queue' ? 'selected' : '' }}>Antrian</option>
                    <option value="washed" {{ request('status') == 'washed' ? 'selected' : '' }}>Dicuci</option>
                    <option value="ironed" {{ request('status') == 'ironed' ? 'selected' : '' }}>Disetrika</option>
                    <option value="ready" {{ request('status') == 'ready' ? 'selected' : '' }}>Siap Diambil</option>
                    <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Selesai</option>
                </select>
                <i
                    class="ri-arrow-down-s-line absolute right-4 top-1/2 -translate-y-1/2 text-[#1F2A44]/40 pointer-events-none"></i>
            </div>

            <div class="relative group w-full sm:w-auto flex-1 sm:flex-none">
                <select name="payment_status"
                    class="bg-white/50 border border-[#1F2A44]/10 rounded-2xl px-6 py-3 text-xs font-bold uppercase tracking-wider focus:outline-none focus:border-[#427AB5] focus:ring-1 focus:ring-[#427AB5] w-full appearance-none pr-10 text-[#1F2A44]/70 cursor-pointer transition-all">
                    <option value="">Semua Pembayaran</option>
                    <option value="unpaid_partial" {{ in_array(request('payment_status'), ['unpaid', 'partial', 'unpaid_partial']) ? 'selected' : '' }}>Belum Lunas
                    </option>
                    <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Sudah Lunas</option>
                </select>
                <i
                    class="ri-arrow-down-s-line absolute right-4 top-1/2 -translate-y-1/2 text-[#1F2A44]/40 pointer-events-none"></i>
            </div>

            <div class="relative group w-full sm:w-auto flex-1 sm:flex-none">
                <i
                    class="ri-search-line absolute left-4 top-1/2 -translate-y-1/2 text-[#1F2A44]/40 group-focus-within:text-[#427AB5] transition-colors"></i>
                <input type="text" placeholder="Cari nama / invoice..." name="cari" value="{{ request()->cari }}"
                    class="bg-white/50 border border-[#1F2A44]/10 rounded-2xl pl-12 pr-6 py-3 text-xs font-bold uppercase tracking-wider focus:outline-none focus:border-[#427AB5] focus:ring-1 focus:ring-[#427AB5] w-full sm:w-64 transition-all placeholder:text-[#1F2A44]/30">
            </div>

            <button type="submit"
                class="bg-[#427AB5] text-white px-8 py-3 rounded-2xl font-black text-xs uppercase hover:bg-[#1F2A44] transition-all shadow-lg shadow-blue-500/20 w-full sm:w-auto flex justify-center items-center gap-2">
                <i class="ri-filter-line"></i> <span>Filter</span>
            </button>
        </form>

        <!-- Kanan: Search + Buttons -->
        <div class="flex flex-wrap items-center gap-4 w-full xl:w-auto justify-end">

            <div class="flex items-center gap-4 w-full sm:w-auto justify-end">
                <form action="{{ route('transaction.bulkDelete') }}" method="POST" id="bulkDeleteForm"
                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi yang dipilih?')">
                    @csrf
                    @method('DELETE')
                    <div id="hiddenInputsContainer"></div>

                    <button type="submit" id="deleteSelectedBtn"
                        class="hidden bg-red-500 text-white px-6 py-3 rounded-2xl font-black text-xs uppercase hover:bg-red-700 transition-all shadow-lg shadow-red-500/20 w-full sm:w-auto justify-center">
                        <i class="ri-delete-bin-line mr-2"></i> Hapus (<span id="selectedCount">0</span>)
                    </button>
                </form>

                <a href="{{ route('transaction.create') }}" id="createBtn"
                    class="bg-[#427AB5] text-white px-8 py-3 rounded-2xl font-black text-xs uppercase hover:bg-[#1F2A44] transition-all shadow-lg shadow-blue-500/20 w-full sm:w-auto flex justify-center items-center gap-2">
                    <span class="text-lg leading-none font-normal">+</span>
                    <span>Tambah Transaksi</span>
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-[#1F2A44]/5 p-8 shadow-xl relative overflow-hidden">
        <div class="absolute top-0 left-0 w-2 h-full bg-[#427AB5]"></div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr
                        class="text-[#1F2A44]/40 text-[11px] font-black uppercase tracking-[0.3em] border-b border-[#1F2A44]/5">
                        <th class="pb-6 pl-4 w-10">
                            <input type="checkbox" id="selectAll"
                                class="rounded border-[#1F2A44]/20 text-[#427AB5] focus:ring-[#427AB5] cursor-pointer">
                        </th>
                        <th class="pb-6">Invoice</th>
                        <th class="pb-6">Customer</th>
                        <th class="pb-6">Total Harga</th>
                        <th class="pb-6">Status</th>
                        <th class="pb-6">Pembayaran</th>
                        <th class="pb-6 text-right pr-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1F2A44]/5">
                    @forelse($transactions as $t)
                        <tr class="group hover:bg-[#FFE8BE]/30 transition-all">
                            <td class="py-5 pl-4">
                                <input type="checkbox" data-id="{{ $t->id }}"
                                    class="trx-checkbox rounded border-[#1F2A44]/20 text-[#427AB5] focus:ring-[#427AB5] cursor-pointer">
                            </td>
                            <td class="py-5">
                                <span class="text-[#427AB5] font-bold text-xs">{{ $t->invoice_id }}</span>
                                <p class="text-[10px] text-[#1F2A44]/40 mt-0.5">{{ $t->created_at->format('d M Y') }}</p>
                            </td>
                            <td class="py-5 text-[#1F2A44] text-sm">
                                <p class="font-bold text-base">{{ $t->customer->user->name ?? '-' }}</p>
                                <div class="flex flex-col gap-0.5 mt-1">
                                </div>
                            </td>
                            <td class="py-5">
                                <p class="font-bold text-base">Rp {{ number_format($t->total_price, 0, ',', '.') }}</p>
                                <p class="text-[12px] text-[#1F2A44]/40 mt-0.5 capitalize">{{ $t->payment_method }}</p>
                            </td>
                            <td class="py-5">
                                @php
                                    $statusMap = [
                                        'queue' => ['label' => 'Antrian', 'color' => 'text-amber-500', 'icon' => 'ri-hourglass-line'],
                                        'washed' => ['label' => 'Dicuci', 'color' => 'text-sky-500', 'icon' => 'ri-windy-line'],
                                        'ironed' => ['label' => 'Disetrika', 'color' => 'text-red-500', 'icon' => 'ri-fire-line'],
                                        'ready' => ['label' => 'Siap Diambil', 'color' => 'text-green-500', 'icon' => 'ri-archive-line'],
                                        'done' => ['label' => 'Selesai', 'color' => 'text-slate-500', 'icon' => 'ri-check-double-line'],
                                    ];
                                    $s = $statusMap[$t->status] ?? ['label' => $t->status, 'color' => 'text-gray-500', 'icon' => 'ri-question-line'];
                                @endphp
                                <span class="text-sm font-black {{ $s['color'] }} uppercase tracking-tighter">
                                    <i class="{{ $s['icon'] }} mr-1"></i>{{ $s['label'] }}
                                </span>
                            </td>
                            <td class="py-5">
                                @if($t->payment_status === 'paid')
                                    <span
                                        class="px-3 py-1 rounded-lg bg-green-100 text-green-700 text-[10px] font-black uppercase">Lunas</span>
                                @else
                                    <span
                                        class="px-3 py-1 rounded-lg bg-red-100 text-red-600 text-[10px] font-black uppercase">Belum
                                        Bayar</span>
                                @endif
                            </td>
                            <td class="py-5 text-right pr-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('transaction.show', $t->id) }}"
                                        class="p-2.5 bg-[#1F2A44]/5 text-[#1F2A44] hover:bg-[#1F2A44] hover:text-white rounded-xl transition-all"
                                        title="Detail">
                                        <i class="ri-eye-line text-lg"></i>
                                    </a>
                                    <a href="{{ route('transaction.edit', $t->id) }}"
                                        class="p-2.5 bg-[#427AB5]/10 text-[#427AB5] hover:bg-[#427AB5] hover:text-white rounded-xl transition-all"
                                        title="Edit">
                                        <i class="ri-edit-box-line text-lg"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12">
                                <i class="ri-inbox-line text-4xl text-[#1F2A44]/20 block mb-2"></i>
                                <span class="text-gray-400 font-semibold">Belum ada transaksi</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="mt-4">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.trx-checkbox');
            const deleteBtn = document.getElementById('deleteSelectedBtn');
            const createBtn = document.getElementById('createBtn');
            const selectedCountSpan = document.getElementById('selectedCount');

            const hiddenInputsContainer = document.getElementById('hiddenInputsContainer');

            function updateUI() {
                const checkedCheckboxes = document.querySelectorAll('.trx-checkbox:checked');
                const checkedCount = checkedCheckboxes.length;

                hiddenInputsContainer.innerHTML = '';
                checkedCheckboxes.forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = cb.dataset.id;
                    hiddenInputsContainer.appendChild(input);
                });

                if (checkedCount > 0) {
                    deleteBtn.classList.remove('hidden');
                    deleteBtn.classList.add('flex');
                    createBtn.classList.add('hidden');
                    selectedCountSpan.innerText = checkedCount;
                } else {
                    deleteBtn.classList.add('hidden');
                    deleteBtn.classList.remove('flex');
                    createBtn.classList.remove('hidden');
                }
                selectAll.checked = checkboxes.length > 0 && (checkedCount === checkboxes.length);
            }

            selectAll.addEventListener('change', function () {
                checkboxes.forEach(cb => { cb.checked = selectAll.checked; });
                updateUI();
            });
            checkboxes.forEach(cb => cb.addEventListener('change', updateUI));
        });
    </script>
</x-app-layout>