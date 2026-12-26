@extends('layout-3')

@section('title', 'Profil Mahasiswa')

@section('namaMenu')
    {{ $namaMenu }}
@endsection

@section('breadcrumb')
    @parent
    <span class="text-gray-700 font-medium">{{ $namaMenu }}</span>
@endsection

@section('content')
    <div class="space-y-6">
        <!-- Header Profil / Ringkasan -->
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 pb-6 border-b border-gray-200">
            <!-- Avatar / Foto Profil Simpel -->
            <div
                class="w-20 h-20 rounded-full bg-red-500 text-white flex items-center justify-center text-2xl font-bold shadow-md">
                {{ strtoupper(substr($profile['nama'], 0, 1)) }}
            </div>

            <!-- Identitas Singkat -->
            <div class="text-center sm:text-left">
                <h2 class="text-2xl font-bold text-gray-800">{{ $profile['nama'] }}</h2>
                <p class="text-gray-500 text-sm mt-0.5">NIM: <span
                        class="font-semibold text-gray-700">{{ $profile['nim'] }}</span></p>
                <div class="flex flex-wrap justify-center sm:justify-start gap-2 mt-2">
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                        {{ $profile['jurusan'] }}
                    </span>
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                        {{ $profile['kelas'] }}
                    </span>
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        {{ $profile['semester'] }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Grid Konten: Biodata & Info Tambahan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Kolom Kiri: Tabel Data Diri -->
            <div class="bg-gray-50 rounded-lg p-5 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Data Diri Mahasiswa
                </h3>

                <dl class="divide-y divide-gray-200 text-sm">
                    <div class="py-2.5 grid grid-cols-3">
                        <dt class="font-medium text-gray-500">Nama</dt>
                        <dd class="text-gray-800 col-span-2">{{ $profile['nama'] }}</dd>
                    </div>
                    <div class="py-2.5 grid grid-cols-3">
                        <dt class="font-medium text-gray-500">NIM</dt>
                        <dd class="text-gray-800 col-span-2 font-mono">{{ $profile['nim'] }}</dd>
                    </div>
                    <div class="py-2.5 grid grid-cols-3">
                        <dt class="font-medium text-gray-500">Jurusan</dt>
                        <dd class="text-gray-800 col-span-2">{{ $profile['jurusan'] }}</dd>
                    </div>
                    <div class="py-2.5 grid grid-cols-3">
                        <dt class="font-medium text-gray-500">Fakultas</dt>
                        <dd class="text-gray-800 col-span-2">{{ $profile['fakultas'] }}</dd>
                    </div>
                    <div class="py-2.5 grid grid-cols-3">
                        <dt class="font-medium text-gray-500">Kelas / Smt</dt>
                        <dd class="text-gray-800 col-span-2">{{ $profile['kelas'] }} ({{ $profile['semester'] }})</dd>
                    </div>
                    <div class="py-2.5 grid grid-cols-3">
                        <dt class="font-medium text-gray-500">Email</dt>
                        <dd class="text-gray-800 col-span-2">{{ $profile['email'] }}</dd>
                    </div>
                    <div class="py-2.5 grid grid-cols-3">
                        <dt class="font-medium text-gray-500">Alamat</dt>
                        <dd class="text-gray-800 col-span-2">{{ $profile['alamat'] }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Kolom Kanan: Bio & Keahlian -->
            <div class="space-y-6">
                <!-- Tentang Saya -->
                <div class="bg-gray-50 rounded-lg p-5 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Tentang Saya
                    </h3>
                    <p class="text-sm text-gray-600 leading-relaxed text-justify">
                        {{ $profile['bio'] }}
                    </p>
                </div>

                {{-- Keahlian / Minat (Contoh Penggunaan Blade foreach) --}}
                <div class="bg-gray-50 rounded-lg p-5 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0
                                            001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806
                                            3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                        Minat & Keahlian
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($profile['keahlian'] as $skill)
                            <span
                                class="px-3 py-1 bg-white border border-gray-300 rounded-md text-xs font-medium text-gray-700 shadow-sm hover:border-red-400 hover:text-red-600 transition">
                                {{ $skill }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
