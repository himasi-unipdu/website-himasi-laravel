<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Slide</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow rounded">
            <form action="{{ route('admin.heroes.update', $hero->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block font-bold">Judul Utama (Opsional)</label>
                    <input type="text" name="title" value="{{ old('title', $hero->title) }}"
                        class="w-full border p-2 rounded" placeholder="Contoh: Selamat Datang">
                </div>
                <div class="mb-4">
                    <label class="block font-bold">Deskripsi / Sub-judul (Opsional)</label>
                    <textarea name="desc" class="w-full border p-2 rounded" rows="2"
                        placeholder="Contoh: Wadah kreasi mahasiswa...">{{ old('desc', $hero->desc) }}</textarea>
                </div>
                <div class="mb-4">
                    <label class="block font-bold">Link Tombol (Opsional)</label>
                    <input type="url" name="link" value="{{ old('link', $hero->link) }}"
                        class="w-full border p-2 rounded" placeholder="https://...">
                </div>
                <div class="mb-4">
                    <label class="block font-bold">Gambar Background</label>
                    @if($hero->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $hero->image) }}" class="w-32 h-auto rounded">
                        </div>
                    @endif
                    <input type="file" name="image" class="w-full border p-2 rounded">
                    <p class="text-xs text-gray-500 mt-1">*Biarkan kosong jika tidak ingin mengubah gambar</p>
                </div>
                <button class="bg-blue-600 text-white px-6 py-2 rounded">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</x-app-layout>