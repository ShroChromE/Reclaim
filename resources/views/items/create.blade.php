@extends('layouts.app')

@section('title', 'Report Item - Reclaim')

@section('content')
<div class="min-h-screen bg-white flex">
    <x-sidebar />
    <main class="flex-1 min-h-screen px-[3.75rem] py-[3.125rem]">
        <div class="max-w-[100rem] mx-auto">
            <div class="mb-8">
                <h1 class="text-[2.125rem] font-bold text-gray-900">
                    Report Item
                </h1>
                <p class="mt-2 text-gray-500">
                    Laporkan barang yang hilang atau ditemukan.
                </p>
            </div>

            <div class="report-card bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="h-2 bg-[var(--accent)] transition-colors"></div>
                <form action="{{ route('items.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="p-8"
                      data-prevent-double-submit>
                    @csrf

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            Pilih jenis laporan
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            <label class="relative cursor-pointer">
                                <input
                                    id="type-lost"
                                    type="radio"
                                    name="type"
                                    value="lost"
                                    class="peer sr-only"
                                    {{ old('type', $type) === 'lost' ? 'checked' : '' }}
                                >
                                <div class="h-full p-5 rounded-xl border-2 border-gray-200 bg-white text-gray-900 transition
                                            hover:border-[#EE6D3A]
                                            peer-checked:border-[#EE6D3A] peer-checked:bg-[#EE6D3A]
                                            peer-checked:text-white peer-checked:shadow-lg">
                                    <div class="flex items-center gap-4">
                                        <div class="w-14 h-14 rounded-xl bg-[#FDE4DA] flex items-center justify-center shrink-0">
                                            <span class="inline-block w-8 h-8 shrink-0 bg-current text-[#EE6D3A]" style="-webkit-mask: url('{{ asset('images/icons/lost.svg') }}') center / contain no-repeat; mask: url('{{ asset('images/icons/lost.svg') }}') center / contain no-repeat;"></span>
                                        </div>
                                        <div>
                                            <h4 class="text-[1.125rem] font-bold">Barang Hilang</h4>
                                            <p class="text-[0.9375rem] opacity-80">Laporkan barang yang hilang</p>
                                        </div>
                                    </div>
                                </div>
                                <span class="absolute top-3 right-3 hidden peer-checked:flex w-7 h-7 rounded-full
                                             bg-white text-[#EE6D3A] items-center justify-center text-sm font-bold">✓</span>
                            </label>

                            <label class="relative cursor-pointer">
                                <input
                                    id="type-found"
                                    type="radio"
                                    name="type"
                                    value="found"
                                    class="peer sr-only"
                                    {{ old('type', $type) === 'found' ? 'checked' : '' }}
                                >
                                <div class="h-full p-5 rounded-xl border-2 border-gray-200 bg-white text-gray-900 transition
                                            hover:border-[#22A06B]
                                            peer-checked:border-[#22A06B] peer-checked:bg-[#22A06B]
                                            peer-checked:text-white peer-checked:shadow-lg">
                                    <div class="flex items-center gap-4">
                                        <div class="w-14 h-14 rounded-xl bg-[#DFF4E3] flex items-center justify-center shrink-0">
                                            <span class="inline-block w-8 h-8 shrink-0 bg-current text-[#22A06B]" style="-webkit-mask: url('{{ asset('images/icons/found.svg') }}') center / contain no-repeat; mask: url('{{ asset('images/icons/found.svg') }}') center / contain no-repeat;"></span>
                                        </div>
                                        <div>
                                            <h4 class="text-[1.125rem] font-bold">Barang Ditemukan</h4>
                                            <p class="text-[0.9375rem] opacity-80">Laporkan barang yang ditemukan</p>
                                        </div>
                                    </div>
                                </div>
                                <span class="absolute top-3 right-3 hidden peer-checked:flex w-7 h-7 rounded-full
                                             bg-white text-[#22A06B] items-center justify-center text-sm font-bold">✓</span>
                            </label>

                        </div>
                        @error('type')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-8 flex items-center gap-4 rounded-xl bg-[var(--accent-soft)] px-6 py-5 transition-colors">
                        <div>
                            <h2 class="text-[1.375rem] font-bold text-gray-900">
                                <span class="only-lost">Laporkan Barang Hilang</span>
                                <span class="only-found">Laporkan Barang Ditemukan</span>
                            </h2>
                            <p class="text-[0.9375rem] text-gray-600">
                                <span class="only-lost">Ceritakan ciri-ciri barangmu agar mudah dikenali dan dicari.</span>
                                <span class="only-found">Isi di mana barang ditemukan agar pemiliknya bisa mengklaim.</span>
                            </p>
                        </div>
                    </div>


                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div class="space-y-5">
                            <div>
                                <label for="title"
                                       class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Barang
                                </label>
                                <input
                                    type="text"
                                    id="title"
                                    name="title"
                                    value="{{ old('title') }}"
                                    placeholder="Contoh: Dompet Kulit Coklat"
                                    class="w-full rounded-lg border border-gray-300
                                           px-4 py-3
                                           focus:border-[var(--accent)]
                                           focus:ring-[var(--accent)]"
                                    required
                                >
                                @error('title')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="category"
                                       class="block text-sm font-medium text-gray-700 mb-2">
                                    Kategori
                                </label>
                                <select
                                    id="category"
                                    name="category"
                                    class="w-full rounded-lg border border-gray-300
                                           px-4 py-3
                                           focus:border-[var(--accent)]
                                           focus:ring-[var(--accent)]"
                                    required
                                >
                                    <option value="">Pilih kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category }}"
                                            {{ old('category') === $category ? 'selected' : '' }}>
                                            {{ $category }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="location"
                                       class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="only-lost">Lokasi Terakhir Terlihat</span>
                                    <span class="only-found">Lokasi Ditemukan</span>
                                </label>
                                <input
                                    type="text"
                                    id="location"
                                    name="location"
                                    value="{{ old('location') }}"
                                    placeholder="Contoh: Perpustakaan Lantai 2"
                                    class="w-full rounded-lg border border-gray-300
                                           px-4 py-3
                                           focus:border-[var(--accent)]
                                           focus:ring-[var(--accent)]"
                                    required
                                >
                                @error('location')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="date"
                                       class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="only-lost">Tanggal Hilang</span>
                                    <span class="only-found">Tanggal Ditemukan</span>
                                </label>
                                <input
                                    type="date"
                                    id="date"
                                    name="date"
                                    value="{{ old('date', now()->toDateString()) }}"
                                    max="{{ now()->toDateString() }}"
                                    class="w-full rounded-lg border border-gray-300
                                           px-4 py-3
                                           focus:border-[var(--accent)]
                                           focus:ring-[var(--accent)]"
                                    required
                                >
                                @error('date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="description"
                                       class="block text-sm font-medium text-gray-700 mb-2">
                                    Deskripsi
                                </label>
                                <textarea
                                    id="description"
                                    name="description"
                                    rows="5"
                                    placeholder="Jelaskan ciri-ciri atau informasi barang..."
                                    class="w-full rounded-lg border border-gray-300
                                           px-4 py-3
                                           focus:border-[var(--accent)]
                                           focus:ring-[var(--accent)]"
                                    required>{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <div>
                            <span class="block text-sm font-medium text-gray-700 mb-2">
                                Foto Barang
                                <span class="text-gray-400">(Opsional)</span>
                            </span>

                            <label for="image"
                                   class="relative overflow-hidden flex flex-col items-center justify-center
                                          w-full h-72
                                          rounded-xl
                                          border-2 border-dashed border-[var(--accent)]
                                          bg-[var(--accent-soft)]
                                          cursor-pointer
                                          hover:brightness-95
                                          transition">

                                <div id="image-placeholder" class="text-center px-6">
                                    <div class="mb-4 flex justify-center">
                                        <img src="{{ asset('images/icons/photo.svg') }}" alt="" class="w-14 h-14 object-contain">
                                    </div>
                                    <p class="font-semibold text-gray-700">
                                        Upload Foto Barang
                                    </p>
                                    <p class="text-sm text-gray-500 mt-2">
                                        Klik untuk memilih foto
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        JPG, JPEG, PNG, WEBP (maks. 2 MB)
                                    </p>
                                </div>

                                <img id="image-preview" src="" alt="Pratinjau foto"
                                     class="hidden absolute inset-0 w-full h-full object-cover">

                                <input
                                    id="image"
                                    type="file"
                                    name="image"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    class="hidden"
                                >
                            </label>
                            @error('image')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            <div class="mt-6 p-4 rounded-lg bg-[var(--accent-soft)] transition-colors">
                                <p class="text-sm text-gray-600">
                                    Pastikan informasi yang kamu masukkan sudah benar
                                    sebelum mengirim laporan.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end">
                        <button
                            type="submit"
                            class="px-8 py-3 rounded-lg
                                   bg-[var(--accent)]
                                   text-white
                                   font-semibold
                                   hover:bg-[var(--accent-dark)]
                                   transition">
                            <span class="only-lost">Kirim Laporan Kehilangan</span>
                            <span class="only-found">Kirim Laporan Temuan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
