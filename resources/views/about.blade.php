@extends('layouts.public')

@section('content')
    <x-hero-slider :sliders="$sliders" :simple="true" />

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <!-- <h2 class="text-base text-blue-600 font-semibold tracking-wide uppercase">Tentang Kami</h2> -->
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Profil Organisasi
                </p>
            </div>

            {{-- Cabinet Info Section --}}
            <div class="mt-12 mb-12">
                @if(!empty($app_settings['cabinet_name']))
                    <h3 class="text-center text-3xl font-bold text-blue-900 mb-8">
                        {{ $app_settings['cabinet_name'] }}
                    </h3>
                @endif

                {{-- Logo Kabinet --}}
                @if(!empty($app_settings['cabinet_logo']))
                    <div class="flex justify-center mb-8">
                        <img src="{{ asset('storage/' . $app_settings['cabinet_logo']) }}" alt="Logo Kabinet"
                            class="h-48 object-contain drop-shadow-xl transform transition hover:scale-105 duration-300">
                    </div>
                @endif

                {{-- Filosofi Logo --}}
                @if(!empty($app_settings['filosofi']))
                    <div class="max-w-4xl mx-auto text-center mb-12 px-4">
                        <div class="bg-blue-50/50 rounded-2xl p-8 border border-blue-100 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 w-2 h-full bg-blue-500"></div>
                            <h4
                                class="text-xl font-bold text-blue-800 mb-3 uppercase tracking-wide flex items-center justify-center gap-2">
                                <span></span> Filosofi Logo
                            </h4>
                            <p class="text-gray-700 text-lg leading-relaxed italic font-medium relative z-10">
                                "{{ $app_settings['filosofi'] }}"
                            </p>
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                    {{-- Vision --}}
                    @if(!empty($app_settings['vision']))
                        <div class="bg-white rounded-xl shadow-md p-8 border-t-4 border-blue-500 hover:shadow-lg transition">
                            <div
                                class="flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 text-blue-600 mb-4 mx-auto">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                    </path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 text-center mb-4">Visi</h4>
                            <p class="text-gray-600 text-center leading-relaxed">
                                {{ $app_settings['vision'] }}
                            </p>
                        </div>
                    @endif

                    {{-- Mission --}}
                    @if(!empty($app_settings['mission']))
                        <div class="bg-white rounded-xl shadow-md p-8 border-t-4 border-blue-500 hover:shadow-lg transition">
                            <div
                                class="flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 text-blue-600 mb-4 mx-auto">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 text-center mb-4">Misi</h4>
                            <div class="text-gray-600 leading-relaxed">
                                {!! nl2br(e($app_settings['mission'])) !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- <div class="mt-10">
                        <h2 class="text-center text-blue-600 font-semibold tracking-wide uppercase">Struktur Organisasi</h2>
                        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4 mt-8">
                            @foreach($members as $member)
                                <div class="pt-6">
                                    <div class="flow-root bg-white rounded-lg px-6 pb-8 shadow-lg h-full">
                                        <div class="-mt-6">
                                            <div class="flex items-center justify-center">
                                                <img class="h-24 w-24 rounded-full object-cover border-4 border-white shadow-md"
                                                    src="{{ $member->photo ? asset('storage/' . $member->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($member->name) }}"
                                                    alt="{{ $member->name }}">
                                            </div>
                                            <h3 class="mt-8 text-lg font-medium text-gray-900 tracking-tight text-center">
                                                {{ $member->name }}
                                            </h3>
                                            <p class="mt-1 text-base text-gray-500 text-center">{{ $member->department }}</p>
                                            <p class="mt-1 text-base text-gray-500 text-center">{{ $member->position }}</p>
                                            <p class="text-xs text-gray-400 text-center mt-1">{{ $member->period }}</p>

                                            @if($member->instagram_link)
                                                <div class="mt-4 flex justify-center">
                                                    <a href="{{ $member->instagram_link }}" target="_blank"
                                                        class="text-blue-500 hover:text-blue-700 text-sm font-semibold">
                                                        @ Instagram
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Tombol Lihat Semua Pengurus --}}
                        <div class="mt-12 text-center">
                            <a href="{{ route('members.index') }}"
                                class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 shadow-lg transform transition hover:-translate-y-1">
                                Lihat Semua Anggota &rarr;
                            </a>
                        </div>
                    </div> -->
        </div>
    </div>

@endsection