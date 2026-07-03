@extends('layouts.admin')

@section('title', 'Pengaturan')
@section('header', 'Pengaturan')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" class="max-w-3xl">
    @csrf
    @method('PUT')

    <div class="card-dark rounded-xl p-6 mb-6">
        <h2 class="text-sm font-bold mb-4 text-[#3d9eff]">Umum</h2>
        <div class="space-y-4">
            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Nama Situs</label>
                <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? '') }}"
                    class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">
            </div>
            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Tagline</label>
                <input type="text" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}"
                    class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">
            </div>
            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Deskripsi</label>
                <textarea name="site_description" rows="3"
                    class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">{{ old('site_description', $settings['site_description'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Logo</label>
                @if(!empty($settings['site_logo']))
                    <div class="mb-2"><img src="{{ asset('storage/' . $settings['site_logo']) }}" class="h-12 rounded"></div>
                @endif
                <input type="file" name="site_logo" accept="image/*"
                    class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:bg-[#3d9eff] file:text-white">
            </div>
        </div>
    </div>

    <div class="card-dark rounded-xl p-6 mb-6">
        <h2 class="text-sm font-bold mb-4 text-[#3d9eff]">Media Sosial</h2>
        <div class="space-y-4">
            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Instagram</label>
                <input type="url" name="social_instagram" value="{{ old('social_instagram', $settings['social_instagram'] ?? '') }}" placeholder="https://instagram.com/..."
                    class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">
            </div>
            <div>
                <label class="block text-xs text-gray-400 mb-1.5">TikTok</label>
                <input type="url" name="social_tiktok" value="{{ old('social_tiktok', $settings['social_tiktok'] ?? '') }}" placeholder="https://tiktok.com/..."
                    class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">
            </div>
            <div>
                <label class="block text-xs text-gray-400 mb-1.5">YouTube</label>
                <input type="url" name="social_youtube" value="{{ old('social_youtube', $settings['social_youtube'] ?? '') }}" placeholder="https://youtube.com/..."
                    class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">
            </div>
        </div>
    </div>

    <div class="card-dark rounded-xl p-6 mb-6">
        <h2 class="text-sm font-bold mb-4 text-[#3d9eff]">Kontak</h2>
        <div class="space-y-4">
            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Email</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                    class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">
            </div>
            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Telepon</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"
                    class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">
            </div>
            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Alamat</label>
                <textarea name="contact_address" rows="2"
                    class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">{{ old('contact_address', $settings['contact_address'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs text-gray-400 mb-1.5">WhatsApp</label>
                <input type="text" name="contact_whatsapp" value="{{ old('contact_whatsapp', $settings['contact_whatsapp'] ?? '') }}" placeholder="6281234567890"
                    class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">
            </div>
        </div>
    </div>

    <button type="submit" class="bg-[#3d9eff] hover:bg-[#2d8eef] px-6 py-2.5 rounded-lg text-sm font-semibold text-white">Simpan Pengaturan</button>
</form>
@endsection