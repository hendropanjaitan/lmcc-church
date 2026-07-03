@extends('layouts.admin')

@section('title', 'Halaman')
@section('header', 'Halaman')

@section('content')
<div class="flex items-center justify-end mb-6">
    <a href="{{ route('admin.pages.create') }}" class="bg-[#3d9eff] hover:bg-[#2d8eef] px-4 py-2 rounded-lg text-sm font-semibold text-white">Tambah Halaman</a>
</div>

<div class="card-dark rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-500 border-b border-white/10">
                <th class="px-4 py-3 font-medium">Judul</th>
                <th class="px-4 py-3 font-medium">Slug</th>
                <th class="px-4 py-3 font-medium">Urutan</th>
                <th class="px-4 py-3 font-medium">Status</th>
                <th class="px-4 py-3 font-medium text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pages as $page)
                <tr class="border-b border-white/5 hover:bg-white/5">
                    <td class="px-4 py-3">{{ $page->title }}</td>
                    <td class="px-4 py-3 text-gray-400">{{ $page->slug }}</td>
                    <td class="px-4 py-3 text-gray-400">{{ $page->sort_order }}</td>
                    <td class="px-4 py-3">
                        @if($page->is_published)
                            <span class="text-green-400 text-xs">Published</span>
                        @else
                            <span class="text-yellow-400 text-xs">Draft</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.pages.edit', $page) }}" class="text-[#3d9eff] hover:text-[#2d8eef] text-xs">Edit</a>
                            <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300 text-xs">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-gray-500">Tidak ada halaman</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $pages->links() }}
</div>
@endsection