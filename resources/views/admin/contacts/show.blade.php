@extends('layouts.admin')

@section('title', 'Detail Pesan')
@section('header', 'Detail Pesan')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.contacts') }}" class="inline-flex items-center gap-1 text-sm text-gray-400 hover:text-white mb-4">
        ← Kembali
    </a>

    <div class="card-dark rounded-xl p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-lg font-bold">{{ $contact->subject }}</h2>
                <p class="text-sm text-gray-400 mt-1">Dari: {{ $contact->name }} ({{ $contact->email }})</p>
            </div>
            <span class="text-xs text-gray-500">{{ $contact->created_at->format('d M Y, H:i') }}</span>
        </div>

        <div class="border-t border-white/10 pt-6">
            <p class="text-sm text-gray-300 whitespace-pre-wrap leading-relaxed">{{ $contact->message }}</p>
        </div>

        @if($contact->phone)
            <div class="mt-6 pt-4 border-t border-white/10">
                <p class="text-xs text-gray-500">Telepon: <span class="text-gray-300">{{ $contact->phone }}</span></p>
            </div>
        @endif
    </div>
</div>
@endsection