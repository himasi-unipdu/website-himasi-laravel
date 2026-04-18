<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Tambah Slide Baru</h2></x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow rounded">
            <form action="{{ route('admin.heroes.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block font-bold">Judul Utama (Opsional)</label>
                    <input type="text" name="title" class="w-full border p-2 rounded" placeholder="Contoh: Selamat Datang">
                </div>
                <div class="mb-4">
                    <label class="block font-bold">Deskripsi / Sub-judul (Opsional)</label>
                    <textarea name="desc" class="w-full border p-2 rounded" rows="2" placeholder="Contoh: Wadah kreasi mahasiswa..."></textarea>
                </div>
                <div class="mb-4">
                    <label class="block font-bold">Link Tombol (Opsional)</label>
                    <input type="url" name="link" class="w-full border p-2 rounded" placeholder="https://...">
                </div>
                <div class="mb-4">
                    <label class="block font-bold">Gambar Background (Wajib)</label>
                    <input type="file" name="image" class="w-full border p-2 rounded" required>
                    <p class="text-xs text-gray-500 mt-1">*Disarankan ukuran 1600x600 px</p>
                </div>
                <button class="bg-blue-600 text-white px-6 py-2 rounded">Simpan Slide</button>
            </form>
        </div>
    </div>
</x-app-layout>