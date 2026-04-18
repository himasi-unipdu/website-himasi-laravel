<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Album</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('admin.albums.update', $album->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-bold mb-1">Nama Album</label>
                        <input type="text" name="title" value="{{ old('title', $album->title) }}"
                            class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-1">Deskripsi (Opsional)</label>
                        <textarea name="description" rows="3"
                            class="w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $album->description) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-1">Cover Album</label>
                        @if($album->cover_image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $album->cover_image) }}" class="h-32 rounded object-cover">
                            </div>
                        @endif
                        <input type="file" name="cover_image" class="w-full border border-gray-300 rounded p-2">
                        <small class="text-gray-500">Biarkan kosong jika tidak ingin mengganti cover.</small>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.albums.index') }}"
                            class="px-4 py-2 bg-gray-200 rounded text-gray-700 hover:bg-gray-300">Batal</a>
                        <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700">Update
                            Album</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>