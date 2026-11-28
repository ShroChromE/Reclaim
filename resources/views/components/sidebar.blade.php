@php
    $links = [
        [
            'route'    => 'items.index',
            'icon'     => 'images/icons/lost_and_found.svg',
            'title'    => 'Lost & Found',
            'subtitle' => 'List barang yang hilang & ditemukan',
        ],
        [
            'route'    => 'admin.items.index',
            'admin'    => true,
            'icon'     => 'images/icons/manage_items.svg',
            'title'    => 'Manage Items & Claims',
            'subtitle' => 'Kelola barang & klaim masuk',
        ],
        [
            'route'    => 'admin.dashboard',
            'admin'    => true,
            'icon'     => 'images/icons/admin_db.svg',
            'title'    => 'Admin Dashboard',
            'subtitle' => 'Dashboard untuk admin',
        ],
        [
            'route'    => 'my-reports.index',
            'icon'     => 'images/icons/my_reports.svg',
            'title'    => 'My Reports & Claims',
            'subtitle' => 'Laporan & klaim saya',
        ],
        [
            'route'    => 'items.create',
            'icon'     => 'images/icons/report_item.svg',
            'title'    => 'Report Item',
            'subtitle' => 'Laporkan barang hilang / ditemukan',
        ],
    ];
@endphp

<aside class="w-[17.25rem] flex-shrink-0">

    <div class="fixed top-0 bottom-0 w-[17.25rem] bg-[#202324] text-white px-2 py-6 flex flex-col overflow-y-auto">

        <div class="px-5 mb-8 flex items-center gap-3">
            <div class="w-14 h-14 shrink-0 rounded-2xl bg-white flex items-center justify-center">
                <img src="{{ asset('images/logo.png') }}" alt="Reclaim" class="w-10 h-10 object-contain">
            </div>
            <div>
                <h2 class="text-[1.375rem] font-bold leading-tight">RECLAIM</h2>
                <p class="text-[0.6875rem] text-gray-400 font-semibold">LOST & FOUND</p>
            </div>
        </div>

        <nav class="space-y-2">
            @foreach ($links as $link)
                @continue(($link['admin'] ?? false) && ! auth()->user()?->isAdmin())
                <a href="{{ route($link['route']) }}"
                   class="flex items-center gap-4 px-5 py-3 rounded-xl transition
                          {{ request()->routeIs($link['route']) ? 'bg-[#303435]' : 'hover:bg-[#303435]' }}">
                    <img src="{{ asset($link['icon']) }}" alt="" class="w-7 h-7 shrink-0 object-contain brightness-0 invert">
                    <div class="min-w-0">   
                        <p class="text-[0.9375rem] font-semibold">{{ $link['title'] }}</p>
                        <p class="text-[0.6875rem] text-gray-400">{{ $link['subtitle'] }}</p>
                    </div>
                </a>
            @endforeach
        </nav>

        @auth
            <div class="mt-auto pt-6 border-t border-[#303435]">
                <div class="px-3 pb-4">
                    <p class="text-[1.0625rem] font-bold truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[0.75rem] text-gray-400 truncate">{{ auth()->user()->email }}</p>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="px-2">
                    @csrf
                    <button type="submit"
                            class="w-full h-[3.4375rem] rounded-[0.625rem] bg-[#EE6D3A] text-white
                                   text-[1rem] font-bold hover:bg-[#DD5F30] transition">
                        Logout
                    </button>
                </form>
            </div>
        @endauth

    </div>
</aside>
