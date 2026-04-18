@extends('layouts.public')

@section('content')

<div class="bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block py-1 px-3 rounded bg-blue-100 text-blue-600 text-sm font-bold mb-4">
            {{ $post->category->name }}
        </span>
        <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 leading-tight mb-4">
            {{ $post->title }}
        </h1>
        <div class="flex items-center justify-center space-x-4 text-gray-500 text-sm">
            <span>Oleh: <strong>{{ $post->user->name }}</strong></span>
            <span>&bull;</span>
            <span>{{ $post->created_at->format('d F Y') }}</span>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <div class="rounded-xl overflow-hidden shadow-lg mb-10">
        <img class="w-full h-auto object-cover" 
             src="{{ $post->thumbnail ? asset('storage/' . $post->thumbnail) : 'https://via.placeholder.com/1200x600' }}" 
             alt="{{ $post->title }}">
    </div>

    <article class="prose prose-lg prose-blue mx-auto text-gray-800 leading-relaxed">
        <div class="trix-content">
    {!! $post->content !!}
</div>
    </article>

    <div class="mt-12 pt-8 border-t border-gray-200">
        <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 font-bold flex items-center gap-2">
            &larr; Kembali ke Beranda
        </a>
    </div>

</div>

@endsection