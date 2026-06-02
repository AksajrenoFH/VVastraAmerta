<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshClean Laundry - Wangi & Rapi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FFE8BE; /* Background */
            color: #1F2A44; /* Text Gelap */
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center">

    <header class="w-full lg:max-w-6xl max-w-[335px] py-6 px-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-[#427AB5] rounded-lg flex items-center justify-center shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="text-[#F7DD7D] w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
                <span class="font-bold text-xl tracking-tight text-[#1F2A44]">FreshClean</span>
            </div>

            @if (Route::has('login'))
                <nav class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" 
                           class="px-5 py-2 bg-[#427AB5] text-white rounded-full font-semibold text-sm hover:bg-[#356394] transition-all shadow-md">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" 
                           class="px-5 py-2 text-[#1F2A44] font-semibold text-sm hover:text-[#427AB5] transition-colors">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" 
                               class="px-6 py-2 border-2 border-[#427AB5] text-[#427AB5] rounded-full font-semibold text-sm hover:bg-[#427AB5] hover:text-white transition-all">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>
    </header>

    <main class="flex-1 flex flex-col items-center justify-center text-center px-6 max-w-4xl">
        <div class="inline-block px-4 py-1.5 mb-6 rounded-full bg-[#F7DD7D] text-[#1F2A44] text-xs font-bold uppercase tracking-wider">
            ✨ Laundry Terpercaya di Kota Anda
        </div>
        
        <h1 class="text-5xl md:text-7xl font-extrabold mb-6 leading-tight">
            Pakaian Bersih, <br>
            <span class="text-[#427AB5]">Hati Pun Senang.</span>
        </h1>
        
        <p class="text-lg md:text-xl opacity-80 mb-10 max-w-2xl">
            Solusi laundry profesional dengan teknologi modern. Kami merawat pakaian Anda seperti milik kami sendiri. Cepat, bersih, dan harum maksimal!
        </p>

        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('register') }}" 
               class="px-10 py-4 bg-[#427AB5] text-white rounded-xl font-bold text-lg shadow-xl hover:translate-y-[-2px] hover:shadow-2xl transition-all">
                Mulai Cuci Sekarang
            </a>
            <div class="flex items-center gap-3 px-6 py-4 bg-white/50 backdrop-blur-sm rounded-xl border border-[#F7DD7D]">
                <div class="flex -space-x-2">
                    <div class="w-8 h-8 rounded-full border-2 border-[#FFE8BE]">
                        <img src="https://i.pravatar.cc/150?u=sadewa" alt="" class="w-full h-full object-cover rounded-full">
                    </div>
                    <div class="w-8 h-8 rounded-full border-2 border-[#FFE8BE]">
                        <img src="https://i.pravatar.cc/150?u=nakula" alt="" class="w-full h-full object-cover rounded-full">
                    </div>
                    <div class="w-8 h-8 rounded-full border-2 border-[#FFE8BE]">
                        <img src="https://i.pravatar.cc/150?u=arjuna" alt="" class="w-full h-full object-cover rounded-full">
                    </div>
                    <div class="w-8 h-8 bg-white rounded-full border-2 border-[#FFE8BE]">
                        <h1>...</h1>
                    </div>
                </div>
                <span class="text-sm font-medium">1.2k+ Customer Puas</span>
            </div>
        </div>

        <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-8 opacity-60">
            <div class="flex flex-col items-center gap-2">
                <span class="text-2xl">⚡</span>
                <p class="text-xs font-bold uppercase">Express 24 Jam</p>
            </div>
            <div class="flex flex-col items-center gap-2">
                <span class="text-2xl">🛡️</span>
                <p class="text-xs font-bold uppercase">Garansi Rusak</p>
            </div>
            <div class="flex flex-col items-center gap-2">
                <span class="text-2xl">🚚</span>
                <p class="text-xs font-bold uppercase">Antar Jemput</p>
            </div>
            <div class="flex flex-col items-center gap-2">
                <span class="text-2xl">🌸</span>
                <p class="text-xs font-bold uppercase">Parfum Premium</p>
            </div>
        </div>
    </main>

    <footer class="py-10 text-sm opacity-50 font-medium">
        &copy; 2024 FreshClean Laundry. All Rights Reserved.
    </footer>

</body>
</html>