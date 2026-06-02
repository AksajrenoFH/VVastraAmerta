<x-guest-layout>
    <x-slot name="title">Masuk ke Akun</x-slot>

    <div class="text-center mb-10">
        <h1 class="text-3xl font-extrabold text-[#1F2A44] mb-2">Selamat Datang!</h1>
        <p class="text-[#1F2A44]/60 font-medium italic text-sm text-balance">Masukkan email dan password untuk masuk ke akun admin
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <div>
            <label class="block text-sm font-bold text-[#1F2A44] mb-2 ml-1">Email Address</label>
            <input type="email" name="email" class="w-full px-5 py-4 rounded-2xl input-custom text-sm font-medium"
                placeholder="mail@example.com" required>
        </div>

        <div>
            <label class="text-sm font-bold text-[#1F2A44]">Password</label>
            <input type="password" name="password" class="w-full px-5 py-4 rounded-2xl input-custom text-sm font-medium"
                placeholder="••••••••" required>
        </div>

        <button type="submit"
            class="w-full py-4 bg-[#427AB5] text-white rounded-2xl font-bold text-lg shadow-[0_10px_25px_rgba(66,122,181,0.3)] hover:translate-y-[-2px] transition-all active:scale-[0.97]">
            Masuk Sekarang
        </button>
    </form>
</x-guest-layout>