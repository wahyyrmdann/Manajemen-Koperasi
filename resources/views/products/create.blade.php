<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Tambah Jenis Barang</h2>
                <p class="text-sm text-gray-500 mt-1">Daftarkan item produk baru ke gudang koperasi.</p>
            </div>
            <a href="{{ route('products.index') }}"
                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition shadow-sm">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pb-12">
        <form method="POST" action="{{ route('products.store') }}" novalidate>
            @csrf

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-base font-bold text-gray-800 mb-4 pb-2 border-b border-gray-100">Informasi Barang</h3>

                @if ($errors->any())
                    <div class="mb-5 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                        Data belum bisa disimpan. Periksa kembali isian yang ditandai merah.
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- Kode Barang --}}
                    <div>
                        <label for="code" class="block text-xs font-medium text-gray-600 mb-1">
                            Kode Barang <span class="text-rose-500">*</span>
                        </label>
                        <input id="code" name="code" type="text" required maxlength="64"
                            value="{{ old('code', $suggestedCode) }}"
                            class="w-full border rounded-lg text-sm px-3 py-2 font-mono uppercase focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition {{ $errors->has('code') ? 'border-rose-400' : 'border-gray-300' }}">
                        <x-input-error :messages="$errors->get('code')" class="mt-1" />
                        <p class="text-xs text-gray-400 mt-1">Harus unik. Kode terisi otomatis sebagai saran, boleh diubah.</p>
                    </div>

                    {{-- Satuan --}}
                    <div>
                        <label for="unit" class="block text-xs font-medium text-gray-600 mb-1">
                            Satuan <span class="text-rose-500">*</span>
                        </label>
                        <input id="unit" name="unit" type="text" required maxlength="20" list="unit-options"
                            value="{{ old('unit') }}" placeholder="Contoh: Karton, Zak, Kg"
                            class="w-full border rounded-lg text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition {{ $errors->has('unit') ? 'border-rose-400' : 'border-gray-300' }}">
                        <datalist id="unit-options">
                            @foreach ($units as $unit)
                                <option value="{{ $unit }}"></option>
                            @endforeach
                        </datalist>
                        <x-input-error :messages="$errors->get('unit')" class="mt-1" />
                    </div>

                    {{-- Nama Barang --}}
                    <div class="md:col-span-2">
                        <label for="name" class="block text-xs font-medium text-gray-600 mb-1">
                            Nama Barang <span class="text-rose-500">*</span>
                        </label>
                        <input id="name" name="name" type="text" required maxlength="255"
                            value="{{ old('name') }}" placeholder="Contoh: Minyak Goreng 2L" autofocus
                            class="w-full border rounded-lg text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition {{ $errors->has('name') ? 'border-rose-400' : 'border-gray-300' }}">
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>
                </div>

                <div class="mt-5 p-3 rounded-lg bg-blue-50 border border-blue-100 text-xs text-blue-900">
                    Stok awal barang baru adalah <strong>0</strong>. Stok bertambah lewat transaksi
                    <a href="{{ route('incoming.create') }}" class="underline font-semibold">Barang Masuk</a>.
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                    <a href="{{ route('products.index') }}"
                        class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-200 transition">
                        Batal
                    </a>
                    <button type="submit" name="action" value="save_new"
                        class="inline-flex items-center justify-center px-4 py-2 bg-white border border-blue-700 text-blue-700 text-sm font-semibold rounded-lg hover:bg-blue-50 transition">
                        Simpan &amp; Tambah Lagi
                    </button>
                    <button type="submit" name="action" value="save"
                        class="inline-flex items-center justify-center px-4 py-2 bg-blue-700 text-white text-sm font-semibold rounded-lg hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition shadow-sm">
                        Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
