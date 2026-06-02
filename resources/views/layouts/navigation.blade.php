<aside class="fixed inset-y-0 left-0 z-50 w-72 bg-[#1F2A44] text-white transition-transform duration-300 transform lg:translate-x-0 lg:static lg:inset-y-0 shadow-2xl flex flex-col">
    
    <div class="flex items-center gap-3 px-8 py-10 shrink-0">
        <div class="w-14 h-14 rounded-xl flex items-center justify-center">
            <img src="{{ asset('VVastra/logoVV.png') }}" alt="">
        </div>
        <span class="text-xl font-extrabold tracking-tighter">VVastra Amerta<span class="text-[#427AB5]">.</span></span>
    </div>

    <nav class="px-4 space-y-2 flex-1 overflow-y-auto">
        <p class="px-4 text-[10px] font-black text-gray-500 uppercase tracking-[3px] mb-4">Main Menu</p>
        
        <a href="{{ route('dashboard.index') }}" 
           class="{{ request()->routeIs('dashboard.*') ? 'bg-[#427AB5] text-white shadow-lg shadow-blue-600/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }} flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition-all group">
            <i class="ri-dashboard-fill text-xl {{ request()->routeIs('dashboard.*') ? 'text-[#F7DD7D]' : 'group-hover:text-[#F7DD7D]' }}"></i> 
            Dashboard
        </a>
        
        <a href="{{ route('user.index') }}" 
           class="{{ request()->routeIs('user.*') ? 'bg-[#427AB5] text-white shadow-lg shadow-blue-600/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }} flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition-all group">
            <i class="ri-team-fill text-xl {{ request()->routeIs('user.*') ? 'text-[#F7DD7D]' : 'group-hover:text-[#F7DD7D]' }}"></i> 
            User
        </a>
        
        <a href="{{ route('service.index') }}" 
           class="{{ request()->routeIs('service.*') ? 'bg-[#427AB5] text-white shadow-lg shadow-blue-600/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }} flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition-all group">
            <i class="ri-handbag-line text-xl {{ request()->routeIs('service.*') ? 'text-[#F7DD7D]' : 'group-hover:text-[#F7DD7D]' }}"></i> 
            Service
        </a>

        <a href="{{ route('transaction.index') }}" 
           class="{{ request()->routeIs('transaction.*') ? 'bg-[#427AB5] text-white shadow-lg shadow-blue-600/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }} flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition-all group">
            <i class="ri-wallet-3-line text-xl {{ request()->routeIs('transaction.*') ? 'text-[#F7DD7D]' : 'group-hover:text-[#F7DD7D]' }}"></i> 
            Transaksi
        </a>

        <hr class="border-[#F7DD7D]/10">

        <form method="POST" action="{{ route('logout') }}" id="logout-form">
            @csrf
            <button type="submit" class="w-full flex items-center gap-4 px-6 py-4 rounded-2xl font-bold text-red-400 hover:bg-red-500/10 transition-all">
                <i class="ri-logout-circle-r-line text-xl"></i> Keluar
            </button>
        </form>
    </nav>
</aside>