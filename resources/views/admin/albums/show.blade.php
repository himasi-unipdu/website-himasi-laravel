<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Kelola Foto: {{ $album->title }}
            </h2>
            <a href="{{ route('admin.albums.index') }}" class="text-sm text-gray-600 hover:text-gray-900">&larr; Kembali
                ke Daftar Album</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Form Upload --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-8">
                <h3 class="text-lg font-bold mb-4">Upload Foto Baru</h3>
                <form action="{{ route('admin.albums.photos.store', $album->id) }}" method="POST"
                    enctype="multipart/form-data"
                    class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center bg-gray-50 hover:bg-gray-100 transition">
                    @csrf
                    <div class="space-y-4">
                        <div class="text-gray-600">
                            <span class="block text-4xl mb-2">📸</span>
                            <span class="font-medium">Drag & drop foto di sini atau klik untuk memilih</span>
                            <p class="text-sm text-gray-500 mt-1">Bisa upload banyak foto sekaligus (Max 10MB per foto)
                            </p>
                        </div>
                        <input type="file" name="images[]" multiple accept="image/*" class="hidden" id="photoInput"
                            onchange="this.form.submit()">
                        <button type="button" onclick="document.getElementById('photoInput').click()"
                            class="bg-blue-600 text-white px-6 py-2 rounded-full font-bold shadow hover:bg-blue-700 transition">
                            Pilih Foto
                        </button>
                    </div>
                </form>
                @error('images.*')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
                @if(session('success'))
                    <p class="text-green-600 text-sm mt-2 font-bold">{{ session('success') }}</p>
                @endif
            </div>

            {{-- Grid Foto --}}
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @forelse($album->photos as $photo)
                    <div class="group relative bg-white rounded-lg shadow overflow-hidden aspect-square">
                        <img src="{{ asset('storage/' . $photo->image_path) }}"
                            class="w-full h-full object-cover transition transform group-hover:scale-110">

                        {{-- Overlay Hapus --}}
                        <div
                            class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition flex items-center justify-center opacity-0 group-hover:opacity-100">
                            <form action="{{ route('admin.photos.destroy', $photo->id) }}" method="POST"
                                onsubmit="return confirm('Hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-600 text-white p-2 rounded-full hover:bg-red-700 shadow-lg"
                                    title="Hapus Foto">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 bg-white rounded-lg border border-gray-200 text-gray-500">
                        Belum ada foto di album ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>