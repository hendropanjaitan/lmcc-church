@extends('layouts.admin')

@section('title', 'Artikel')
@section('header', 'Artikel')

@section('content')
<div class="flex items-center justify-between mb-6">
    <form action="{{ route('admin.articles') }}" method="GET" class="flex items-center gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari artikel..."
            class="bg-white/5 border border-white/10 rounded-lg px-3 py-2 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">
        <button type="submit" class="bg-white/10 hover:bg-white/15 px-3 py-2 rounded-lg text-sm">Cari</button>
    </form>
    <a href="{{ route('admin.articles.create') }}" class="bg-[#3d9eff] hover:bg-[#2d8eef] px-4 py-2 rounded-lg text-sm font-semibold text-white">Tambah Artikel</a>
</div>

<div class="card-dark rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-500 border-b border-white/10">
                <th class="px-4 py-3 font-medium">Judul</th>
                <th class="px-4 py-3 font-medium">Kategori</th>
                <th class="px-4 py-3 font-medium">Tipe</th>
                <th class="px-4 py-3 font-medium">Status</th>
                <th class="px-4 py-3 font-medium">Tanggal</th>
                <th class="px-4 py-3 font-medium text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($articles as $article)
                <tr class="border-b border-white/5 hover:bg-white/5">
                    <td class="px-4 py-3">{{ $article->title }}</td>
                    <td class="px-4 py-3 text-gray-400">{{ $article->category->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-400">{{ ucfirst($article->type) }}</td>
                    <td class="px-4 py-3">
                        @if($article->is_published)
                            <span class="text-green-400 text-xs">Published</span>
                        @else
                            <span class="text-yellow-400 text-xs">Draft</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $article->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.articles.edit', $article) }}" class="text-[#3d9eff] hover:text-[#2d8eef] text-xs">Edit</a>
                            <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300 text-xs">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">Tidak ada artikel</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $articles->withQueryString()->links() }}
</div>
@endsection