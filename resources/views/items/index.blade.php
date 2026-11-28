@extends('layouts.app')

@section('title', 'Lost & Found - Reclaim')

@section('content')

<div class="min-h-screen bg-white flex">

    <x-sidebar />

    <main class="flex-1 min-h-screen px-[3.75rem] py-[3.125rem]">
        <div class="max-w-[100rem] mx-auto">
            @if (session('success'))
                <div class="mb-6 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <h1 class="text-[2.125rem] font-bold text-gray-900">
                Lost & Found
            </h1>
            <p class="mt-2 text-[1.0625rem] text-gray-500">
                Daftar barang hilang dan ditemukan di lingkungan sekolah.
            </p>

            {{-- PENCARIAN --}}
            <form method="GET" action="{{ route('items.index') }}"
                  class="mt-8 bg-[#EFF8F1] rounded-[0.9375rem] p-5
                         flex flex-col md:flex-row gap-3 items-stretch">

                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama barang, lokasi, atau kategori..."
                       class="flex-1 h-[3.4375rem] rounded-xl border border-gray-200 px-4
                              text-[1rem] focus:outline-none focus:ring-2 focus:ring-[#EE6D3A]">

                <select name="category"
                        class="h-[3.4375rem] min-w-[12rem] rounded-xl border border-gray-200 px-4
                               text-[1rem] font-semibold bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}"
                            {{ request('category') === $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>

                <select name="status"
                        class="h-[3.4375rem] rounded-xl border border-gray-200 px-4
                               text-[1rem] font-semibold bg-white">
                    <option value="">Semua Status</option>
                    <option value="lost" {{ request('status') === 'lost' ? 'selected' : '' }}>Hilang</option>
                    <option value="found" {{ request('status') === 'found' ? 'selected' : '' }}>Ditemukan</option>
                    <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Sudah Dikembalikan</option>
                </select>

                <button type="submit"
                        class="h-[3.4375rem] px-8 rounded-xl bg-[#EE6D3A] text-white
                               text-[1rem] font-bold hover:bg-[#DD5F30] transition">
                    Cari
                </button>

            </form>

            {{-- STATISTIK --}}
            <div class="mt-8 grid grid-cols-1 md:grid-cols-4 gap-5">

                <div class="border border-gray-200 rounded-[0.9375rem] p-6">
                    <div class="flex items-baseline gap-3">
                        <span class="text-[2.25rem] font-bold text-gray-900">{{ $totalEntries }}</span>
                        <span class="text-[1.0625rem] font-semibold text-gray-900">Total Barang</span>
                    </div>
                    <p class="mt-1 text-[0.9375rem] text-gray-500">Semua barang terdaftar</p>
                </div>

                <div class="border border-gray-200 rounded-[0.9375rem] p-6">
                    <div class="flex items-baseline gap-3">
                        <span class="text-[2.25rem] font-bold text-gray-900">{{ $lostItems }}</span>
                        <span class="text-[1.0625rem] font-semibold text-gray-900">Hilang</span>
                    </div>
                    <p class="mt-1 text-[0.9375rem] text-gray-500">Barang yang hilang</p>
                </div>

                <div class="border border-gray-200 rounded-[0.9375rem] p-6">
                    <div class="flex items-baseline gap-3">
                        <span class="text-[2.25rem] font-bold text-gray-900">{{ $foundItems }}</span>
                        <span class="text-[1.0625rem] font-semibold text-gray-900">Ditemukan</span>
                    </div>
                    <p class="mt-1 text-[0.9375rem] text-gray-500">Barang yang ditemukan</p>
                </div>

                <div class="border border-gray-200 rounded-[0.9375rem] p-6">
                    <div class="flex items-baseline gap-3">
                        <span class="text-[2.25rem] font-bold text-gray-900">{{ $returnedItems }}</span>
                        <span class="text-[1.0625rem] font-semibold text-gray-900">Sudah Dikembalikan</span>
                    </div>
                    <p class="mt-1 text-[0.9375rem] text-gray-500">Barang sudah kembali</p>
                </div>

            </div>

            {{-- KATEGORI TERBANYAK --}}
            @php $maxCategory = $topCategories->max('total') ?: 1; @endphp
            <div class="mt-8 border border-gray-200 rounded-[0.9375rem] p-6">
                <h2 class="text-[1.25rem] font-bold text-gray-900">Kategori Terbanyak</h2>

                <div class="mt-5 space-y-5">
                    @forelse ($topCategories as $row)
                        <div class="flex items-center gap-5">
                            <p class="w-32 text-[1rem] font-semibold text-gray-900 truncate">
                                {{ $row->category }}
                            </p>
                            <div class="flex-1 h-3 rounded-full bg-gray-100 overflow-hidden">
                                <div class="h-full rounded-full bg-green-300"
                                     style="width: {{ ($row->total / $maxCategory) * 100 }}%;"></div>
                            </div>
                            <p class="w-8 text-right text-[1rem] text-gray-500">{{ $row->total }}</p>
                        </div>
                    @empty
                        <p class="text-[1rem] text-gray-500">Belum ada data.</p>
                    @endforelse
                </div>
            </div>

            {{-- TABEL (bagian ini diganti tanpa reload halaman, lihat resources/js/liveRegion.js) --}}
            <div data-live-region class="mt-10 transition-opacity">

                <div class="border border-gray-200 rounded-[0.9375rem] overflow-hidden">

                    {{-- TAB: 4 bagian sama lebar di atas tabel --}}
                    @php
                        $tabs = [
                            '' => 'Semua',
                            'lost' => 'Hilang',
                            'found' => 'Ditemukan',
                            'returned' => 'Sudah Dikembalikan',
                        ];
                    @endphp

                    <div class="grid grid-cols-2 md:grid-cols-4">
                        @foreach ($tabs as $value => $label)
                            <a href="{{ route('items.index', array_filter([
                                    'status' => $value ?: null,
                                    'search' => request('search'),
                                    'category' => request('category'),
                               ])) }}"
                               class="py-5 text-center text-[1.0625rem] font-semibold transition
                                      border-b-[3px] border-r border-r-gray-200 last:border-r-0
                                      {{ request('status', '') === $value
                                            ? 'text-gray-900 bg-[#EFF8F1] border-b-[#EE6D3A]'
                                            : 'text-gray-500 border-b-transparent hover:bg-gray-50 hover:text-gray-900' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>

                    {{-- HEADER TABEL --}}
                    <div class="grid grid-cols-[1.4fr_0.9fr_1.3fr_1.1fr_1.1fr_1fr] gap-4 px-6 py-4
                                text-[0.9375rem] font-semibold text-gray-500 bg-gray-50
                                border-t border-gray-200">
                        <span>Barang</span>
                        <span>Jenis</span>
                        <span>Lokasi</span>
                        <span>Tanggal</span>
                        <span>Status</span>
                        <span>Aksi</span>
                    </div>

                    {{-- BARIS --}}
                    @forelse ($items as $item)
                        <div class="grid grid-cols-[1.4fr_0.9fr_1.3fr_1.1fr_1.1fr_1fr] gap-4 items-center
                                    px-6 py-5 border-t border-gray-100">
                            <span class="text-[1.0625rem] font-bold text-gray-900">
                                {{ $item->title }}
                            </span>
                            <span class="text-[1rem] text-gray-700">
                                {{ $item->type === 'lost' ? 'Hilang' : 'Ditemukan' }}
                            </span>
                            <span class="text-[1rem] text-gray-700">{{ $item->location }}</span>
                            <span class="text-[1rem] text-gray-700">
                                {{ $item->date->format('d M Y') }}
                            </span>
                            <span>
                                <x-status-badge :status="$item->status" />
                            </span>
                            <a href="{{ route('items.show', $item->id) }}"
                               class="h-[2.75rem] px-5 w-fit rounded-lg border border-gray-300
                                      flex items-center justify-center text-[0.9375rem] font-semibold
                                      hover:bg-gray-50 transition">
                                Lihat Detail
                            </a>
                        </div>
                    @empty
                        <p class="py-12 text-center text-gray-500 text-[1rem] border-t border-gray-100">
                            Belum ada barang yang cocok dengan pencarian ini.
                        </p>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $items->links() }}
                </div>

            </div>
        </div>
    </main>
</div>

@endsection
