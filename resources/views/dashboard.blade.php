<x-app-layout>

    {{-- Header --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div class="space-y-1">
            <h1 class="text-4xl font-800 text-[#1F2A44] tracking-tight">Operation Center</h1>
            <p class="text-[#1F2A44]/60 font-semibold flex items-center gap-2">
                <i class="ri-store-2-line"></i>
                <span>VVastra Amerta v1.0</span>
                <span class="text-[#1F2A44]/30">•</span>
                <span id="liveClock" class="tabular-nums"></span>
            </p>
        </div>
        <div class="flex gap-3">
            <form action="{{ route('dashboard.index') }}" method="GET" class="flex flex-col sm:flex-row items-end gap-4 bg-white/50 backdrop-blur-sm p-4 rounded-2xl border border-[#F7DD7D]/20 shadow-sm">
    
    {{-- Filter Periode --}}
    <div class="w-full sm:w-auto flex flex-col gap-1.5">
        <label class="text-xs font-bold text-[#1F2A44]/70 uppercase tracking-wider pl-1">Periode</label>
        <div class="relative">
            <select name="filter" id="filterSlct" onchange="toggleCustomDate()"
                class="w-full sm:w-44 bg-white text-[#1F2A44] font-semibold text-sm px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-[#427AB5] focus:ring-2 focus:ring-[#427AB5]/20 transition-all appearance-none pr-10 cursor-pointer">
                <option value="today" {{ $filter == 'today' ? 'selected' : '' }}>Hari Ini</option>
                <option value="this_week" {{ $filter == 'this_week' ? 'selected' : '' }}>Minggu Ini</option>
                <option value="this_month" {{ $filter == 'this_month' ? 'selected' : '' }}>Bulan Ini</option>
                <option value="custom" {{ $filter == 'custom' ? 'selected' : '' }}>Custom Date</option>
            </select>
            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                <i class="ri-arrow-down-s-line text-lg"></i>
            </div>
        </div>
    </div>

    {{-- Filter Status Tren --}}
    <div class="w-full sm:w-auto flex flex-col gap-1.5">
        <label class="text-xs font-bold text-[#1F2A44]/70 uppercase tracking-wider pl-1">Status Tren</label>
        <div class="relative">
            <select name="status_filter" id="statusSlct"
                class="w-full sm:w-44 bg-white text-[#1F2A44] font-semibold text-sm px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-[#427AB5] focus:ring-2 focus:ring-[#427AB5]/20 transition-all appearance-none pr-10 cursor-pointer">
                <option value="all" {{ $selectedStatus == 'all' ? 'selected' : '' }}>Semua</option>
                <option value="queue" {{ $selectedStatus == 'queue' ? 'selected' : '' }}>Antrean</option>
                <option value="washed" {{ $selectedStatus == 'washed' ? 'selected' : '' }}>Dicuci</option>
                <option value="ironed" {{ $selectedStatus == 'ironed' ? 'selected' : '' }}>Disetrika</option>
                <option value="ready" {{ $selectedStatus == 'ready' ? 'selected' : '' }}>Siap</option>
                <option value="done" {{ $selectedStatus == 'done' ? 'selected' : '' }}>Selesai</option>
            </select>
            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                <i class="ri-arrow-down-s-line text-lg"></i>
            </div>
        </div>
    </div>

    {{-- Custom Date Fields (ID disesuaikan agar sinkron dengan JS: 'customDateFields') --}}
    <div id="customDateFields" class="{{ $filter == 'custom' ? 'flex' : 'hidden' }} flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <div class="w-full sm:w-auto flex flex-col gap-1.5">
            <label class="text-xs font-bold text-[#1F2A44]/70 uppercase tracking-wider pl-1">Dari</label>
            <input type="date" name="from" value="{{ $fromDate }}"
                class="w-full bg-white text-[#1F2A44] font-semibold text-sm px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-[#427AB5] focus:ring-2 focus:ring-[#427AB5]/20 transition-all text-center">
        </div>
        <div class="w-full sm:w-auto flex flex-col gap-1.5">
            <label class="text-xs font-bold text-[#1F2A44]/70 uppercase tracking-wider pl-1">Sampai</label>
            <input type="date" name="to" value="{{ $toDate }}"
                class="w-full bg-white text-[#1F2A44] font-semibold text-sm px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-[#427AB5] focus:ring-2 focus:ring-[#427AB5]/20 transition-all text-center">
        </div>
    </div>

    {{-- Tombol Submit --}}
    <button type="submit" class="w-full sm:w-auto bg-[#427AB5] text-white px-6 py-3 rounded-xl font-bold flex items-center justify-center gap-2 shadow-md hover:bg-[#356293] hover:shadow-lg hover:scale-[1.02] active:scale-95 transition-all h-[46px]">
        <i class="ri-filter-3-line text-[#F7DD7D] text-lg"></i> 
        <span>Filter</span>
    </button>
</form>
            <a href="{{ route('transaction.create') }}"
                class="bg-[#427AB5] text-white px-6 py-3.5 rounded-2xl font-bold flex items-center gap-2 shadow-lg hover:scale-105 transition-all">
                <i class="ri-add-fill text-[#F7DD7D] text-xl"></i> Order Baru
            </a>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

        {{-- Omzet Paid --}}
        <div class="stat-card bg-[#1F2A44] p-6 rounded-[28px] shadow-2xl relative overflow-hidden opacity-0">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-[#F7DD7D]/10 rounded-full"></div>
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-[#F7DD7D]/20 rounded-xl flex items-center justify-center">
                    <i class="ri-money-dollar-circle-line text-[#F7DD7D] text-xl"></i>
                </div>
                <p class="text-xs font-bold text-white/40 uppercase tracking-widest">Omzet Paid</p>
            </div>
            <h3 class="text-xl font-800 text-white">
                Rp {{ number_format($omzetPaid, 0, ',', '.') }}
            </h3>
        </div>
        
        {{-- Piutang --}}
        <div
            class="stat-card bg-white/80 backdrop-blur-md p-6 rounded-[28px] shadow-sm border border-[#F7DD7D]/30 cursor-default opacity-0">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                    <i class="ri-hand-coin-line text-red-500 text-xl"></i>
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Account Receivable</p>
            </div>
            <h3 class="text-3xl font-800 text-[#1F2A44]">
                Rp {{ number_format($ARMonet, 0, ',', '.') }}
            </h3>
        </div>

        {{-- Dalam Proses --}}
        <div
            class="stat-card bg-white/80 backdrop-blur-md p-6 rounded-[28px] shadow-sm border border-[#F7DD7D]/30 cursor-default opacity-0">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center">
                    <i class="ri-loader-4-line text-orange-500 text-xl"></i>
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Dalam Proses</p>
            </div>
            <h3 class="text-3xl font-800 text-[#1F2A44]">
                {{ $inProgress }}
                <span class="text-sm font-bold text-orange-400">Order</span>
            </h3>
        </div>

        {{-- Total Pelanggan --}}
        <div
            class="stat-card bg-white/80 backdrop-blur-md p-6 rounded-[28px] shadow-sm border border-[#F7DD7D]/30 cursor-default opacity-0">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="ri-group-line text-[#427AB5] text-xl"></i>
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total Pelanggan</p>
            </div>
            <h3 class="text-3xl font-800 text-[#1F2A44]">
                {{ $totalCustomers }}
                <span class="text-sm font-bold text-[#427AB5]">Orang</span>
            </h3>
        </div>
    </div>

    {{-- Charts + meja --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

        {{-- Statistik Monet --}}
        <div class="lg:col-span-2 bg-white/80 backdrop-blur-md p-6 rounded-[32px] shadow-sm border border-[#F7DD7D]/30">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h4 class="font-800 text-[#1F2A44] text-lg">Tren Monetisasi</h4>
                    <p class="text-xs text-gray-400 font-semibold">Pendapatan Berdasarkan Filter</p>
                </div>
                <div class="w-8 h-8 bg-emerald-500/10 rounded-xl flex items-center justify-center">
                    <i class="ri-money-dollar-box-line text-emerald-600"></i>
                </div>
            </div>
            <div class="relative h-52">
                <div id="chartSpinner" class="absolute inset-0 flex items-center justify-center">
                    <div class="w-8 h-8 border-4 border-emerald-500/20 border-t-emerald-500 rounded-full animate-spin">
                    </div>
                </div>
                <canvas id="weeklyChart" class="opacity-0 transition-opacity duration-500"></canvas>
            </div>
        </div>

        {{-- Donut Hole --}}
        <div class="bg-white/80 backdrop-blur-md p-6 rounded-[32px] shadow-sm border border-[#F7DD7D]/30">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h4 class="font-800 text-[#1F2A44] text-lg">Status Order</h4>
                    <p class="text-xs text-gray-400 font-semibold">Semua Waktu • <span class="text-[#427AB5] font-bold">Total: {{ $totalTransactions }} Trx</span> </p>
                </div>
                <div class="w-8 h-8 bg-[#F7DD7D]/30 rounded-xl flex items-center justify-center">
                    <i class="ri-pie-chart-line text-[#1F2A44]"></i>
                </div>
            </div>
            <div class="relative h-40 mb-4">
                <div id="donutSpinner" class="absolute inset-0 flex items-center justify-center">
                    <div class="w-8 h-8 border-4 border-[#427AB5]/20 border-t-[#427AB5] rounded-full animate-spin">
                    </div>
                </div>
                <canvas id="statusChart" class="opacity-0 transition-opacity duration-500"></canvas>
            </div>
            {{-- Legend --}}
            <div class="space-y-2 text-xs font-bold">
                @php
                    $statusMap = [
                        'queue' => ['label' => 'Antrean', 'color' => 'bg-blue-400'],
                        'washed' => ['label' => 'Dicuci', 'color' => 'bg-orange-400'],
                        'ironed' => ['label' => 'Disetrika', 'color' => 'bg-yellow-400'],
                        'ready' => ['label' => 'Siap', 'color' => 'bg-green-400'],
                        'done' => ['label' => 'Selesai', 'color' => 'bg-gray-400'],
                    ];
                @endphp
                @foreach($statusMap as $key => $s)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full {{ $s['color'] }}"></span>
                            <span class="text-[#1F2A44]/70">{{ $s['label'] }}</span>
                        </div>
                        <span class="text-[#1F2A44]">{{ $statusCounts[$key] ?? 0 }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Daftar invoice yang blom lunas --}}
    <div class="bg-white/80 backdrop-blur-md p-6 rounded-[32px] shadow-sm border border-[#F7DD7D]/30">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h4 class="font-800 text-[#1F2A44] text-lg">Daftar Invoice Belum Lunas</h4>
                <p class="text-xs text-gray-400 font-semibold">5 Transaksi Piutang</p>
            </div>
            <a href="{{ route('transaction.index') . "?payment_status=unpaid_partial" }}"
                class="text-xs font-bold text-[#427AB5] bg-[#427AB5]/10 px-4 py-2 rounded-xl hover:bg-[#427AB5] hover:text-white transition-all">
                Lihat Semua
            </a>
        </div>

        @if($recentTransactions->isEmpty())
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="ri-inbox-2-line text-3xl text-gray-300"></i>
                </div>
                <p class="text-gray-400 font-bold text-sm">Tidak ada transaksi menunggak/belum lunas</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($recentTransactions as $trx)
                    <div class="flex items-center justify-between bg-gray-50 hover:bg-[#FFE8BE]/30 p-4 rounded-2xl transition-all group">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-red-50 rounded-2xl flex items-center justify-center text-red-600 flex-shrink-0">
                                <i class="ri-file-warning-line text-xl"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap mb-1">
                                    <p class="font-800 text-[#1F2A44] text-sm mr-1">{{ $trx->invoice_id }}</p>
                                    <span class="text-[9px] font-black text-red-600 uppercase bg-red-100 px-2 py-0.5 rounded-md">
                                        {{ strtoupper($trx->payment_status) }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500 font-bold uppercase tracking-tight">
                                    Pelanggan: {{ $trx->customer->user->name ?? 'N/A' }}
                                </p>
                            </div>
                        </div>

                        {{-- Section nominal & action button --}}
                        <div class="flex items-center gap-6">
                            <div class="text-right hidden sm:block">
                                <p class="text-xs text-gray-400 font-bold">Harus Dibayar</p>
                                <p class="text-sm font-extrabold text-[#1F2A44]">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</p>
                            </div>
                            <div class="text-right hidden sm:block">
                                <p class="text-xs text-emerald-500 font-bold">Baru Dibayar</p>
                                <p class="text-sm font-extrabold text-emerald-600">Rp {{ number_format($trx->paid_amount ?? 0, 0, ',', '.') }}</p>
                            </div>
                            <a href="{{ route('transaction.show', $trx->id) }}"
                                class="w-9 h-9 bg-white border border-gray-100 rounded-xl flex items-center justify-center hover:bg-[#427AB5] hover:text-white hover:border-[#427AB5] transition-all shadow-sm">
                                <i class="ri-arrow-right-up-line text-sm"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <div id="chartData"
        data-week-labels="{{ json_encode($weekLabels) }}"
        data-week-values="{{ json_encode($weekValues) }}"
        data-status-counts="{{ json_encode($statusCounts) }}"
        style="display: none;"
    ></div>

    <script>
        // Live Clock
        function updateClock() {
            const now = new Date();
            document.getElementById('liveClock').textContent = now.toLocaleString('id-ID', {
                weekday: 'short', day: 'numeric', month: 'short',
                hour: '2-digit', minute: '2-digit', second: '2-digit'
            });
        }
        updateClock();
        setInterval(updateClock, 1000);

        // Stat Card Entrance Animation
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.stat-card');
            cards.forEach((card, i) => {
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.transform = 'translateY(16px)';
                    requestAnimationFrame(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    });
                }, i * 120);
            });
        });

        function toggleCustomDate(){
            const filterSlct = document.getElementById('filterSlct');
            const customDateFields = document.getElementById('customDateFields');

            if(filterSlct.value === 'custom'){
                customDateFields.classList.remove('hidden');
                customDateFields.classList.add('flex');
            } else {
                customDateFields.classList.remove('flex');
                customDateFields.classList.add('hidden');
            }
        }

        // Weekly Line Chart
        const chartData = document.getElementById('chartData');
        const weekLabels = JSON.parse(chartData.dataset.weekLabels);
        const weekValues = JSON.parse(chartData.dataset.weekValues);
        const statusData = JSON.parse(chartData.dataset.statusCounts); // Fixed original bug typo here

        const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
        
        const greenGradient = weeklyCtx.createLinearGradient(0, 0, 0, 200);
        greenGradient.addColorStop(0, 'rgba(16, 185, 129, 0.25)');
        greenGradient.addColorStop(1, 'rgba(16, 185, 129, 0.00)');

        const weeklyChart = new Chart(weeklyCtx, {
            type: 'line',
            data: {
                labels: weekLabels,
                datasets: [{
                    label: 'Jumlah Riwayat Status',
                    data: weekValues,
                    fill: true,
                    backgroundColor: greenGradient,
                    borderColor: '#10b981',
                    borderWidth: 3,
                    tension: 0.35,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#10b981',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    onComplete: () => {
                        document.getElementById('chartSpinner').style.display = 'none';
                        document.getElementById('weeklyChart').classList.remove('opacity-0');
                        document.getElementById('weeklyChart').classList.add('opacity-100');
                    }
                },
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, color: '#9ca3af', font: { size: 11 } },
                        grid: { color: 'rgba(0,0,0,0.03)' },
                    },
                    x: {
                        ticks: { color: '#9ca3af', font: { size: 10 } },
                        grid: { display: false },
                    }
                }
            }
        });

        // Status Donut Chart
        const statusLabels = ['Antrean', 'Dicuci', 'Disetrika', 'Siap', 'Selesai'];
        const statusKeys = ['queue', 'washed', 'ironed', 'ready', 'done'];
        const statusValues = statusKeys.map(k => statusData[k] ?? 0);
        const donutColors = ['#60a5fa', '#fb923c', '#facc15', '#4ade80', '#9ca3af'];

        const donutCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusValues.every(v => v === 0) ? [1] : statusValues,
                    backgroundColor: statusValues.every(v => v === 0) ? ['#e5e7eb'] : donutColors,
                    borderWidth: 0,
                    hoverOffset: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                animation: {
                    onComplete: () => {
                        document.getElementById('donutSpinner').style.display = 'none';
                        document.getElementById('statusChart').classList.remove('opacity-0');
                        document.getElementById('statusChart').classList.add('opacity-100');
                    }
                },
                plugins: { legend: { display: false }, tooltip: { enabled: !statusValues.every(v => v === 0) } }
            }
        });

        // Toast Auto-hide
        setTimeout(() => {
            document.querySelectorAll('.toast-message').forEach(t => {
                t.style.transition = 'opacity 0.5s, transform 0.5s';
                t.style.opacity = '0';
                t.style.transform = 'translateX(100%)';
                setTimeout(() => t.remove(), 500);
            });
        }, 3500);
    </script>

</x-app-layout>