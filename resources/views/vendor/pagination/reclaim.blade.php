@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman"
         class="flex flex-col md:flex-row items-center justify-between gap-4">

        <p class="text-[0.9375rem] text-gray-500">
            Menampilkan
            <span class="font-semibold text-gray-900">{{ $paginator->firstItem() }}</span>
            &ndash;
            <span class="font-semibold text-gray-900">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-semibold text-gray-900">{{ $paginator->total() }}</span>
            data
        </p>

        <div class="flex items-center gap-2">

            @if ($paginator->onFirstPage())
                <span class="h-[2.75rem] px-4 rounded-lg border border-gray-200 text-gray-300
                             flex items-center gap-2 text-[0.9375rem] font-semibold cursor-not-allowed">
                    <svg width="16" height="16" class="w-4 h-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="h-[2.75rem] px-4 rounded-lg border border-gray-300 text-gray-700
                          flex items-center gap-2 text-[0.9375rem] font-semibold
                          hover:bg-[#EFF8F1] hover:border-gray-400 transition">
                    <svg width="16" height="16" class="w-4 h-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    Sebelumnya
                </a>
            @endif

            <div class="hidden sm:flex items-center gap-2">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="w-[2.75rem] h-[2.75rem] flex items-center justify-center text-gray-400">
                            {{ $element }}
                        </span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page"
                                      class="w-[2.75rem] h-[2.75rem] rounded-lg bg-[#EE6D3A] border border-[#EE6D3A]
                                             text-white flex items-center justify-center
                                             text-[0.9375rem] font-bold">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="Ke halaman {{ $page }}"
                                   class="w-[2.75rem] h-[2.75rem] rounded-lg border border-gray-300 text-gray-700
                                          flex items-center justify-center text-[0.9375rem] font-semibold
                                          hover:bg-[#EFF8F1] hover:border-gray-400 transition">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="h-[2.75rem] px-4 rounded-lg border border-gray-300 text-gray-700
                          flex items-center gap-2 text-[0.9375rem] font-semibold
                          hover:bg-[#EFF8F1] hover:border-gray-400 transition">
                    Selanjutnya
                    <svg width="16" height="16" class="w-4 h-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </a>
            @else
                <span class="h-[2.75rem] px-4 rounded-lg border border-gray-200 text-gray-300
                             flex items-center gap-2 text-[0.9375rem] font-semibold cursor-not-allowed">
                    Selanjutnya
                    <svg width="16" height="16" class="w-4 h-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </span>
            @endif

        </div>
    </nav>
@endif
