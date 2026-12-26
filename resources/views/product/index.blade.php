@extends('layout-3')

@section('namaMenu')
    {{ $namaMenu }}
@endsection

@section('breadcrumb')
@parent
{{ $namaMenu }}
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header Ringkasan & Filter Pencarian -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-4 rounded-lg shadow-sm border border-gray-100">
        <div>
            <h3 class="text-lg font-bold text-gray-800">Data Produk</h3>
            <p class="text-sm text-gray-500">Total Produk Tersedia: <span class="font-semibold text-blue-600">{{ $jumlah }} item</span></p>
        </div>

        <form method="GET" action="{{ route('products.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
            <input
                type="text"
                name="search"
                value="{{ $search ?? '' }}"
                placeholder="Cari nama, kategori, atau merek..."
                class="px-3 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 w-full sm:w-64"
            >
            <button type="submit" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition">
                Cari
            </button>
            @if(!empty($search))
                <a href="{{ route('products.index') }}" class="px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium rounded-md transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Data Produk -->
    <div class="overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-gray-700 font-semibold text-left">
                <tr>
                    <th class="px-4 py-3 border-b text-center">No</th>
                    <th class="px-4 py-3 border-b">Nama</th>
                    <th class="px-4 py-3 border-b">Merek</th>
                    <th class="px-4 py-3 border-b">Kategori</th>
                    <th class="px-4 py-3 border-b text-center">Qty</th>
                    <th class="px-4 py-3 border-b text-right">Harga Beli</th>
                    <th class="px-4 py-3 border-b text-right">Harga Jual</th>
                    <th class="px-4 py-3 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-gray-700">
                @forelse ($products as $key => $p)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-center">{{ $products->firstItem() + $key }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $p->nama }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-50 text-purple-700 border border-purple-200">
                                {{ $p->merek ?? '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                {{ $p->kategori }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($p->qty > 0)
                                <span class="text-gray-800">{{ $p->qty }}</span>
                            @else
                                <span class="text-red-600 font-bold">Habis</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right text-gray-600">
                            Rp {{ number_format($p->harga_beli, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-right font-medium text-gray-900">
                            Rp {{ number_format($p->harga_jual, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('products.show', $p->id) }}" class="inline-flex items-center px-2.5 py-1 rounded text-xs font-medium bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 transition">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-400">
                            Tidak ada data produk yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Links -->
    <div>
        {{ $products->links() }}
    </div>
</div>
@endsection
