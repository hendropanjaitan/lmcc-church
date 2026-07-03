@extends('layouts.admin')

@section('title', 'Kontak')
@section('header', 'Kontak')

@section('content')
<div class="card-dark rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-500 border-b border-white/10">
                <th class="px-4 py-3 font-medium">Nama</th>
                <th class="px-4 py-3 font-medium">Email</th>
                <th class="px-4 py-3 font-medium">Subjek</th>
                <th class="px-4 py-3 font-medium">Tanggal</th>
                <th class="px-4 py-3 font-medium">Status</th>
                <th class="px-4 py-3 font-medium text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contacts as $contact)
                <tr class="border-b border-white/5 hover:bg-white/5">
                    <td class="px-4 py-3 {{ !$contact->is_read ? 'font-semibold' : '' }}">{{ $contact->name }}</td>
                    <td class="px-4 py-3 text-gray-400">{{ $contact->email }}</td>
                    <td class="px-4 py-3 text-gray-400 truncate max-w-[200px]">{{ $contact->subject }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $contact->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3">
                        @if($contact->is_read)
                            <span class="text-gray-500 text-xs">Dibaca</span>
                        @else
                            <span class="text-[#3d9eff] text-xs">Baru</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.contacts.show', $contact) }}" class="text-[#3d9eff] hover:text-[#2d8eef] text-xs">Lihat</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">Tidak ada pesan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $contacts->links() }}
</div>
@endsection