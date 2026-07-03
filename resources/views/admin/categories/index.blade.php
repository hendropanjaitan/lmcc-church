@extends('layouts.admin')

@section('title', 'Kategori')
@section('header', 'Kategori')

@section('content')
<div class="flex items-center justify-end mb-6">
    <button onclick="document.getElementById('modal-create').classList.remove('hidden')" class="bg-[#3d9eff] hover:bg-[#2d8eef] px-4 py-2 rounded-lg text-sm font-semibold text-white">Tambah Kategori</button>
</div>

<div class="card-dark rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-500 border-b border-white/10">
                <th class="px-4 py-3 font-medium">Nama</th>
                <th class="px-4 py-3 font-medium">Slug</th>
                <th class="px-4 py-3 font-medium">Tipe</th>
                <th class="px-4 py-3 font-medium">Status</th>
                <th class="px-4 py-3 font-medium text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr class="border-b border-white/5 hover:bg-white/5">
                    <td class="px-4 py-3">{{ $category->name }}</td>
                    <td class="px-4 py-3 text-gray-400">{{ $category->slug }}</td>
                    <td class="px-4 py-3 text-gray-400">{{ $category->type ?? '-' }}</td>
                    <td class="px-4 py-3">
                        @if($category->is_active)
                            <span class="text-green-400 text-xs">Aktif</span>
                        @else
                            <span class="text-gray-500 text-xs">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <button onclick="openEditModal({{ json_encode($category) }})" class="text-[#3d9eff] hover:text-[#2d8eef] text-xs">Edit</button>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300 text-xs">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-gray-500">Tidak ada kategori</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $categories->links() }}
</div>

<!-- Modal Create -->
<div id="modal-create" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60">
    <div class="card-dark rounded-xl p-6 w-full max-w-md mx-4">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold">Tambah Kategori</h3>
            <button onclick="document.getElementById('modal-create').classList.add('hidden')" class="text-gray-400 hover:text-white text-lg">&times;</button>
        </div>
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-xs text-gray-400 mb-1.5">Nama</label>
                    <input type="text" name="name" required
                        class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1.5">Tipe</label>
                    <select name="type"
                        class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:outline-none focus:border-[#3d9eff]">
                        <option value="article">Article</option>
                        <option value="page">Page</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1.5">Deskripsi</label>
                    <textarea name="description" rows="3"
                        class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]"></textarea>
                </div>
            </div>
            <div class="flex items-center justify-end gap-3 mt-5">
                <button type="button" onclick="document.getElementById('modal-create').classList.add('hidden')" class="px-4 py-2 rounded-lg text-sm text-gray-400 hover:text-white">Batal</button>
                <button type="submit" class="bg-[#3d9eff] hover:bg-[#2d8eef] px-4 py-2 rounded-lg text-sm font-semibold text-white">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="modal-edit" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60">
    <div class="card-dark rounded-xl p-6 w-full max-w-md mx-4">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold">Edit Kategori</h3>
            <button onclick="document.getElementById('modal-edit').classList.add('hidden')" class="text-gray-400 hover:text-white text-lg">&times;</button>
        </div>
        <form id="edit-form" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-xs text-gray-400 mb-1.5">Nama</label>
                    <input type="text" name="name" id="edit-name" required
                        class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1.5">Tipe</label>
                    <select name="type" id="edit-type"
                        class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:outline-none focus:border-[#3d9eff]">
                        <option value="article">Article</option>
                        <option value="page">Page</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1.5">Deskripsi</label>
                    <textarea name="description" id="edit-description" rows="3"
                        class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]"></textarea>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" id="edit-is_active"
                        class="rounded border-white/20 bg-white/5 text-[#3d9eff] focus:ring-[#3d9eff]">
                    <label for="edit-is_active" class="text-sm text-gray-300">Aktif</label>
                </div>
            </div>
            <div class="flex items-center justify-end gap-3 mt-5">
                <button type="button" onclick="document.getElementById('modal-edit').classList.add('hidden')" class="px-4 py-2 rounded-lg text-sm text-gray-400 hover:text-white">Batal</button>
                <button type="submit" class="bg-[#3d9eff] hover:bg-[#2d8eef] px-4 py-2 rounded-lg text-sm font-semibold text-white">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(category) {
    document.getElementById('edit-form').action = '/admin/categories/' + category.id;
    document.getElementById('edit-name').value = category.name;
    document.getElementById('edit-type').value = category.type || 'article';
    document.getElementById('edit-description').value = category.description || '';
    document.getElementById('edit-is_active').checked = category.is_active;
    document.getElementById('modal-edit').classList.remove('hidden');
}
</script>
@endsection