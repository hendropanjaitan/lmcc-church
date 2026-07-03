@extends('layouts.admin')

@section('title', 'Edit Artikel')
@section('header', 'Edit Artikel')

@section('content')
<form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data" class="max-w-3xl">
    @csrf
    @method('PUT')
    <div class="card-dark rounded-xl p-6 space-y-5">
        <div>
            <label class="block text-xs text-gray-400 mb-1.5">Judul</label>
            <input type="text" name="title" value="{{ old('title', $article->title) }}" required
                class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Kategori</label>
                <select name="category_id"
                    class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:outline-none focus:border-[#3d9eff]">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Tipe</label>
                <select name="type"
                    class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:outline-none focus:border-[#3d9eff]">
                    <option value="article" {{ old('type', $article->type) == 'article' ? 'selected' : '' }}>Article</option>
                    <option value="sermon" {{ old('type', $article->type) == 'sermon' ? 'selected' : '' }}>Sermon</option>
                    <option value="devotional" {{ old('type', $article->type) == 'devotional' ? 'selected' : '' }}>Devotional</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs text-gray-400 mb-1.5">Excerpt</label>
            <textarea name="excerpt" rows="2"
                class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">{{ old('excerpt', $article->excerpt) }}</textarea>
        </div>

        <div>
            <label class="block text-xs text-gray-400 mb-1.5">Konten</label>
            <textarea name="content" rows="12" required
                class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">{{ old('content', $article->content) }}</textarea>
        </div>

        <div>
            <label class="block text-xs text-gray-400 mb-1.5">Gambar Utama</label>
            @if($article->featured_image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $article->featured_image) }}" class="h-20 rounded object-cover">
                </div>
            @endif
            <input type="file" name="featured_image" accept="image/*"
                class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:bg-[#3d9eff] file:text-white">
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_published" value="1" id="is_published" {{ old('is_published', $article->is_published) ? 'checked' : '' }}
                class="rounded border-white/20 bg-white/5 text-[#3d9eff] focus:ring-[#3d9eff]">
            <label for="is_published" class="text-sm text-gray-300">Publikasikan</label>
        </div>
    </div>

    <div class="flex items-center gap-3 mt-4">
        <button type="submit" class="bg-[#3d9eff] hover:bg-[#2d8eef] px-5 py-2.5 rounded-lg text-sm font-semibold text-white">Update</button>
        <a href="{{ route('admin.articles') }}" class="px-5 py-2.5 rounded-lg text-sm text-gray-400 hover:text-white">Batal</a>
    </div>
</form>
@endsection