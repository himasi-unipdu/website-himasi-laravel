@extends('layouts.public')

@section('content')
    <x-hero-slider :sliders="$sliders" :simple="true" />
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="text-center mb-12">
                <h2 class="text-base text-blue-600 font-semibold tracking-wide uppercase">Struktur Organisasi</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Pengurus HIMASI
                </p>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                    Daftar lengkap pengurus Himpunan Mahasiswa Sistem Informasi.
                </p>
                <!-- <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                    Daftar lengkap pengurus Himpunan Mahasiswa Sistem Informasi periode {{ date('Y') }}/{{ date('Y') + 1 }}.
                </p> -->
            </div>

            {{-- Filter Period --}}
            <div class="flex justify-center mb-12">
                <form action="{{ route('members.index') }}" method="GET"
                    class="flex items-center gap-3 bg-white px-5 py-3 rounded-full shadow-sm border border-gray-100">
                    <label for="period_id" class="font-medium text-gray-700">Periode:</label>
                    <div class="relative">
                        <select name="period_id" id="period_id" onchange="this.form.submit()"
                            class="appearance-none bg-gray-50 border border-gray-300 text-gray-700 py-2 px-4 pr-8 rounded-lg leading-tight focus:outline-none focus:bg-white focus:border-blue-500 transition duration-150 ease-in-out cursor-pointer hover:border-blue-400">
                            @foreach($all_periods as $period)
                                <option value="{{ $period->id }}" {{ $current_period_id == $period->id ? 'selected' : '' }}>
                                    {{ $period->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                            <!-- <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                            </svg> -->
                        </div>
                    </div>
                </form>
            </div>

            {{-- Loop Divisions --}}
            @forelse($grouped_members as $department => $members)
                <div class="mb-16">
                    {{-- Division Title --}}
                    <div class="border-b border-gray-200 pb-5 mb-8">
                        <h3 class="text-2xl leading-6 font-bold text-gray-900">
                            {{ $department ?: 'Pengurus Inti' }}
                        </h3>
                    </div>

                    {{-- Members Grid --}}
                    <ul class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                        @foreach($members as $member)
                            <li
                                class="col-span-1 flex flex-col text-center bg-white rounded-lg shadow divide-y divide-gray-200 transition transform hover:-translate-y-1 hover:shadow-lg">
                                <div class="flex-1 flex flex-col p-8">
                                    <img class="w-32 h-32 flex-shrink-0 mx-auto rounded-full object-cover border-4 border-gray-100"
                                        src="{{ $member->photo ? asset('storage/' . $member->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($member->name) . '&color=7F9CF5&background=EBF4FF' }}"
                                        alt="{{ $member->name }}">
                                    <h3 class="mt-6 text-gray-900 text-lg font-medium">{{ $member->name }}</h3>
                                    <dl class="mt-1 flex-grow flex flex-col justify-between">
                                        <dt class="sr-only">Position</dt>
                                        <dd class="text-gray-500 text-sm">{{ $member->position }}</dd>
                                        <dt class="sr-only">Period</dt>
                                        <dd class="mt-3">
                                            <span
                                                class="px-2 py-1 text-blue-800 text-xs font-medium bg-blue-100 rounded-full">{{ $member->period->name ?? '-' }}</span>
                                        </dd>
                                    </dl>
                                </div>
                                <div>
                                    <div class="-mt-px flex divide-x divide-gray-200">
                                        @if($member->linkedin_link)
                                            <div class="w-0 flex-1 flex">
                                                <a href="{{ $member->linkedin_link }}" target="_blank"
                                                    class="relative -mr-px w-0 flex-1 inline-flex items-center justify-center py-4 text-sm text-gray-700 font-medium border border-transparent rounded-bl-lg hover:text-gray-500">
                                                    <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"
                                                        aria-hidden="true">
                                                        <path fill-rule="evenodd"
                                                            d="M16.338 16.338H13.67V12.16c0-.995-.017-2.277-1.387-2.277-1.39 0-1.601 1.086-1.601 2.207v4.248H8.014v-8.59h2.559v1.174h.037c.356-.675 1.227-1.387 2.526-1.387 2.703 0 3.203 1.778 3.203 4.092v4.711zM5.005 6.575a1.548 1.548 0 11-.003-3.096 1.548 1.548 0 01.003 3.096zm-1.337 9.763h2.674v-8.59H3.668v8.59zM17.668 1H2.328C1.595 1 1 1.581 1 2.298v15.403C1 18.418 1.595 19 2.328 19h15.34c.734 0 1.332-.582 1.332-1.299V2.298C19 1.581 18.402 1 17.668 1z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                    <span class="ml-3">LinkedIn</span>
                                                </a>
                                            </div>
                                        @endif
                                        @if($member->instagram_link)
                                            <div class="-ml-px w-0 flex-1 flex">
                                                <a href="{{ $member->instagram_link }}" target="_blank"
                                                    class="relative w-0 flex-1 inline-flex items-center justify-center py-4 text-sm text-gray-700 font-medium border border-transparent rounded-br-lg hover:text-gray-500">
                                                    <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 24 24"
                                                        aria-hidden="true">
                                                        <path
                                                            d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                                    </svg>
                                                    <span class="ml-3">Instagram</span>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @empty
                <div class="text-center py-12">
                    <p class="text-gray-500 italic">Belum ada data pengurus.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
