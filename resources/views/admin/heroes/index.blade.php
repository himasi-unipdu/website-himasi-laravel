<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Atur Hero Slider</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('admin.heroes.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded mb-6 inline-block">+ Tambah Slide</a>

            <div class="grid gap-6">
                @foreach($heroes as $hero)
                    <div class="flex items-center bg-white p-4 shadow rounded-lg">
                        <img src="{{ asset('storage/' . $hero->image) }}" class="w-32 h-20 object-cover rounded mr-4">
                        <div class="flex-1">
                            <h3 class="font-bold text-lg">{{ $hero->title ?? 'Tanpa Judul' }}</h3>
                            <p class="text-sm text-gray-500">{{ $hero->desc }}</p>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.heroes.edit', $hero->id) }}"
                                class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded text-sm hover:bg-yellow-200">Edit</a>
                            <form action="{{ route('admin.heroes.destroy', $hero->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="bg-red-100 text-red-600 px-3 py-1 rounded text-sm hover:bg-red-200"
                                    onclick="return confirm('Hapus slide ini?')">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>