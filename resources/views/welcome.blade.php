@extends('layouts.public')

@section('content')

    {{-- Hero Section with Alpine.js Slider --}}
    <x-hero-slider :sliders="$sliders" />

    {{-- Sambutan Ketua --}}
    @if(!empty($app_settings['chairman_name']) && !empty($app_settings['chairman_photo']))
        <div class="bg-white py-12 border-b border-gray-100" data-aos="fade-up">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="lg:grid lg:grid-cols-12 lg:gap-8 items-center">
                    <div class="sm:text-center md:max-w-2xl md:mx-auto lg:col-span-6 lg:text-left">
                        <div
                            class="relative rounded-2xl overflow-hidden shadow-xl border-4 border-white transform transition hover:scale-105 duration-300">
                            <img src="{{ asset('storage/' . $app_settings['chairman_photo']) }}"
                                class="w-full h-auto object-cover" alt="Ketua HIMASI">
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-6">
                                <h3 class="text-white text-xl font-bold">{{ $app_settings['chairman_name'] }}</h3>
                                <p class="text-blue-200 text-sm font-medium">Ketua Himpunan Mahasiswa Sistem Informasi</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-12 lg:mt-0 lg:col-span-6">
                        <div class="pl-0 lg:pl-10">
                            <h2 class="text-base text-blue-600 font-semibold tracking-wide uppercase">Sambutan Ketua</h2>
                            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                                Selamat Datang di Website Resmi HIMASI
                            </p>
                            <div class="mt-6 text-lg text-gray-500 leading-relaxed text-justify">
                                {!! nl2br(e($app_settings['chairman_welcome_message'] ?? '')) !!}
                            </div>
                            <!-- <div class="mt-8 flex gap-4">
                                                                                        <a href="{{ route('about') }}"
                                                                                            class="text-blue-600 font-medium hover:text-blue-800 flex items-center gap-2 transition">
                                                                                            Kenalan lebih lanjut <span aria-hidden="true">&rarr;</span>
                                                                                        </a>
                                                                                    </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div id="about" class="py-12 bg-gray-50" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <h2 class="text-base text-blue-600 font-semibold tracking-wide uppercase">Tentang Kami</h2>

                <div class="flex justify-center my-6">
                    @if(!empty($app_settings['site_logo']))
                        <img src="{{ asset('storage/' . $app_settings['site_logo']) }}" alt="Logo HIMASI"
                            class="w-1/5 max-w-[200px] h-auto drop-shadow-md">
                    @else
                        <div
                            class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-2xl shadow-lg">
                            H
                        </div>
                    @endif
                </div>

                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Profil Singkat
                </p>

                <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                    Himpunan Mahasiswa Sistem Informasi (HIMASI) adalah wadah aspirasi dan kreasi mahasiswa Sistem
                    Informasi.
                </p>

                <div class="mt-8">
                    <a href="{{ route('about') }}"
                        class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 shadow-lg transform transition hover:-translate-y-1">
                        Selengkapnya Tentang Kami &rarr;
                    </a>
                </div>
            </div>

            {{-- Statistik Anggota --}}
            @if(isset($member_stats) && count($member_stats) > 0)
                <div class="mt-16 border-t border-gray-200 pt-12" data-aos="fade-up">
                    <h3 class="text-2xl font-bold text-center text-gray-900 mb-8">
                        Statistik Pengurus
                        @if(isset($active_period))
                            <span class="text-blue-600 block text-lg font-medium mt-1">{{ $active_period->name }}</span>
                        @endif
                    </h3>
                    <div class="flex flex-wrap justify-center gap-6">
                        @foreach($member_stats as $department => $count)
                            <div data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}"
                                class="w-full sm:w-64 bg-white rounded-lg shadow-md p-6 text-center transform transition hover:-translate-y-1 hover:shadow-lg border-b-4 border-blue-500">
                                <div class="text-4xl font-extrabold text-blue-600 mb-2">{{ $count }}</div>
                                <div class="text-sm font-medium text-gray-600 uppercase tracking-wider">{{ $department }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-10 text-center" data-aos="fade-up" data-aos-delay="500">
                        <a href="{{ route('members.index') }}"
                            class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 shadow-lg transform transition hover:-translate-y-1">
                            Lihat Semua Anggota &rarr;
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div id="news" class="py-12 bg-white border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-base text-blue-600 font-semibold tracking-wide uppercase">Kabar Terbaru</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Artikel & Kegiatan HIMASI
                </p>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                    Ikuti perkembangan terbaru dan wawasan menarik dari kami.
                </p>
            </div>

            <div class="grid gap-8 lg:grid-cols-3 md:grid-cols-2 sm:grid-cols-1">
                @forelse($latest_posts as $index => $post)
                    <div data-aos="fade-up" data-aos-delay="{{ $index * 100 }}"
                        class="flex flex-col rounded-lg shadow-lg overflow-hidden transition hover:-translate-y-1 hover:shadow-xl duration-300 relative group">

                        <div class="flex-shrink-0">
                            <img class="h-48 w-full object-cover transition duration-300 group-hover:scale-105"
                                src="{{ $post->thumbnail ? asset('storage/' . $post->thumbnail) : 'https://images.unsplash.com/photo-1496128858413-b36217c2ce36?ixlib=rb-1.2.1&auto=format&fit=crop&w=1679&q=80' }}"
                                alt="{{ $post->title }}">
                        </div>

                        <div class="flex-1 bg-white p-6 flex flex-col justify-between">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-blue-600 relative z-10">
                                    {{ $post->category->name }}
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

                            <div class="mt-6 flex items-center">
                                <div class="flex-shrink-0">
                                    <!-- <span class="sr-only">{{ $post->user->name }}</span>
                                                                                                            <div
                                                                                                                class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-bold">
                                                                                                                {{ substr($post->user->name, 0, 1) }}
                                                                                                            </div> -->
                                </div>
                                <div class="ml-3">
                                    <!-- <p class="text-sm font-medium text-gray-900">
                                                                                                                {{ $post->user->name }}
                                                                                                            </p> -->
                                    <div class="flex space-x-1 text-sm text-gray-500">
                                        <time datetime="{{ $post->created_at }}">
                                            {{ $post->created_at->format('d M Y') }}
                                        </time>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-10">
                        <p class="text-gray-500 italic">Belum ada berita yang dipublish saat ini.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('posts.index') }}"
                    class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 shadow-lg transform transition hover:-translate-y-1">
                    Lihat Semua Berita &rarr;
                </a>
            </div>
        </div>
    </div>

    {{-- Gallery Section --}}
    <div id="gallery" class="py-12 bg-gray-50 border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-base text-blue-600 font-semibold tracking-wide uppercase">Galeri</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Dokumentasi Kegiatan
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($latest_albums as $index => $album)
                    <div data-aos="fade-up" data-aos-delay="{{ $index * 100 }}"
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
                        <p class="text-gray-500 italic">Belum ada album galeri.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('gallery.index') }}"
                    class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 shadow-lg transform transition hover:-translate-y-1">
                    Lihat Semua Galeri &rarr;
                </a>
            </div>
        </div>
    </div>

@endsection