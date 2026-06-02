<x-app-layout>
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold uppercase tracking-tighter text-[#1F2A44]">
            User <span class="text-[#427AB5]">Management</span>
        </h2>
    </div>

    <div class="mb-10 flex flex-col lg:flex-row justify-end items-start lg:items-center gap-6">
        <div class="flex flex-wrap items-center gap-4 w-full justify-end">
            <form action="{{ route('user.index') }}" method="GET" class="w-full lg:w-auto flex-1">
                <div class="relative group w-full lg:w-auto flex-1">
                    <i
                        class="ri-search-line absolute left-4 top-1/2 -translate-y-1/2 text-[#1F2A44]/40 group-focus-within:text-[#427AB5] transition-colors"></i>
                    <input type="text" name="cari" placeholder="Cari nama atau email..." value="{{ request('cari') }}"
                        class="bg-white/50 border border-[#1F2A44]/10 rounded-2xl pl-12 pr-6 py-3 text-xs font-bold uppercase tracking-wider focus:outline-none focus:border-[#427AB5] focus:ring-1 focus:ring-[#427AB5] w-full transition-all placeholder:text-[#1F2A44]/30">
                </div>
            </form>

            <div class="flex items-center gap-4 w-full sm:w-auto justify-end">
                <form action="{{ route('user.bulkDelete') }}" method="POST" id="bulkDeleteForm"
                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus user yang dipilih?')">
                    @csrf
                    @method('DELETE')
                    <div id="hiddenInputsContainer"></div>

                    <button type="submit" id="deleteSelectedBtn"
                        class="hidden bg-red-500 text-white px-6 py-3 rounded-2xl font-black text-xs uppercase hover:bg-red-700 transition-all shadow-lg shadow-red-500/20 w-full sm:w-auto justify-center items-center">
                        <i class="ri-delete-bin-line mr-2"></i> Hapus (<span id="selectedCount">0</span>)
                    </button>
                </form>

                <a href="{{ route('user.create') }}" id="createBtn"
                    class="bg-[#427AB5] text-white px-8 py-3 rounded-2xl font-black text-xs uppercase hover:bg-[#1F2A44] transition-all shadow-lg shadow-blue-500/20 w-full sm:w-auto flex justify-center items-center gap-2">
                    <span class="text-lg leading-none font-normal">+</span>
                    <span>Tambah User</span>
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
                        <th class="pb-6">Nama User</th>
                        <th class="pb-6">Nama Panggilan</th>
                        <th class="pb-6">Email</th>
                        <th class="pb-6 text-right pr-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1F2A44]/5">
                    @forelse($customers as $c)
                        <tr class="group hover:bg-[#FFE8BE]/30 transition-all">
                            <td class="py-5 pl-4">
                                <input type="checkbox" value="{{ $c->id }}"
                                    class="user-checkbox rounded border-[#1F2A44]/20 text-[#427AB5] focus:ring-[#427AB5] cursor-pointer">
                            </td>
                            <td class="py-5">
                                <span class="text-sm font-bold text-[#1F2A44] capitalize">{{ $c->user->name }}</span>
                            </td>
                            <td class="py-5">
                                <span class="text-sm text-[#1F2A44] capitalize">{{ $c->shortname }}</span>
                            </td>
                            <td class="py-5 text-[#1F2A44]/70 text-sm">{{ $c->user->email }}</td>
                            <td class="py-5 text-right pr-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('user.edit', $c->user->id) }}"
                                        class="p-2.5 bg-[#427AB5]/10 text-[#427AB5] hover:bg-[#427AB5] hover:text-white rounded-xl transition-all">
                                        <i class="ri-edit-box-line text-lg"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8">
                                @if(request('cari') !== '')
                                    <span class="text-gray-500">Tidak ada data pelanggan {{ request('cari') }}</span>
                                @else
                                    <span class="text-gray-500">Tidak ada data pelanggan</span>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($customers->hasPages())
            <div class="mt-4">
                {{ $customers->links() }}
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

                // Kosongkan input hidden lama
                hiddenInputsContainer.innerHTML = '';

                // Masukkan ID yang dicentang ke dalam form sebagai input hidden
                checkedCheckboxes.forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]'; // Mengirim sebagai array ke PHP
                    input.value = cb.value;
                    hiddenInputsContainer.appendChild(input);
                });

                // Show/Hide tombol delete massal
                if (checkedCount > 0) {
                    deleteBtn.classList.remove('hidden');
                    deleteBtn.classList.add('flex');
                    if (createBtn) createBtn.classList.add('hidden');
                    selectedCountSpan.innerText = checkedCount;
                } else {
                    deleteBtn.classList.add('hidden');
                    deleteBtn.classList.remove('flex');
                    if (createBtn) createBtn.classList.remove('hidden');
                }

                // Sync state checkbox selectAll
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