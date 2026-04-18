<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Album Baru</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('admin.albums.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-bold mb-1">Nama Album</label>
                        <input type="text" name="title" class="w-full border-gray-300 rounded-md shadow-sm" required
                            placeholder="Contoh: Kegiatan Makrab 2024">
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-1">Deskripsi (Opsional)</label>
                        <textarea name="description" rows="3"
                            class="w-full border-gray-300 rounded-md shadow-sm"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-1">Cover Album</label>
                        <input type="file" name="cover_image" class="w-full border border-gray-300 rounded p-2">
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.albums.index') }}"
                            class="px-4 py-2 bg-gray-200 rounded text-gray-700 hover:bg-gray-300">Batal</a>
                        <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700">Buat
                            Album</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>