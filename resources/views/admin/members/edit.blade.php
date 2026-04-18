<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Pengurus: {{ $member->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('admin.members.update', $member->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $member->name) }}"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('name') border-red-500 @enderror"
                                required>
                            @error('name')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block font-bold text-gray-700">Departemen / Divisi</label>

                            <input type="text" name="department" list="dept-list"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('department') border-red-500 @enderror"
                                placeholder="Ketik nama divisi baru atau pilih dari daftar..."
                                value="{{ old('department', $member->department ?? '') }}" required>

                            @error('department')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror

                            <datalist id="dept-list">
                                <option value="BPH">
                                <option value="Ristekbang">
                                <option value="Medkominfo">
                            </datalist>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Jabatan</label>
                            <input type="text" name="position" value="{{ old('position', $member->position) }}"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('position') border-red-500 @enderror"
                                required>
                            @error('position')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-4 mb-4">
                            <div class="w-1/2">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Periode</label>
                                <select name="period_id"
                                    class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline mb-2 @error('period_id') border-red-500 @enderror">
                                    <option value="">Pilih Periode...</option>
                                    @foreach($periods as $period)
                                        <option value="{{ $period->id }}" {{ old('period_id', $member->period_id) == $period->id ? 'selected' : '' }}>
                                            {{ $period->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('period_id')
                                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                @enderror
                                <p class="text-xs text-gray-500 mb-1">Atau buat periode baru:</p>
                                <input type="text" name="new_period" placeholder="Misal: 2026/2027"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline text-sm @error('new_period') border-red-500 @enderror">
                                @error('new_period')
                                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="w-1/2">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Urutan Tampil</label>
                                <input type="number" name="order" value="{{ old('order', $member->order) }}"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('order') border-red-500 @enderror">
                                @error('order')
                                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Link Instagram</label>
                            <input type="url" name="instagram_link"
                                value="{{ old('instagram_link', $member->instagram_link) }}"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('instagram_link') border-red-500 @enderror">
                            @error('instagram_link')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Foto Saat Ini</label>
                            @if($member->photo)
                                <img src="{{ asset('storage/' . $member->photo) }}"
                                    class="w-32 h-32 object-cover rounded mb-2 border">
                            @else
                                <span class="text-gray-500 text-sm">Belum ada foto</span>
                            @endif

                            <label class="block text-gray-700 text-sm font-bold mb-2 mt-2">Ganti Foto (Biarkan kosong
                                jika tidak ingin mengganti)</label>
                            <input type="file" name="photo"
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 @error('photo') border-red-500 @enderror">
                            @error('photo')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between mt-6">
                            <a href="{{ route('admin.members.index') }}"
                                class="text-gray-500 hover:text-gray-700">Batal</a>
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Perbarui Data
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>