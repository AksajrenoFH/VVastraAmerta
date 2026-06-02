<x-app-layout>
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold uppercase tracking-tighter text-[#1F2A44]">
            Service <span class="text-[#427AB5]">Management</span>
        </h2>
    </div>

    <div class="mb-10 flex flex-col xl:flex-row justify-between items-start xl:items-center gap-6">
        <!-- Kiri: Penyortir -->
        <form action="{{ route('service.index') }}" method="GET"
            class="flex flex-wrap items-center gap-4 w-full xl:w-auto">
            <div class="relative group w-full sm:w-auto flex-1 sm:flex-none">
                <select name="jenis"
                    class="bg-white/50 border border-[#1F2A44]/10 rounded-2xl px-6 py-3 text-xs font-bold uppercase tracking-wider focus:outline-none focus:border-[#427AB5] focus:ring-1 focus:ring-[#427AB5] w-full appearance-none pr-10 text-[#1F2A44]/70 cursor-pointer transition-all">
                    <option value="all">Semua Jenis</option>
                    <option value="kg" {{ request()->jenis === 'kg' ? 'selected' : '' }}>Kiloan</option>
                    <option value="pcs" {{ request()->jenis === 'pcs' ? 'selected' : '' }}>Satuan</option>
                </select>
                <i
                    class="ri-arrow-down-s-line absolute right-4 top-1/2 -translate-y-1/2 text-[#1F2A44]/40 pointer-events-none"></i>
            </div>

            <div class="relative group w-full sm:w-auto flex-1 sm:flex-none">
                <select name="harga"
                    class="bg-white/50 border border-[#1F2A44]/10 rounded-2xl px-6 py-3 text-xs font-bold uppercase tracking-wider focus:outline-none focus:border-[#427AB5] focus:ring-1 focus:ring-[#427AB5] w-full appearance-none pr-10 text-[#1F2A44]/70 cursor-pointer transition-all">
                    <option value="default">Harga (Default)</option>
                    <option value="highest" {{ request()->harga === 'highest' ? 'selected' : '' }}>Tertinggi</option>
                    <option value="lowest" {{ request()->harga === 'lowest' ? 'selected' : '' }}>Terendah</option>
                </select>
                <i
                    class="ri-arrow-down-s-line absolute right-4 top-1/2 -translate-y-1/2 text-[#1F2A44]/40 pointer-events-none"></i>
            </div>

            <div class="relative group w-full sm:w-auto flex-1 sm:flex-none">
                <i
                    class="ri-search-line absolute left-4 top-1/2 -translate-y-1/2 text-[#1F2A44]/40 group-focus-within:text-[#427AB5] transition-colors"></i>
                <input type="text" placeholder="Cari service..." name="cari" value="{{ request()->cari }}"
                    class="bg-white/50 border border-[#1F2A44]/10 rounded-2xl pl-12 pr-6 py-3 text-xs font-bold uppercase tracking-wider focus:outline-none focus:border-[#427AB5] focus:ring-1 focus:ring-[#427AB5] w-full sm:w-64 transition-all placeholder:text-[#1F2A44]/30">
            </div>

            <!-- button filtering-nya -->
            <button type="submit" id="filterBtn"
                class="bg-[#427AB5] text-white px-8 py-3 rounded-2xl font-black text-xs uppercase hover:bg-[#1F2A44] transition-all shadow-lg shadow-blue-500/20 w-full sm:w-auto flex justify-center items-center gap-2">
                <i class="ri-filter-line mr-2"></i>
                <span>Filter</span>
            </button>
        </form>

        <!-- Kanan: Search + Buttons -->
        <div class="flex flex-wrap items-center gap-4 w-full xl:w-auto justify-end">

            <div class="flex items-center gap-4 w-full sm:w-auto justify-end">
                <form action="{{ route('service.bulkDelete') }}" id="bulkDelete" method="POST"
                    onsubmit="return confirm('Apakah Anda yakin ingin mengahpus layanan yang dipilih?')">
                    @csrf
                    @method('DELETE')
                    <div id="hiddenInputsContainer"></div>

                    <button type="submit" id="deleteSelectedBtn"
                        class="hidden bg-red-500 text-white px-6 py-3 rounded-2xl font-black text-xs uppercase hover:bg-red-700 transition-all shadow-lg shadow-red-500/20 w-full sm:w-auto justify-center">
                        <i class="ri-delete-bin-line mr-2"></i> Hapus (<span id="selectedCount">0</span>)
                    </button>
                </form>

                <a href="{{ route('service.create') }}" id="createBtn"
                    class="bg-[#427AB5] text-white px-8 py-3 rounded-2xl font-black text-xs uppercase hover:bg-[#1F2A44] transition-all shadow-lg shadow-blue-500/20 w-full sm:w-auto flex justify-center items-center gap-2">
                    <span class="text-lg leading-none font-normal">+</span>
                    <span>Tambah Cucian</span>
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
                        <th class="pb-6">Nama Service</th>
                        <th class="pb-6">Harga</th>
                        <th class="pb-6">Unit</th>
                        <th class="pb-6">Estimasi Selesai</th>
                        <th class="pb-6 text-right pr-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1F2A44]/5">
                    @forelse($services as $s)
                        <tr class="group hover:bg-[#FFE8BE]/30 transition-all">
                            <td class="py-5 pl-4">
                                <input type="checkbox" value="{{ $s->id }}"
                                    class="user-checkbox rounded border-[#1F2A44]/20 text-[#427AB5] focus:ring-[#427AB5] cursor-pointer">
                            </td>
                            <td class="py-5">
                                {{ $s->service_name }}
                            </td>
                            <td class="py-5 text-[#1F2A44] text-sm">
                                <span class="font-normal text-xs">Rp </span>
                                <span class="font-bold text-lg">
                                    {{ number_format($s->price, 0, ',', '.') }}
                                </span>
                                <span class="font-normal text-xs">/{{ $s->unit }}</span>
                            </td>
                            <td class="py-5 text-lg font-bold">
                                @if($s->unit === 'kg')
                                    <span
                                        class="px-4 py-1.5 rounded-lg bg-[#F7DD7D] text-[#1F2A44] text-[9px] font-black uppercase tracking-widest border border-[#1F2A44]/10">
                                        Kiloan
                                    </span>
                                @elseif($s->unit === 'pcs')
                                    <span
                                        class="px-4 py-1.5 rounded-lg bg-[#427AB5]/10 text-[#427AB5] text-[9px] font-black uppercase tracking-widest border border-[#427AB5]/10">
                                        Satuan
                                    </span>
                                @else
                                    <span
                                        class="px-4 py-1.5 rounded-lg bg-red-500/10 text-red-500 text-[9px] font-black uppercase tracking-widest border border-red-500/10">
                                        ERROR
                                    </span>
                                @endif
                            </td>
                            <td class="py-5">
                                <div class="flex flex-col gap-1">
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="text-sm font-black text-[#1F2A44] uppercase tracking-tighter">{{ $s->estimated_day }}
                                            Hari Selesai</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-5 text-right pr-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('service.edit', $s->id) }}"
                                        class="p-2.5 bg-[#427AB5]/10 text-[#427AB5] hover:bg-[#427AB5] hover:text-white rounded-xl transition-all">
                                        <i class="ri-edit-box-line text-lg"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8">
                                @if(request('cari') !== '')
                                    <span class="text-gray-500">Tidak ada data cucian {{ request('cari') }}</span>
                                @else
                                    <span class="text-gray-500">Tidak ada data cucian</span>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($services->hasPages())
            <div class="mt-4">
                {{ $services->links() }}
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.user-checkbox');
            const deleteBtn = document.getElementById('deleteSelectedBtn');
            const createBtn = document.getElementById('createBtn');
            const selectedCountSpan = document.getElementById('selectedCount');
            const hiddenInputsContainer = document.getElementById('hiddenInputsContainer');


            function updateUI() {
                const checkedCheckboxes = document.querySelectorAll('.user-checkbox:checked');
                const checkedCount = checkedCheckboxes.length;

                hiddenInputsContainer.innerHTML = '';

                checkedCheckboxes.forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = cb.value;
                    hiddenInputsContainer.appendChild(input);
                });

                if (checkedCount > 0) {
                    deleteBtn.classList.remove('hidden');
                    deleteBtn.classList.add('flex');
                    if (createBtn) createBtn.classList.add('hidden');
                    selectedCountSpan.innerHTML = checkedCount;
                } else {
                    deleteBtn.classList.add('hidden');
                    deleteBtn.classList.remove('flex');
                    if (createBtn) createBtn.classList.remove('hidden');
                }

                selectAll.checked = (checkedCount === checkboxes.length && checkboxes.length > 0);
            }

            selectAll.addEventListener('change', function () {
                checkboxes.forEach(cb => {
                    cb.checked = selectAll.checked;
                });
                updateUI();
            });

            checkboxes.forEach(cb => {
                cb.addEventListener('change', updateUI);
            });
        });
    </script>
</x-app-layout>