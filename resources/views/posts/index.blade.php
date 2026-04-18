@extends('layouts.public')

@section('content')
    <x-hero-slider :sliders="$sliders" :simple="true" />
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-base text-blue-600 font-semibold tracking-wide uppercase">Kabar Terbaru</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Semua Berita & Artikel
                </p>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                    Ikuti perkembangan terbaru dan informasi penting dari Himasi.
                </p>
            </div>

            {{-- Grid Berita --}}
            <div class="grid gap-8 lg:grid-cols-3 md:grid-cols-2 sm:grid-cols-1">
                @forelse($posts as $post)
                    <div
                        class="flex flex-col rounded-lg shadow-lg overflow-hidden transition hover:-translate-y-1 hover:shadow-xl duration-300 bg-white relative group">
                        <div class="flex-shrink-0">
                            <img class="h-48 w-full object-cover transition duration-300 group-hover:scale-105"
                                src="{{ $post->thumbnail ? asset('storage/' . $post->thumbnail) : 'https://images.unsplash.com/photo-1496128858413-b36217c2ce36?ixlib=rb-1.2.1&auto=format&fit=crop&w=1679&q=80' }}"
                                alt="{{ $post->title }}">
                        </div>
                        <div class="flex-1 bg-white p-6 flex flex-col justify-between">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-blue-600 relative z-10">
                                    {{ $post->category->name ?? 'Uncategorized' }}
                                </p>
                                <a href="{{ route('posts.show', $post->slug) }}"
                                    class="block mt-2 before:absolute before:inset-0">
                                    <p
                                        class="text-xl font-semibold text-gray-900 group-hover:text-blue-600 transition duration-300">
                                        {{ $post->title }}
                                    </p>
                                    <p class="mt-3 text-base text-gray-500">
                                        {{ Str::limit(strip_tags($post->content), 100) }}
                                    </p>
                                </a>
                            </div>
                            <div class="mt-6 flex items-center relative z-10">
                                <div class="flex-shrink-0">
                                    <a href="#">
                                        <span class="sr-only">{{ $post->user->name ?? 'Admin' }}</span>
                                        <div
                                            class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold">
                                            {{ substr($post->user->name ?? 'A', 0, 1) }}
                                        </div>
                                    </a>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ $post->user->name ?? 'Admin' }}
                                    </p>
                                    <div class="flex space-x-1 text-sm text-gray-500">
                                        <time datetime="{{ $post->created_at->format('Y-m-d') }}">
                                            {{ $post->created_at->format('d M Y') }}
                                        </time>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500 italic">Belum ada berita yang dipublish.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
@endsection