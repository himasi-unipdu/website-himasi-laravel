<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Beranda' }} - {{ $app_settings['site_name'] ?? 'HIMASI' }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-gray-900 bg-gray-50 flex flex-col min-h-screen">

    <nav x-data="{ open: false, scrolldown: false }" @scroll.window="scrolldown = (window.pageYOffset > 20) ? true : false"
        :class="{'bg-white shadow-md': scrolldown || open, 'bg-transparent text-white': !scrolldown && !open}"
        class="fixed w-full transition-all duration-300 z-50 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center transition-all duration-300" :class="{'h-16': scrolldown}">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                        @if(!empty($app_settings['site_logo']))
                            <img src="{{ asset('storage/' . $app_settings['site_logo']) }}" class="h-10 w-auto transition-transform duration-300 group-hover:scale-110" alt="Logo">
                        @else
                            <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                        @endif
                        <span :class="{'text-blue-900': scrolldown || open, 'text-white': !scrolldown && !open}"
                            class="font-bold text-xl transition-colors duration-300">{{ $app_settings['site_name'] ?? 'HIMASI' }}</span>
                    </a>
                </div>

                <div class="hidden sm:flex sm:items-center sm:space-x-8">
                    @foreach ([
                        ['route' => 'home', 'label' => 'Beranda'],
                        ['route' => 'about', 'label' => 'Tentang Kami'],
                        ['route' => 'members.index', 'label' => 'Anggota'],
                        ['route' => 'posts.index', 'label' => 'Berita'],
                        ['route' => 'gallery.index', 'label' => 'Galeri'],
                        ['route' => 'aspirations.create', 'label' => 'Serap Aspirasi'],
                    ] as $link)
                    <a href="{{ route($link['route']) }}"
                        :class="{'text-gray-900 hover:text-blue-600': scrolldown || open, 'text-white hover:text-blue-200': !scrolldown && !open}"
                        class="relative py-2 text-sm font-medium transition-colors duration-300 group">
                        {{ $link['label'] }}
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-500 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    @endforeach
                    <!-- <a href="{{ route('login') }}"
                        class="ml-4 px-6 py-2 bg-blue-600 text-white rounded-full text-sm font-medium hover:bg-blue-700 transition transform hover:-translate-y-0.5 shadow-lg">Login
                        Pengurus</a> -->
                </div>

                <div class="-mr-2 flex items-center sm:hidden">
                    <button @click="open = ! open"
                        :class="{'text-gray-900': scrolldown || open, 'text-white': !scrolldown && !open}"
                        class="inline-flex items-center justify-center p-2 rounded-md hover:text-blue-500 focus:outline-none transition-colors duration-300">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="open" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-4"
            class="sm:hidden bg-white border-t border-gray-100 shadow-xl">
            <div class="pt-2 pb-3 space-y-1 px-4">
                @foreach ([
                    ['route' => 'home', 'label' => 'Beranda'],
                    ['route' => 'about', 'label' => 'Tentang Kami'],
                    ['route' => 'members.index', 'label' => 'Anggota'],
                    ['route' => 'posts.index', 'label' => 'Berita'],
                    ['route' => 'gallery.index', 'label' => 'Galeri'],
                    ['route' => 'aspirations.create', 'label' => 'Serap Aspirasi'],
                ] as $link)
                <a href="{{ route($link['route']) }}"
                    class="block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-600 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-500 transition-all duration-300 rounded-r-md">
                    {{ $link['label'] }}
                </a>
                @endforeach
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white pt-10 pb-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">{{ $app_settings['site_name'] ?? 'Organisasi' }}</h3>
                    <p class="text-gray-400 text-sm mb-4">
                        {{ $app_settings['site_description'] ?? 'Deskripsi organisasi belum diatur.' }}
                    </p>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Tautan</h3>
                    <ul class="text-gray-400 text-sm space-y-2">
                        <li><a href="{{ route('about') }}" class="hover:text-white">Visi & Misi</a></li>
                        <li><a href="{{ route('posts.index') }}" class="hover:text-white">Berita Terbaru</a></li>
                        <li><a href="{{ route('gallery.index') }}" class="hover:text-white">Galeri Kegiatan</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Kontak Kami</h3>
                    <ul class="text-gray-400 text-sm space-y-2">
                        @if(!empty($app_settings['email_contact']))
                            <li>📧 {{ $app_settings['email_contact'] }}</li>
                        @endif
                        @if(!empty($app_settings['instagram_link']))
                            <li>
                                <a href="{{ $app_settings['instagram_link'] }}" target="_blank"
                                    class="hover:text-white flex items-center gap-2">
                                    📸 Instagram Resmi
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-500 text-sm">
                &copy; {{ date('Y') }} {{ $app_settings['site_name'] ?? 'HIMASI' }} | Designed & Developed by Gen.
            </div>
        </div>
    </footer>

    {{-- AOS Animation Library --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: false,
            mirror: true,
            offset: 100,
        });
    </script>
</body>

</html>
