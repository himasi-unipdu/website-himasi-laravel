<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Berita</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-bold mb-1">Judul Artikel</label>
                        <input type="text" name="title" value="{{ old('title', $post->title) }}"
                            class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="flex gap-4 mb-4">
                        <div class="w-1/2">
                            <label class="block font-bold mb-1">Kategori</label>
                            <select name="category_id" class="w-full border-gray-300 rounded-md shadow-sm">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $post->category_id == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-1/2">
                            <label class="block font-bold mb-1">Status</label>
                            <select name="status" class="w-full border-gray-300 rounded-md shadow-sm">
                                <option value="published" {{ $post->status == 'published' ? 'selected' : '' }}>Published
                                </option>
                                <option value="draft" {{ $post->status == 'draft' ? 'selected' : '' }}>Draft</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-1">Thumbnail Saat Ini</label>
                        @if($post->thumbnail)
                            <img src="{{ asset('storage/' . $post->thumbnail) }}" class="h-20 mb-2 rounded">
                        @endif
                        <input type="file" name="thumbnail" class="w-full">
                    </div>

                    <div class="mb-6">
                        <label class="block font-bold mb-1">Isi Artikel</label>
                        <input id="content" type="hidden" name="content" value="{{ old('content', $post->content) }}">
                        <trix-editor input="content" class="border-gray-300 rounded-md shadow-sm"></trix-editor>
                    </div>

                    <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700">Update
                        Berita</button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>