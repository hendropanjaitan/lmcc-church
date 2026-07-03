@extends('layouts.admin')

@section('title', 'Edit Halaman')
@section('header', 'Edit Halaman')

@section('content')
<form action="{{ route('admin.pages.update', $page) }}" method="POST" class="max-w-3xl">
    @csrf
    @method('PUT')
    <div class="card-dark rounded-xl p-6 space-y-5">
        <div>
            <label class="block text-xs text-gray-400 mb-1.5">Judul</label>
            <input type="text" name="title" value="{{ old('title', $page->title) }}" required
                class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">
        </div>

        <div>
            <label class="block text-xs text-gray-400 mb-1.5">Konten</label>
            <textarea name="content" rows="15" required
                class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">{{ old('content', $page->content) }}</textarea>
        </div>

        <div>
            <label class="block text-xs text-gray-400 mb-1.5">Meta Deskripsi</label>
            <textarea name="meta_description" rows="2"
                class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">{{ old('meta_description', $page->meta_description) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Urutan</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $page->sort_order) }}"
                    class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">
            </div>
            <div class="flex items-end">
                <div class="flex items-center gap-2 pb-2.5">
                    <input type="checkbox" name="is_published" value="1" id="is_published" {{ old('is_published', $page->is_published) ? 'checked' : '' }}
                        class="rounded border-white/20 bg-white/5 text-[#3d9eff] focus:ring-[#3d9eff]">
                    <label for="is_published" class="text-sm text-gray-300">Publikasikan</label>
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3 mt-4">
        <button type="submit" class="bg-[#3d9eff] hover:bg-[#2d8eef] px-5 py-2.5 rounded-lg text-sm font-semibold text-white">Update</button>
        <a href="{{ route('admin.pages') }}" class="px-5 py-2.5 rounded-lg text-sm text-gray-400 hover:text-white">Batal</a>
    </div>
</form>
@endsection