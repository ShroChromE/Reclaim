@extends('layouts.app')

@section('title', 'My Reports & Claims - Reclaim')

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

            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
                <div>
                    <h1 class="text-[2.125rem] font-bold text-gray-900">
                        My Reports & Claims
                    </h1>
                    <p class="mt-2 text-[1.0625rem] text-gray-500">
                        Laporan yang kamu buat dan klaim yang kamu ajukan.
                    </p>
                </div>

                <a href="{{ route('items.create') }}"
                   class="h-[3.4375rem] px-8 rounded-xl bg-[#EE6D3A] text-white
                          text-[1rem] font-bold hover:bg-[#DD5F30] transition
                          flex items-center justify-center whitespace-nowrap">
                    + Buat Laporan
                </a>
            </div>

            {{-- STATISTIK --}}
            <div class="mt-8 grid grid-cols-1 md:grid-cols-4 gap-5">

                <div class="border border-gray-200 rounded-[0.9375rem] p-6">
                    <div class="flex items-baseline gap-3">
                        <span class="text-[2.25rem] font-bold text-gray-900">{{ $totalReports }}</span>
                        <span class="text-[1.0625rem] font-semibold text-gray-900">Total Laporan</span>
                    </div>
                    <p class="mt-1 text-[0.9375rem] text-gray-500">Semua laporan buatanmu</p>
                </div>

                <div class="border border-gray-200 rounded-[0.9375rem] p-6">
                    <div class="flex items-baseline gap-3">
                        <span class="text-[2.25rem] font-bold text-gray-900">{{ $openReports }}</span>
                        <span class="text-[1.0625rem] font-semibold text-gray-900">Belum Selesai</span>
                    </div>
                    <p class="mt-1 text-[0.9375rem] text-gray-500">Masih dalam proses</p>
                </div>

                <div class="border border-gray-200 rounded-[0.9375rem] p-6">
                    <div class="flex items-baseline gap-3">
                        <span class="text-[2.25rem] font-bold text-gray-900">{{ $resolvedReports }}</span>
                        <span class="text-[1.0625rem] font-semibold text-gray-900">Selesai</span>
                    </div>
                    <p class="mt-1 text-[0.9375rem] text-gray-500">Barang sudah kembali</p>
                </div>

                <div class="border border-gray-200 rounded-[0.9375rem] p-6">
                    <div class="flex items-baseline gap-3">
                        <span class="text-[2.25rem] font-bold text-gray-900">{{ $pendingClaims }}</span>
                        <span class="text-[1.0625rem] font-semibold text-gray-900">Klaim Menunggu</span>
                    </div>
                    <p class="mt-1 text-[0.9375rem] text-gray-500">Menunggu verifikasi admin</p>
                </div>

            </div>

            {{-- TAB + ISI (bagian ini diganti tanpa reload halaman, lihat resources/js/liveRegion.js) --}}
            <div data-live-region class="mt-10 transition-opacity">

                @php
                    $tabs = [
                        'items'  => 'Laporan Saya',
                        'claims' => 'Klaim Saya',
                    ];
                @endphp

                <div class="border border-gray-200 rounded-[0.9375rem] overflow-hidden">

                    {{-- TAB: 2 bagian sama lebar di atas tabel --}}
                    <div class="grid grid-cols-2">
                        @foreach ($tabs as $value => $label)
                            <a href="{{ route('my-reports.index', ['tab' => $value]) }}"
                               class="flex items-center justify-center gap-2 py-5 text-[1.0625rem] font-semibold transition
                                      border-b-[3px] border-r border-r-gray-200 last:border-r-0
                                      {{ $tab === $value
                                            ? 'text-gray-900 bg-[#EFF8F1] border-b-[#EE6D3A]'
                                            : 'text-gray-500 border-b-transparent hover:bg-gray-50 hover:text-gray-900' }}">
                                {{ $label }}
                                @if ($value === 'claims' && $pendingClaims > 0)
                                    <span class="min-w-[1.5rem] h-6 px-2 rounded-full bg-[#EE6D3A] text-white
                                                 text-[0.75rem] font-bold flex items-center justify-center">
                                        {{ $pendingClaims }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>

                    @if ($tab === 'items')

                        {{-- HEADER TABEL --}}
                        <div class="grid grid-cols-[1.5fr_0.9fr_1.1fr_1.1fr_0.9fr_2.2fr] gap-4 px-6 py-4
                                    text-[0.9375rem] font-semibold text-gray-500 bg-gray-50
                                    border-t border-gray-200">
                            <span>Barang</span>
                            <span>Jenis</span>
                            <span>Tanggal</span>
                            <span>Status</span>
                            <span>Klaim</span>
                            <span>Aksi</span>
                        </div>

                        {{-- BARIS --}}
                        @forelse ($items as $item)
                            <div class="grid grid-cols-[1.5fr_0.9fr_1.1fr_1.1fr_0.9fr_2.2fr] gap-4 items-center
                                        px-6 py-5 border-t border-gray-100">
                                <span class="text-[1.0625rem] font-bold text-gray-900">
                                    {{ $item->title }}
                                </span>
                                <span class="text-[1rem] text-gray-700">
                                    {{ $item->type === 'lost' ? 'Hilang' : 'Ditemukan' }}
                                </span>
                                <span class="text-[1rem] text-gray-700">{{ $item->date->format('d M Y') }}</span>
                                <span>
                                    <x-status-badge :status="$item->status" />
                                </span>
                                <span class="text-[1rem] font-bold text-gray-900">{{ $item->claims_count }}</span>
                                <span class="flex items-center gap-2">
                                    <a href="{{ route('items.show', $item) }}"
                                       class="h-[2.75rem] px-4 rounded-lg border border-gray-300
                                              flex items-center justify-center text-[0.9375rem] font-semibold
                                              hover:bg-gray-50 transition">
                                        Detail
                                    </a>

                                    <a href="{{ route('items.edit', $item) }}"
                                       class="h-[2.75rem] px-4 rounded-lg border border-gray-300
                                              flex items-center justify-center text-[0.9375rem] font-semibold
                                              hover:bg-gray-50 transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('items.destroy', $item) }}" method="POST"
                                          class="flex"
                                          data-confirm="Hapus &quot;{{ $item->title }}&quot;? Riwayat dan klaimnya juga akan terhapus.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="h-[2.75rem] px-4 rounded-lg border border-red-200 text-red-600
                                                       flex items-center justify-center
                                                       text-[0.9375rem] font-semibold hover:bg-red-50 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </span>
                            </div>
                        @empty
                            <div class="py-14 text-center border-t border-gray-100">
                                <p class="text-gray-500 text-[1rem]">Kamu belum membuat laporan apa pun.</p>
                                <a href="{{ route('items.create') }}"
                                   class="mt-4 inline-flex h-[2.75rem] px-5 rounded-lg border border-[#EE6D3A]
                                          items-center justify-center text-[0.9375rem] font-semibold
                                          text-[#EE6D3A] hover:bg-[#FDF0EA] transition">
                                    Buat laporan pertama
                                </a>
                            </div>
                        @endforelse

                    @endif
                </div>

                @if ($tab === 'claims')

                    {{-- DAFTAR KLAIM SAYA --}}
                    <div class="mt-4 space-y-4">
                        @forelse ($claims as $claim)
                            <div class="border border-gray-200 rounded-[0.9375rem] p-6">
                                <div class="flex items-start justify-between gap-6">
                                    <div>
                                        <a href="{{ route('items.show', $claim->item) }}"
                                           class="text-[1.125rem] font-bold text-gray-900 hover:underline">
                                            {{ $claim->item->title }}
                                        </a>
                                        <p class="mt-1 text-[0.9375rem] text-gray-500">
                                            Diajukan {{ $claim->created_at->format('d M Y, H:i') }}
                                        </p>
                                    </div>

                                    <x-claim-badge :status="$claim->status" />
                                </div>

                                <div class="mt-4 rounded-lg bg-gray-50 px-4 py-3">
                                    <p class="text-[0.875rem] font-semibold text-gray-500">Bukti yang kamu kirim</p>
                                    <p class="mt-1 text-[1rem] text-gray-800">{{ $claim->proof }}</p>
                                </div>

                                @if ($claim->status === 'pending')
                                    <p class="mt-4 text-[0.9375rem] text-gray-500">
                                        Klaim kamu sedang menunggu verifikasi admin.
                                    </p>
                                @else
                                    <p class="mt-4 text-[0.9375rem] text-gray-500">
                                        Diproses oleh {{ $claim->reviewer?->name ?? 'admin' }}
                                        @if ($claim->admin_note)
                                            &middot; Catatan: {{ $claim->admin_note }}
                                        @endif
                                    </p>
                                @endif
                            </div>
                        @empty
                            <div class="py-14 text-center border border-gray-200 rounded-[0.9375rem]">
                                <p class="text-gray-500 text-[1rem]">Kamu belum mengajukan klaim apa pun.</p>
                                <a href="{{ route('items.index', ['status' => 'found']) }}"
                                   class="mt-4 inline-flex h-[2.75rem] px-5 rounded-lg border border-[#EE6D3A]
                                          items-center justify-center text-[0.9375rem] font-semibold
                                          text-[#EE6D3A] hover:bg-[#FDF0EA] transition">
                                    Lihat barang ditemukan
                                </a>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-6">
                        {{ $claims->links() }}
                    </div>

                @else

                    <div class="mt-6">
                        {{ $items->links() }}
                    </div>

                @endif

            </div>
        </div>
    </main>
</div>

@endsection
