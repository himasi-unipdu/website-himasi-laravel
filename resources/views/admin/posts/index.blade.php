<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Berita</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('admin.posts.create') }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">+ Tulis Berita</a>

                <table class="min-w-full mt-4">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="px-4 py-2">Judul</th>
                            <th class="px-4 py-2">Kategori</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $post->title }}</td>
                                <td class="px-4 py-2"><span
                                        class="bg-gray-200 px-2 py-1 rounded text-xs">{{ $post->category->name }}</span>
                                </td>
                                <td class="px-4 py-2">
                                    <span
                                        class="{{ $post->status == 'published' ? 'text-green-600' : 'text-orange-500' }} font-bold text-sm uppercase">
                                        {{ $post->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 flex gap-2">
    <a href="{{ route('admin.posts.edit', $post->id) }}" class="text-yellow-600 font-bold hover:underline">Edit</a>
    
    <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Hapus berita ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-red-600 font-bold hover:underline">Hapus</button>
    </form>
</td>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>