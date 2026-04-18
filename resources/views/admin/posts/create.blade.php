<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Tulis Berita Baru</h2></x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-bold mb-1">Judul Artikel</label>
                        <input type="text" name="title" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="flex gap-4 mb-4">
                        <div class="w-1/2">
                            <label class="block font-bold mb-1">Kategori</label>
                            <select name="category_id" class="w-full border-gray-300 rounded-md shadow-sm">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-1/2">
                            <label class="block font-bold mb-1">Status</label>
                            <select name="status" class="w-full border-gray-300 rounded-md shadow-sm">
                                <option value="published">Published (Tayang)</option>
                                <option value="draft">Draft (Simpan Dulu)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-1">Gambar Utama (Thumbnail)</label>
                        <input type="file" name="thumbnail" class="w-full">
                    </div>

                    <div class="mb-6">
                        <label class="block font-bold mb-1">Isi Artikel</label>
                        <div class="mb-6">
    <label class="block font-bold mb-1">Isi Artikel</label>
    
    <input id="content" type="hidden" name="content">
    
    <trix-editor input="content" class="border-gray-300 rounded-md shadow-sm"></trix-editor>
</div>
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700">Publish Berita</button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>