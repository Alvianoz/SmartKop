@extends('layout')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="bg-white p-6 rounded-md shadow border border-gray-200">

    <div class="flex items-center gap-3 mb-6">
        <div class="w-12 h-12 rounded-md bg-gray-900 flex items-center justify-center">
            <i class="fa-solid fa-users-cog text-white text-xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Pengguna</h1>
            <p class="text-sm text-gray-500">Atur role dan permissions pengguna</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-gray-100 border-l-4 border-gray-300 rounded-md" role="alert">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-gray-800 text-xl"></i>
                <p class="text-gray-700 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <div class="overflow-x-auto rounded-md border border-gray-200">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase bg-gray-100 text-gray-700">
                <tr>
                    <th scope="col" class="px-6 py-4 font-semibold">Pengguna</th>
                    <th scope="col" class="px-6 py-4 font-semibold">Email</th>
                    <th scope="col" class="px-6 py-4 font-semibold">Role Saat Ini</th>
                    <th scope="col" class="px-6 py-4 font-semibold">Ganti Role</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                <tr class="bg-white border-b hover:bg-gray-50 transition-all">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                        <div class="flex items-center gap-4">
                            <img class="h-12 w-12 rounded-md object-cover border-2 border-gray-200 shadow-sm"
                                 src="{{ $user->profile_photo_path ? asset('storage/' . $user->profile_photo_path) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=6366f1&color=fff' }}"
                                 alt="{{ $user->name }}">
                            <div>
                                <div class="font-semibold text-gray-800">{{ $user->name }}</div>
                                <div class="text-xs text-gray-500">ID: #{{ $user->id }}</div>
                            </div>
                        </div>
                    </th>
                    <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1.5 font-semibold text-xs rounded-full bg-gray-100 text-gray-700">
                            <i class="fa-solid 
                                {{ $user->role == 'pengelola' ? 'fa-crown' : '' }}
                                {{ $user->role == 'kasir' ? 'fa-cash-register' : '' }}
                                {{ $user->role == 'anggota' ? 'fa-user' : '' }} mr-1"></i>
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <form action="{{ route('users.update.role', $user->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="flex items-center gap-3">
                                <select name="role" class="flex-1 px-4 py-2 border border-gray-200 rounded-md focus:outline-none focus:ring-0 focus:border-gray-400 transition-all text-sm font-medium">
                                    <option value="anggota" {{ $user->role == 'anggota' ? 'selected' : '' }}>👤 Anggota</option>
                                    <option value="kasir" {{ $user->role == 'kasir' ? 'selected' : '' }}>💰 Kasir</option>
                                    <option value="pengelola" {{ $user->role == 'pengelola' ? 'selected' : '' }}>👑 Pengelola</option>
                                </select>
                                <button type="submit" class="px-4 py-2 bg-gray-900 text-white font-semibold rounded-md hover:shadow transition-all text-sm whitespace-nowrap">
                                    <i class="fa-solid fa-save mr-1"></i>Simpan
                                </button>
                            </div>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-20 text-gray-500">
                        <i class="fa-solid fa-users-slash text-6xl text-gray-300 mb-4 block"></i>
                        <p class="text-lg font-medium">Tidak ada pengguna lain yang ditemukan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    setTimeout(function() {
        const alerts = document.querySelectorAll('[role="alert"]');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
</script>
@endsection