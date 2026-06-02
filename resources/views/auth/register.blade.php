<x-guest-layout>
    <x-slot name="title">Daftar Akun Baru</x-slot>

    <div x-data="{ step: 1 }">
        <div class="flex items-center justify-center gap-2 mb-10">
            <template x-for="i in [1, 2]">
                <div class="h-2 rounded-full transition-all duration-500" 
                     :class="step >= i ? 'w-10 bg-[#427AB5]' : 'w-4 bg-[#1F2A44]/10'"></div>
            </template>
        </div>

        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-[#1F2A44]" x-text="step === 1 ? 'Data Akun' : 'Detail Profil'"></h1>
            <p class="text-[#1F2A44]/60 font-medium text-sm" x-text="step === 1 ? 'Lengkapi informasi login anda' : 'Lengkapi data pengiriman & kontak'"></p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf
            
            <div x-show="step === 1" x-transition.opacity>
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-[#1F2A44] mb-2 ml-1">Nama Lengkap</label>
                        <input type="text" name="name" class="w-full px-5 py-4 rounded-2xl input-custom text-sm font-medium" placeholder="Budi Sudarsono">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-[#1F2A44] mb-2 ml-1">Email</label>
                        <input type="email" name="email" class="w-full px-5 py-4 rounded-2xl input-custom text-sm font-medium" placeholder="mail@example.com">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-bold text-[#1F2A44] mb-2 ml-1">Password</label>
                            <input type="password" name="password" class="w-full px-5 py-4 rounded-2xl input-custom text-sm font-medium" placeholder="••••••••">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-[#1F2A44] mb-2 ml-1">Confirm</label>
                            <input type="password" name="password_confirmation" class="w-full px-5 py-4 rounded-2xl input-custom text-sm font-medium" placeholder="••••••••">
                        </div>
                    </div>
                    <button type="button" @click="step = 2" class="w-full py-4 bg-[#427AB5] text-white rounded-2xl font-bold text-lg shadow-lg flex items-center justify-center gap-2 mt-4 transition-all">
                        Lanjut
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>

            <div x-show="step === 2" x-transition.opacity x-cloak>
                <div class="space-y-5">
                    <div x-data="{ nickname: '' }">
                        <label class="block text-sm font-bold text-[#1F2A44] mb-1 ml-1">Nickname</label>
                        <p class="text-[10px] font-bold text-[#427AB5]/70 mb-2 ml-1 uppercase tracking-widest">Digunakan sebagai ID transaksi</p>
                        <input type="text" x-model="nickname" name="nickname" 
                               class="w-full px-5 py-4 rounded-2xl input-custom text-sm font-bold text-[#427AB5]" 
                               placeholder="ex: budisantosa"
                               @input="nickname = nickname.replace(/\s/g, '').toLowerCase()">
                        
                        <div class="flex items-center gap-1.5 mt-2 ml-1">
                            <div class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></div>
                            <span class="text-[11px] font-bold text-red-500 italic">Hanya huruf kecil, angka, dan tanpa spasi!</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-[#1F2A44] mb-2 ml-1">No. WhatsApp</label>
                        <input type="tel" name="phone" class="w-full px-5 py-4 rounded-2xl input-custom text-sm font-medium" placeholder="0812xxxxxxxx">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-[#1F2A44] mb-2 ml-1">Alamat Penjemputan</label>
                        <textarea name="address" rows="3" class="w-full px-5 py-4 rounded-2xl input-custom text-sm font-medium" placeholder="Nama Jalan, Blok, No Rumah..."></textarea>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="button" @click="step = 1" class="w-24 h-14 border-2 border-[#427AB5]/20 text-[#427AB5] rounded-2xl font-bold flex items-center justify-center hover:bg-white transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button type="submit" class="flex-1 h-14 bg-[#1F2A44] text-white rounded-2xl font-bold text-lg shadow-xl active:scale-[0.98] transition-all">
                            Selesaikan Pendaftaran
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <p class="text-center text-sm font-semibold text-[#1F2A44]/40 mt-10">
            Sudah ada akun? <a href="{{ route('login') }}" class="text-[#427AB5] font-bold hover:underline">Log in</a>
        </p>
    </div>
</x-guest-layout>