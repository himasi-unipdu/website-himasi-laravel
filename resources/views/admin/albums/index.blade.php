<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Galeri Foto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 flex justify-end">
                <a href="{{ route('admin.albums.create') }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    + Buat Album Baru
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($albums as $album)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden relative group">
                        <img src="{{ $album->cover_image ? asset('storage/' . $album->cover_image) : 'https://via.placeholder.com/400x300?text=No+Cover' }}"
                            alt="{{ $album->title }}" class="w-full h-48 object-cover">

                        <div class="p-4">
                            <h3 class="text-lg font-bold text-gray-900 truncate">{{ $album->title }}</h3>
                            <p class="text-gray-500 text-sm mb-4">{{ $album->photos_count }} Foto</p>

                            <div class="flex justify-between items-center text-sm">
                                <a href="{{ route('admin.albums.show', $album->id) }}"
                                    class="text-blue-600 hover:text-blue-800 font-semibold">Kelola Foto</a>
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.albums.edit', $album->id) }}"
                                        class="text-yellow-600 hover:text-yellow-800">Edit</a>
                                    <form action="{{ route('admin.albums.destroy', $album->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus album ini beserta semua fotonya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-10 text-gray-500">
                        Belum ada album galeri.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>