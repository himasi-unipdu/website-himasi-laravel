@extends('layouts.public')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb & Header --}}
            <div class="mb-8">
                <nav class="flex mb-4" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-4">
                        <li>
                            <a href="{{ route('home') }}" class="text-gray-400 hover:text-gray-500">
                                <svg class="flex-shrink-0 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                    fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                                </svg>
                                <span class="sr-only">Home</span>
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="flex-shrink-0 h-5 w-5 text-gray-300" xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                                </svg>
                                <a href="{{ route('gallery.index') }}"
                                    class="ml-4 text-sm font-medium text-gray-500 hover:text-gray-700">Galeri</a>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="flex-shrink-0 h-5 w-5 text-gray-300" xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                                </svg>
                                <span class="ml-4 text-sm font-medium text-gray-700"
                                    aria-current="page">{{ $album->title }}</span>
                            </div>
                        </li>
                    </ol>
                </nav>

                <h1 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">{{ $album->title }}</h1>
                @if($album->description)
                    <p class="mt-2 text-xl text-gray-500">{{ $album->description }}</p>
                @endif
                <p class="mt-2 text-sm text-gray-400">{{ $album->photos->count() }} Foto &bull;
                    {{ $album->created_at->format('d F Y') }}</p>
            </div>

            {{-- Photos Grid --}}
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" id="gallery-grid">
                @forelse($album->photos as $photo)
                    <div class="relative group">
                        <a href="{{ asset('storage/' . $photo->image_path) }}" target="_blank"
                            class="block aspect-w-1 aspect-h-1 rounded-lg overflow-hidden bg-gray-100 focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-offset-gray-100 focus-within:ring-blue-500">
                            <img src="{{ asset('storage/' . $photo->image_path) }}" alt="{{ $photo->caption }}"
                                class="object-cover pointer-events-none group-hover:opacity-75 w-full h-full aspect-square">
                            <button type="button" class="absolute inset-0 focus:outline-none">
                                <span class="sr-only">View details for {{ $photo->caption ?? 'Photo' }}</span>
                            </button>
                        </a>
                        @if($photo->caption)
                            <p class="mt-2 block text-sm font-medium text-gray-900 truncate pointer-events-none">
                                {{ $photo->caption }}</p>
                        @endif
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center">
                        <p class="text-gray-500 italic">Belum ada foto yang diupload ke album ini.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
@endsection