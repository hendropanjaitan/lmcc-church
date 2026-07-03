@extends('layouts.admin')

@section('title', 'Pengguna')
@section('header', 'Pengguna')

@section('content')
<div class="flex items-center gap-2 mb-6">
    <a href="{{ route('admin.users') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ !request('role') ? 'bg-[#3d9eff] text-white' : 'bg-white/5 text-gray-400 hover:text-white' }}">Semua</a>
    <a href="{{ route('admin.users', ['role' => 'admin']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('role') == 'admin' ? 'bg-[#3d9eff] text-white' : 'bg-white/5 text-gray-400 hover:text-white' }}">Admin</a>
    <a href="{{ route('admin.users', ['role' => 'member']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('role') == 'member' ? 'bg-[#3d9eff] text-white' : 'bg-white/5 text-gray-400 hover:text-white' }}">Member</a>
</div>

<div class="card-dark rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-500 border-b border-white/10">
                <th class="px-4 py-3 font-medium">Nama</th>
                <th class="px-4 py-3 font-medium">Email</th>
                <th class="px-4 py-3 font-medium">Role</th>
                <th class="px-4 py-3 font-medium">Bergabung</th>
                <th class="px-4 py-3 font-medium text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr class="border-b border-white/5 hover:bg-white/5">
                    <td class="px-4 py-3">{{ $user->name }}</td>
                    <td class="px-4 py-3 text-gray-400">{{ $user->email }}</td>
                    <td class="px-4 py-3">
                        @if($user->role === 'admin')
                            <span class="text-[#3d9eff] text-xs">Admin</span>
                        @else
                            <span class="text-gray-400 text-xs">Member</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-right">
                        <form action="{{ route('admin.users.update-role', $user) }}" method="POST" class="inline-flex items-center gap-2">
                            @csrf @method('PUT')
                            <select name="role" onchange="this.form.submit()"
                                class="bg-white/5 border border-white/10 rounded px-2 py-1 text-xs text-white focus:outline-none focus:border-[#3d9eff]">
                                <option value="member" {{ $user->role == 'member' ? 'selected' : '' }}>Member</option>
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-gray-500">Tidak ada pengguna</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $users->withQueryString()->links() }}
</div>
@endsection