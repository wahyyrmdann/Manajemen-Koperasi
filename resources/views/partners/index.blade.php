<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">{{ $meta['title'] }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $meta['subtitle'] }}</p>
            </div>
            <a href="{{ route($meta['route'] . '.create') }}"
                class="inline-flex items-center px-4 py-2 bg-blue-700 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition shadow-sm">
                <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah {{ $meta['label'] }}
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pb-10">

        {{-- Filter Bar --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 mb-5">
            <form method="GET" action="{{ route($meta['route'] . '.index') }}" class="flex flex-col sm:flex-row gap-3 items-end">
                <div class="flex-1">
                    <label for="search" class="block text-xs font-medium text-gray-600 mb-1">Cari</label>
                    <input id="search" name="search" type="text" value="{{ request('search') }}"
                        placeholder="Nama, telepon, atau alamat…"
                        class="w-full border border-gray-300 rounded-lg text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-blue-700 text-white text-sm font-semibold rounded-lg hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        Cari
                    </button>
                    @if (request()->filled('search'))
                        <a href="{{ route($meta['route'] . '.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-200 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tabel --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
                <div>
                    <h3 class="text-base font-bold text-gray-800">{{ $meta['label'] }} Terdaftar</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Total {{ $partners->total() }} {{ strtolower($meta['label']) }} ditemukan.</p>
                </div>
                <span class="text-xs text-gray-400">Halaman {{ $partners->currentPage() }} dari {{ $partners->lastPage() }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <th class="py-3.5 px-4">Nama</th>
                            <th class="py-3.5 px-4">Telepon</th>
                            <th class="py-3.5 px-4">Alamat</th>
                            <th class="py-3.5 px-4 text-center">Jumlah Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($partners as $partner)
                            <tr class="hover:bg-blue-50/40 transition">
                                <td class="py-3 px-4 font-medium text-gray-900">{{ $partner->name }}</td>
                                <td class="py-3 px-4 text-gray-600 whitespace-nowrap">{{ $partner->phone ?: '-' }}</td>
                                <td class="py-3 px-4 text-gray-600">{{ $partner->address ?: '-' }}</td>
                                <td class="py-3 px-4 text-center font-semibold text-gray-800">{{ $partner->stock_transactions_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-14 text-center text-gray-400">
                                    <p class="text-sm font-medium text-gray-500">Belum ada data {{ strtolower($meta['label']) }}.</p>
                                    <p class="text-xs text-gray-400 mt-1">Klik "Tambah {{ $meta['label'] }}" untuk menambahkan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($partners->hasPages())
                <div class="px-5 py-4 border-t border-gray-200 bg-gray-50/50">
                    {{ $partners->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
