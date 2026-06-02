<x-app-layout>
    <div class="mb-8 flex items-center justify-between flex-wrap gap-4">
        <div>
            <p class="text-xs font-bold text-[#427AB5] uppercase tracking-widest mb-1">
                <a href="{{ route('transaction.index') }}" class="hover:underline">Transaksi</a> / Detail
            </p>
            <h1 class="text-3xl font-800 text-[#1F2A44] tracking-tight">{{ $transaction->invoice_id }}</h1>
        </div>
        <div class="flex gap-3 flex-wrap">
            @if($transaction->status === 'ready' && $transaction->customer && $transaction->customer->phone_number)
                @php
                    $phone = preg_replace('/[^0-9]/', '', $transaction->customer->phone_number);
                    if (str_starts_with($phone, '0')) {
                        $phone = '62' . substr($phone, 1);
                    }
                    $message = "Halo Kak " . ($transaction->customer->shortname ?? $transaction->customer->user->name) . ", pesanan laundry Anda dengan invoice *" . $transaction->invoice_id . "* sudah selesai dan siap diambil. Silakan kabari kami ya Kak jika ingin diambil hari ini di jam berapa. Terima kasih!";
                    $waUrl = "https://wa.me/" . $phone . "?text=" . urlencode($message);
                @endphp
                <a href="{{ $waUrl }}" target="_blank"
                    class="bg-[#25D366] text-white px-6 py-3 rounded-2xl font-bold flex items-center gap-2 shadow-lg hover:scale-105 transition-all text-sm">
                    <i class="ri-whatsapp-line text-white"></i> Hubungi Pelanggan
                </a>
            @endif
            @if($transaction->payment_status === 'paid')
                <a href="{{ route('transaction.receipt', $transaction->id) }}"
                    class="bg-[#427AB5] text-white px-6 py-3 rounded-2xl font-bold flex items-center gap-2 shadow-lg hover:scale-105 transition-all text-sm">
                    <i class="ri-printer-line text-[#F7DD7D]"></i> Print Resi
                </a>
            @endif
            <a href="{{ route('transaction.edit', $transaction->id) }}"
                class="bg-[#427AB5] text-white px-6 py-3 rounded-2xl font-bold flex items-center gap-2 shadow-lg hover:scale-105 transition-all text-sm">
                <i class="ri-edit-box-line text-[#F7DD7D]"></i> Edit Transaksi
            </a>
            <a href="{{ route('transaction.index') }}"
                class="px-6 py-3 rounded-2xl font-bold text-gray-500 bg-gray-100 hover:bg-gray-200 transition-all text-sm">
                Kembali
            </a>
        </div>
    </div>

    @php
        $statusMap = [
            'queue' => ['label' => 'Antrian', 'color' => 'amber', 'icon' => 'ri-hourglass-line', 'step' => 1],
            'washed' => ['label' => 'Dicuci', 'color' => 'sky', 'icon' => 'ri-windy-line', 'step' => 2],
            'ironed' => ['label' => 'Disetrika', 'color' => 'red', 'icon' => 'ri-fire-line', 'step' => 3],
            'ready' => ['label' => 'Siap Diambil', 'color' => 'green', 'icon' => 'ri-archive-line', 'step' => 4],
            'done' => ['label' => 'Selesai', 'color' => 'slate', 'icon' => 'ri-check-double-line', 'step' => 5],
        ];
        $current = $statusMap[$transaction->status] ?? ['label' => $transaction->status, 'step' => 0];
        $steps = [
            ['key' => 'queue', 'label' => 'Antrian', 'icon' => 'ri-hourglass-line'],
            ['key' => 'washed', 'label' => 'Dicuci', 'icon' => 'ri-windy-line'],
            ['key' => 'ironed', 'label' => 'Disetrika', 'icon' => 'ri-fire-line'],
            ['key' => 'ready', 'label' => 'Siap Diambil', 'icon' => 'ri-archive-line'],
            ['key' => 'done', 'label' => 'Selesai', 'icon' => 'ri-check-double-line'],
        ];
    @endphp

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <!-- Kolom Kiri (span 2): Info Utama -->
        <div class="xl:col-span-2 space-y-6">

            <!-- Card: Info Transaksi -->
            <div class="bg-white rounded-[2rem] border border-[#1F2A44]/5 p-7 shadow-sm">
                <h3 class="text-sm font-black text-[#1F2A44]/40 uppercase tracking-widest mb-5 flex items-center gap-2">
                    <i class="ri-receipt-line text-[#427AB5]"></i> Informasi Transaksi
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-5">
                    <div>
                        <p class="text-[10px] font-black text-[#1F2A44]/40 uppercase tracking-widest mb-1">Invoice ID
                        </p>
                        <p class="font-bold text-[#427AB5] text-sm">{{ $transaction->invoice_id }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-[#1F2A44]/40 uppercase tracking-widest mb-1">Tanggal Masuk
                        </p>
                        <p class="font-bold text-[#1F2A44] text-sm">{{ $transaction->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-[#1F2A44]/40 uppercase tracking-widest mb-1">Diinput Oleh
                        </p>
                        <p class="font-bold text-[#1F2A44] text-sm">{{ $transaction->admin->name ?? 'Admin' }}</p>
                    </div>
                    <div class="col-span-2 md:col-span-3 border-t border-gray-100 pt-4 mt-2">
                        <p class="text-[10px] font-black text-[#1F2A44]/40 uppercase tracking-widest mb-3">Detail Layanan</p>
                        <div class="space-y-3">
                            @foreach($transaction->services as $service)
                                <div class="flex justify-between items-center text-sm border-b border-gray-50 pb-2.5 last:border-0 last:pb-0">
                                    <div>
                                        <p class="font-bold text-[#1F2A44]">{{ $service->service_name }}</p>
                                        <p class="text-[10px] text-[#1F2A44]/40">
                                            @if(($service->pivot->package_type ?? 'reguler') === 'kilat')
                                                <span class="text-orange-500 font-black">KILAT</span> •
                                            @endif
                                            Estimasi Selesai: {{ ($service->pivot->package_type ?? 'reguler') === 'kilat' ? ceil($service->estimated_day / 2) : $service->estimated_day }} Hari
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-[#1F2A44]">{{ $service->pivot->quantity }} {{ $service->unit }}</p>
                                        <p class="text-[10px] text-[#427AB5] font-black">Rp {{ number_format($service->pivot->price * $service->pivot->quantity, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-5 border-t border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-black text-[#1F2A44]/40 uppercase tracking-widest mb-1">Total Harga
                        </p>
                        <p class="text-3xl font-black text-[#427AB5]">Rp
                            {{ number_format($transaction->total_price, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-black text-[#1F2A44]/40 uppercase tracking-widest mb-1">Status Saat
                            Ini</p>
                        <span
                            class="text-lg font-black {{ 'text-' . ($statusMap[$transaction->status]['color'] ?? 'gray') . '-500' }} uppercase tracking-tighter">
                            <i class="{{ $statusMap[$transaction->status]['icon'] ?? 'ri-question-line' }} mr-1"></i>
                            {{ $current['label'] }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Card: Pelanggan -->
            <div class="bg-white rounded-[2rem] border border-[#1F2A44]/5 p-7 shadow-sm">
                <h3 class="text-sm font-black text-[#1F2A44]/40 uppercase tracking-widest mb-5 flex items-center gap-2">
                    <i class="ri-user-line text-[#427AB5]"></i> Informasi Pelanggan
                </h3>
                <div class="flex items-center gap-4">
                    <div
                        class="w-14 h-14 rounded-2xl bg-[#427AB5]/10 flex items-center justify-center text-[#427AB5] text-2xl font-black">
                        {{ strtoupper(substr($transaction->customer->user->name ?? 'C', 0, 1)) }}
                    </div>
                    <div class="flex-1 grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-[10px] font-black text-[#1F2A44]/40 uppercase tracking-widest mb-0.5">Nama
                                Lengkap</p>
                            <p class="font-bold text-[#1F2A44]">{{ $transaction->customer->user->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-[#1F2A44]/40 uppercase tracking-widest mb-0.5">Nama
                                Panggilan</p>
                            <p class="font-bold text-[#1F2A44]">{{ $transaction->customer->shortname ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-[#1F2A44]/40 uppercase tracking-widest mb-0.5">Email
                            </p>
                            <p class="font-bold text-[#1F2A44] text-sm">{{ $transaction->customer->user->email ?? '-' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-[#1F2A44]/40 uppercase tracking-widest mb-0.5">No.
                                Telepon</p>
                            <p class="font-bold text-[#1F2A44]">{{ $transaction->customer->phone_number ?? '-' }}</p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-[10px] font-black text-[#1F2A44]/40 uppercase tracking-widest mb-0.5">Alamat
                            </p>
                            <p class="font-bold text-[#1F2A44] text-sm">{{ $transaction->customer->address ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card: Pembayaran -->
            <div class="bg-white rounded-[2rem] border border-[#1F2A44]/5 p-7 shadow-sm">
                <h3 class="text-sm font-black text-[#1F2A44]/40 uppercase tracking-widest mb-5 flex items-center gap-2">
                    <i class="ri-bank-card-line text-[#427AB5]"></i> Informasi Pembayaran
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-5">
                    <div>
                        <p class="text-[10px] font-black text-[#1F2A44]/40 uppercase tracking-widest mb-1">Metode</p>
                        <p class="font-bold text-[#1F2A44] capitalize">
                            <i
                                class="{{ $transaction->payment_method === 'cash' ? 'ri-money-dollar-circle-line' : ($transaction->payment_method === 'qris' ? 'ri-qr-code-line' : 'ri-bank-line') }} mr-1 text-[#427AB5]"></i>
                            {{ $transaction->payment_method === 'cash' ? 'Cash / Tunai' : ($transaction->payment_method === 'qris' ? 'QRIS' : 'Transfer Bank') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-[#1F2A44]/40 uppercase tracking-widest mb-1">Status Bayar
                        </p>
                        @if($transaction->payment_status === 'paid')
                            <span class="px-3 py-1 rounded-lg bg-green-100 text-green-700 text-xs font-black uppercase">✓ Lunas</span>
                        @elseif($transaction->payment_status === 'partial')
                            <span class="px-3 py-1 rounded-lg bg-yellow-100 text-yellow-700 text-xs font-black uppercase">⌛ Cicilan</span>
                        @else
                            <span class="px-3 py-1 rounded-lg bg-red-100 text-red-600 text-xs font-black uppercase">✗ Belum Bayar</span>
                        @endif
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-[#1F2A44]/40 uppercase tracking-widest mb-1">Waktu Bayar
                        </p>
                        <p class="font-bold text-[#1F2A44] text-sm">
                            {{ $transaction->paid_at ? $transaction->paid_at->format('d M Y, H:i') : '-' }}
                        </p>
                    </div>
                </div>

                @if($transaction->payment_proof)
                    <div class="mt-5 pt-4 border-t border-gray-100">
                        <p class="text-[10px] font-black text-[#1F2A44]/40 uppercase tracking-widest mb-3">Bukti Pembayaran
                        </p>
                        <img src="{{ asset('storage/' . $transaction->payment_proof) }}" alt="Bukti Pembayaran"
                            class="max-h-48 rounded-2xl border border-gray-200 object-cover">
                    </div>
                @endif
            </div>
        </div>

        <!-- Kolom Kanan: Timeline Status + Foto Pakaian -->
        <div class="space-y-6">

            <!-- Card: Timeline Progress -->
            <div class="bg-white rounded-[2rem] border border-[#1F2A44]/5 p-7 shadow-sm">
                <h3 class="text-sm font-black text-[#1F2A44]/40 uppercase tracking-widest mb-6 flex items-center gap-2">
                    <i class="ri-road-map-line text-[#427AB5]"></i> Progress Cucian
                </h3>
                <div class="relative">
                    <!-- Garis vertikal -->
                    <div class="absolute left-5 top-5 bottom-5 w-0.5 bg-gray-100"></div>

                    <div class="space-y-6">
                        @foreach($steps as $index => $step)
                            @php
                                $stepNum = $index + 1;
                                $isDone = $stepNum <= $current['step'];
                                $isCurrent = $stepNum === $current['step'];
                            @endphp
                            <div class="flex items-center gap-4 relative">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center z-10 flex-shrink-0 transition-all
                                                    {{ $isDone ? 'bg-[#427AB5] text-white shadow-lg shadow-blue-300/40' : 'bg-gray-100 text-gray-400' }}
                                                    {{ $isCurrent ? 'ring-4 ring-[#427AB5]/20 scale-110' : '' }}">
                                    <i class="{{ $step['icon'] }} text-lg"></i>
                                </div>
                                <div>
                                    <p class="font-black text-sm {{ $isDone ? 'text-[#1F2A44]' : 'text-gray-400' }}">
                                        {{ $step['label'] }}
                                    </p>
                                    @if($isCurrent)
                                        <p class="text-[10px] text-[#427AB5] font-bold uppercase tracking-wider">Status Saat Ini
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Card: Foto Pakaian -->
            @if($transaction->cloth_photo)
                <div class="bg-white rounded-[2rem] border border-[#1F2A44]/5 p-7 shadow-sm">
                    <h3 class="text-sm font-black text-[#1F2A44]/40 uppercase tracking-widest mb-4 flex items-center gap-2">
                        <i class="ri-t-shirt-line text-[#427AB5]"></i> Foto Pakaian
                    </h3>
                    <img src="{{ asset('storage/' . $transaction->cloth_photo) }}" alt="Foto Pakaian"
                        class="w-full rounded-2xl border border-gray-200 object-cover">
                </div>
            @endif

            <!-- Card: Ringkasan Cepat -->
            <div class="bg-gradient-to-br from-[#427AB5] to-[#1F2A44] rounded-[2rem] p-7 text-white shadow-xl">
                <h3 class="text-sm font-black text-white/60 uppercase tracking-widest mb-5">Ringkasan Layanan</h3>
                <div class="space-y-4">
                    @php
                        $maxEstimatedDay = 0;
                    @endphp
                    @foreach($transaction->services as $service)
                        @php
                            $est = ($service->pivot->package_type ?? 'reguler') === 'kilat' ? ceil($service->estimated_day / 2) : $service->estimated_day;
                            $maxEstimatedDay = max($maxEstimatedDay, $est);
                        @endphp
                        <div class="border-b border-white/10 pb-3 last:border-0 last:pb-0">
                            <p class="font-bold text-white text-sm mb-1">{{ $service->service_name }}</p>
                            <div class="flex justify-between items-center text-white/70 text-xs">
                                <span>{{ $service->pivot->quantity }} {{ $service->unit }} @ Rp {{ number_format($service->pivot->price, 0, ',', '.') }}</span>
                                <span class="font-bold text-white">Rp {{ number_format($service->pivot->price * $service->pivot->quantity, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                    <div class="h-px bg-white/20 my-2"></div>
                    <div class="flex justify-between items-center">
                        <span class="text-white font-black text-sm uppercase">Total</span>
                        <span class="font-black text-xl text-[#F7DD7D]">Rp
                            {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-white/70 text-sm font-semibold">Telah Dibayar</span>
                        <span class="font-black text-white">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
                    </div>
                    @if($transaction->total_price - $transaction->paid_amount > 0)
                    <div class="flex justify-between items-center">
                        <span class="text-red-300 text-sm font-bold">Sisa Tagihan</span>
                        <span class="font-black text-red-300">Rp {{ number_format($transaction->total_price - $transaction->paid_amount, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between items-center">
                        <span class="text-white/70 text-sm font-semibold">Estimasi (Maksimal)</span>
                        <span class="font-black text-[#F7DD7D]">{{ $maxEstimatedDay }} Hari</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>