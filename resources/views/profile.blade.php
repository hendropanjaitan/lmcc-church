@extends('layouts.app')

@section('content')
<section class="py-16">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold text-center mb-12 gradient-text">Profil Gereja</h1>

        <div class="card-dark rounded-xl p-8 max-w-4xl mx-auto">
            <div class="prose prose-invert max-w-none">
                {!! $page->content !!}
            </div>
        </div>
    </div>
</section>
@endsection