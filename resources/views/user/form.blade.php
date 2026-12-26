@extends('layout-3')

@section('namaMenu', isset($user) ? 'Edit User' : 'Tambah User')

@section('breadcrumb')
@parent
<a href="{{ route('user.index') }}" class="hover:underline">Daftar User</a> / {{ isset($user) ? 'Edit' : 'Tambah' }}
@endsection

@section('content')
<div class="max-w-lg">
    <form action="{{ $targetForm }}" method="POST" class="space-y-4">
        @method($methodForm)
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name:</label>
            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name', $user->name ?? '') }}"
                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
            @error('name')
                <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email:</label>
            <input
                type="email"
                name="email"
                id="email"
                value="{{ old('email', $user->email ?? '') }}"
                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
            @error('email')
                <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                Password: @if(isset($user)) <span class="text-xs text-gray-400">(kosongkan jika tidak ingin mengubah)</span> @endif
            </label>
            <input
                type="password"
                name="password"
                id="password"
                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
            @error('password')
                <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password:</label>
            <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <div class="flex items-center gap-2 pt-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition">
                Submit
            </button>
            <a href="{{ route('user.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium rounded-md transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
