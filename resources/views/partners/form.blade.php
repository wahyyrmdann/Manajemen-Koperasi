<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Tambah {{ $meta['label'] }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $meta['subtitle'] }}</p>
            </div>
            <a href="{{ route($meta['route'] . '.index') }}"
                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition shadow-sm">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pb-12">
        <form method="POST" action="{{ route($meta['route'] . '.store') }}" novalidate>
            @csrf

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-base font-bold text-gray-800 mb-4 pb-2 border-b border-gray-100">Data {{ $meta['label'] }}</h3>

                @if ($errors->any())
                    <div class="mb-5 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                        Data belum bisa disimpan. Periksa kembali isian yang ditandai merah.
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- Nama --}}
                    <div class="md:col-span-2">
                        <label for="name" class="block text-xs font-medium text-gray-600 mb-1">
                            {{ $meta['name_label'] }} <span class="text-rose-500">*</span>
                        </label>
                        <input id="name" name="name" type="text" required maxlength="255" autofocus
                            value="{{ old('name') }}" placeholder="{{ $meta['name_hint'] }}"
                            class="w-full border rounded-lg text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition {{ $errors->has('name') ? 'border-rose-400' : 'border-gray-300' }}">
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    {{-- Telepon --}}
                    <div>
                        <label for="phone" class="block text-xs font-medium text-gray-600 mb-1">Nomor Telepon</label>
                        <input id="phone" name="phone" type="tel" maxlength="32" inputmode="tel"
                            value="{{ old('phone') }}" placeholder="Contoh: 0812-3456-7890"
                            class="w-full border rounded-lg text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition {{ $errors->has('phone') ? 'border-rose-400' : 'border-gray-300' }}">
                        <x-input-error :messages="$errors->get('phone')" class="mt-1" />
                    </div>

                    {{-- Alamat --}}
                    <div class="md:col-span-2">
                        <label for="address" class="block text-xs font-medium text-gray-600 mb-1">Alamat</label>
                        <textarea id="address" name="address" rows="3" maxlength="1000"
                            placeholder="Alamat lengkap"
                            class="w-full border rounded-lg text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition {{ $errors->has('address') ? 'border-rose-400' : 'border-gray-300' }}">{{ old('address') }}</textarea>
                        <x-input-error :messages="$errors->get('address')" class="mt-1" />
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                    <a href="{{ route($meta['route'] . '.index') }}"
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
