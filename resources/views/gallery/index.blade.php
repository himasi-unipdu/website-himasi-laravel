@extends('layouts.public')

@section('content')
    <x-hero-slider :sliders="$sliders" :simple="true" />
    <div class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-base text-blue-600 font-semibold tracking-wide uppercase">Galeri Kegiatan</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Dokumentasi Aktivitas Kami
                </p>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                    Kumpulan momen berharga dari berbagai kegiatan dan acara yang telah kami laksanakan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($albums as $album)
                    <div
                        class="flex flex-col rounded-lg shadow-lg overflow-hidden transition transform hover:-translate-y-1 hover:shadow-xl">
                        <div class="flex-shrink-0 relative">
                            <img class="h-56 w-full object-cover"
                                src="{{ $album->cover_image ? asset('storage/' . $album->cover_image) : 'https://via.placeholder.com/600x400?text=No+Cover' }}"
                                alt="{{ $album->title }}">
                            <div class="absolute inset-0 bg-gray-900 opacity-0 hover:opacity-10 transition-opacity"></div>
                        </div>
                        <div class="flex-1 bg-white p-6 flex flex-col justify-between">
                            <div class="flex-1">
                                <a href="{{ route('gallery.show', $album->slug) }}" class="block mt-2">
                                    <p class="text-xl font-semibold text-gray-900">
                                        {{ $album->title }}
                                    </p>
                                    <p class="mt-3 text-base text-gray-500">
                                        {{ Str::limit($album->description, 100) }}
                                    </p>
                                </a>
                            </div>
                            <div class="mt-6 flex items-center">
                                <div class="flex-shrink-0">
                                    <span
                                        class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                        📸 {{ $album->photos_count }} Foto
                                    </span>
                                </div>
                                <div class="ml-auto text-sm text-gray-500">
                                    Updated {{ $album->updated_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-6 py-4">
                            <a href="{{ route('gallery.show', $album->slug) }}"
                                class="text-blue-600 hover:text-blue-900 font-semibold text-sm uppercase tracking-wide">
                                Lihat Album &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            aria-hidden="true">
                            <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada album</h3>
                        <p class="mt-1 text-sm text-gray-500">Nantikan dokumentasi kegiatan kami selanjutnya.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection