@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between py-4 border-t border-[#1F2A44]/5 mt-6">
        <div class="flex justify-between flex-1 sm:hidden gap-3">
            @if ($paginator->onFirstPage())
                <span class="relative inline-flex items-center justify-center px-4 h-9 text-xs font-black uppercase tracking-wider text-[#1F2A44]/30 bg-white/40 border border-[#1F2A44]/5 rounded-xl cursor-default select-none">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="relative inline-flex items-center justify-center px-4 h-9 text-xs font-black uppercase tracking-wider text-[#1F2A44] bg-white border border-[#1F2A44]/10 rounded-xl hover:bg-[#FFE8BE]/50 transition-all">
                    Sebelumnya
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="relative inline-flex items-center justify-center px-4 h-9 text-xs font-black uppercase tracking-wider text-[#1F2A44] bg-white border border-[#1F2A44]/10 rounded-xl hover:bg-[#FFE8BE]/50 transition-all">
                    Selanjutnya
                </a>
            @else
                <span class="relative inline-flex items-center justify-center px-4 h-9 text-xs font-black uppercase tracking-wider text-[#1F2A44]/30 bg-white/40 border border-[#1F2A44]/5 rounded-xl cursor-default select-none">
                    Selanjutnya
                </span>
            @endif
        </div>

        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold text-[#1F2A44]/60 uppercase tracking-wider">
                    Menampilkan
                    <span class="font-black text-[#1F2A44]">{{ $paginator->firstItem() }}</span>
                    sampai
                    <span class="font-black text-[#1F2A44]">{{ $paginator->lastItem() }}</span>
                    dari
                    <span class="font-black text-[#427AB5]">{{ $paginator->total() }}</span>
                    data
                </p>
            </div>

            <div>
                <span class="relative z-0 inline-flex items-center shadow-sm rounded-xl overflow-hidden border border-[#1F2A44]/5 bg-white p-1 gap-1">
                    {{-- Tombol Ke Halaman Sebelumnya --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}" class="flex items-center">
                            <span class="relative inline-flex items-center justify-center w-9 h-9 text-[#1F2A44]/30 bg-transparent rounded-lg cursor-default" aria-hidden="true">
                                <i class="ri-arrow-left-s-line text-lg leading-none"></i>
                            </span>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}" class="relative inline-flex items-center justify-center w-9 h-9 text-[#1F2A44] hover:bg-[#FFE8BE]/40 rounded-lg transition-all">
                            <i class="ri-arrow-left-s-line text-lg leading-none"></i>
                        </a>
                    @endif

                    {{-- Elemen-Elemen Halaman Angka --}}
                    @foreach ($elements as $element)
                        {{-- Elemen String Titik Tiga "..." --}}
                        @if (is_string($element))
                            <span aria-disabled="true" class="relative inline-flex items-center justify-center min-w-[2.25rem] h-9 text-xs font-black text-[#1F2A44]/30 cursor-default select-none">
                                {{ $element }}
                            </span>
                        @endif

                        {{-- Array Link Halaman --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page" class="flex items-center">
                                        <span class="relative inline-flex items-center justify-center min-w-[2.25rem] h-9 px-3 text-xs font-black text-white bg-[#427AB5] rounded-lg shadow-md shadow-blue-500/10 cursor-default select-none">
                                            {{ $page }}
                                        </span>
                                    </span>
                                @else
                                    <a href="{{ $url }}" aria-label="{{ __('Go to page :page', ['page' => $page]) }}" class="relative inline-flex items-center justify-center min-w-[2.25rem] h-9 px-3 text-xs font-black text-[#1F2A44]/70 hover:text-[#1F2A44] hover:bg-[#FFE8BE]/40 rounded-lg transition-all">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Tombol Ke Halaman Selanjutnya --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}" class="relative inline-flex items-center justify-center w-9 h-9 text-[#1F2A44] hover:bg-[#FFE8BE]/40 rounded-lg transition-all">
                            <i class="ri-arrow-right-s-line text-lg leading-none"></i>
                        </a>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif