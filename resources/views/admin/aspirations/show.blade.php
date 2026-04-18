<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Aspirasi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 flex justify-between items-center">
                        <a href="{{ route('admin.aspirations.index') }}" class="text-indigo-600 hover:text-indigo-900">
                            &larr; Kembali ke Daftar
                        </a>
                        <form action="{{ route('admin.aspirations.destroy', $aspiration->id) }}" method="POST"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus aspirasi ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition">Hapus
                                Aspirasi</button>
                        </form>
                    </div>

                    <div class="border-t border-gray-200 py-4">
                        <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Nama Pengirim</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $aspiration->name }}</dd>
                            </div>
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Email</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $aspiration->email ?? '-' }}</dd>
                            </div>
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Tanggal Kirim</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ $aspiration->created_at->format('d F Y H:i') }}</dd>
                            </div>
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Sudah Dibaca
                                    </span>
                                </dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-sm font-medium text-gray-500">Subjek</dt>
                                <dd class="mt-1 text-sm text-gray-900 font-bold">{{ $aspiration->subject }}</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-sm font-medium text-gray-500">Pesan Aspirasi</dt>
                                <dd
                                    class="mt-1 text-sm text-gray-900 whitespace-pre-line bg-gray-50 p-4 rounded-md border border-gray-200">
                                    {{ $aspiration->message }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>