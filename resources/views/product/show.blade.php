@extends('layout-3')

@section('namaMenu')
    {{ $namaMenu }}
@endsection

@section('breadcrumb')
@parent
<a href="{{ route('products.index') }}" class="hover:underline">Daftar Produk</a> / {{ $product->nama }}
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center pb-4 border-b border-gray-200">
        <h2 class="text-xl font-bold text-gray-800">{{ $product->nama }}</h2>
        <a href="{{ route('products.index') }}" class="px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-medium rounded-md transition">
            &larr; Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
        <div class="p-4 bg-gray-50 rounded-lg border border-gray-100">
            <p class="text-gray-500">Kategori</p>
            <p class="font-semibold text-gray-800 mt-1">{{ $product->kategori }}</p>
        </div>
        <div class="p-4 bg-gray-50 rounded-lg border border-gray-100">
            <p class="text-gray-500">Merek</p>
            <p class="font-semibold text-gray-800 mt-1">{{ $product->merek ?? '-' }}</p>
        </div>
        <div class="p-4 bg-gray-50 rounded-lg border border-gray-100">
            <p class="text-gray-500">Stok (Qty)</p>
            <p class="font-semibold text-gray-800 mt-1">{{ $product->qty }}</p>
        </div>
        <div class="p-4 bg-gray-50 rounded-lg border border-gray-100">
            <p class="text-gray-500">Harga Beli</p>
            <p class="font-semibold text-gray-800 mt-1">Rp {{ number_format($product->harga_beli, 0, ',', '.') }}</p>
        </div>
        <div class="p-4 bg-gray-50 rounded-lg border border-gray-100">
            <p class="text-gray-500">Harga Jual</p>
            <p class="font-semibold text-blue-600 mt-1">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</p>
        </div>
    </div>
</div>
@endsection
