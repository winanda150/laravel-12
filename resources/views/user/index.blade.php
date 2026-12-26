@extends('layout-3')

@section('namaMenu', 'Daftar User')

@section('breadcrumb')
@parent
Daftar User
@endsection

@section('content')
<div class="space-y-6">
    @if (session('success'))
        <div class="p-4 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-4 rounded-lg shadow-sm border border-gray-100">
        <div>
            <h3 class="text-lg font-bold text-gray-800">Data User</h3>
            <p class="text-sm text-gray-500">Total User: <span class="font-semibold text-blue-600">{{ $users->total() }}</span></p>
        </div>
        <a href="{{ route('user.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm transition">
            + Tambah User
        </a>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-gray-700 font-semibold text-left">
                <tr>
                    <th class="px-4 py-3 border-b text-center">No</th>
                    <th class="px-4 py-3 border-b">Name</th>
                    <th class="px-4 py-3 border-b">Email</th>
                    <th class="px-4 py-3 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-gray-700">
                @foreach ($users as $key => $user)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-center">{{ $users->firstItem() + $key }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-center space-x-2">
                            <a href="{{ route('user.edit', $user->id) }}" class="inline-flex items-center px-2.5 py-1 rounded text-xs font-medium bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 transition">
                                Edit
                            </a>
                            <a href="javascript:delete_data({{ $user->id }});" class="inline-flex items-center px-2.5 py-1 rounded text-xs font-medium bg-red-50 text-red-700 hover:bg-red-100 border border-red-200 transition">
                                Delete
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>
        {{ $users->links() }}
    </div>
</div>

<script>
    function delete_data(id) {
        if (confirm('Are you sure you want to delete this user?')) {
            fetch(`/user/destroy/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (response.ok) {
                    alert('User deleted successfully.');
                    location.reload();
                } else {
                    alert('Failed to delete user.');
                }
            });
        }
    }
</script>
@endsection
