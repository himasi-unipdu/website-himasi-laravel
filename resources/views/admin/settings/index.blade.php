<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pengaturan Website') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-8 border-b pb-4">
                        <h3 class="text-lg font-bold text-gray-700 mb-4">🖥️ Identitas Website</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Website /
                                    Organisasi</label>
                                <input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}"
                                    class="w-full border-gray-300 rounded shadow-sm">
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Singkat
                                    (Footer)</label>
                                <input type="text" name="site_description"
                                    value="{{ $settings['site_description'] ?? '' }}"
                                    class="w-full border-gray-300 rounded shadow-sm">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Logo Website</label>
                            @if(isset($settings['site_logo']))
                                <img src="{{ asset('storage/' . $settings['site_logo']) }}"
                                    class="h-16 mb-2 border p-1 rounded">
                            @endif
                            <input type="file" name="site_logo"
                                class="block w-full text-sm text-gray-500 file:py-2 file:px-4 file:rounded-full file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                    </div>

                    <div class="mb-8 border-b pb-4">
                        <h3 class="text-lg font-bold text-gray-700 mb-4">🏢 Info Organisasi</h3>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Kabinet</label>
                            <input type="text" name="cabinet_name" value="{{ $settings['cabinet_name'] ?? '' }}"
                                placeholder="Contoh: Kabinet Sinergi" class="w-full border-gray-300 rounded shadow-sm">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Logo Kabinet</label>
                            @if(isset($settings['cabinet_logo']))
                                <img src="{{ asset('storage/' . $settings['cabinet_logo']) }}"
                                    class="h-24 mb-2 border p-1 rounded">
                            @endif
                            <input type="file" name="cabinet_logo"
                                class="block w-full text-sm text-gray-500 file:py-2 file:px-4 file:rounded-full file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Filosofi</label>
                                <textarea name="filosofi" rows="2"
                                    class="w-full border-gray-300 rounded shadow-sm">{{ $settings['filosofi'] ?? '' }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Periode Default (Ditampilkan
                                    di Frontend)</label>
                                <select name="default_period_id" class="w-full border-gray-300 rounded shadow-sm">
                                    <option value="">-- Pilih Periode --</option>
                                    @foreach($periods as $period)
                                        <option value="{{ $period->id }}" {{ ($settings['default_period_id'] ?? '') == $period->id ? 'selected' : '' }}>
                                            {{ $period->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-4 pt-4 border-t">
                            <h4 class="font-bold text-gray-700 mb-3">👤 Sambutan Ketua</h4>

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Ketua</label>
                                <input type="text" name="chairman_name" value="{{ $settings['chairman_name'] ?? '' }}"
                                    placeholder="Nama Ketua" class="w-full border-gray-300 rounded shadow-sm">
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Foto Ketua</label>
                                @if(isset($settings['chairman_photo']))
                                    <img src="{{ asset('storage/' . $settings['chairman_photo']) }}"
                                        class="h-24 mb-2 border p-1 rounded">
                                @endif
                                <input type="file" name="chairman_photo"
                                    class="block w-full text-sm text-gray-500 file:py-2 file:px-4 file:rounded-full file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Pesan Sambutan</label>
                                <textarea name="chairman_welcome_message" rows="4"
                                    class="w-full border-gray-300 rounded shadow-sm">{{ $settings['chairman_welcome_message'] ?? '' }}</textarea>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Visi</label>
                            <textarea name="vision" rows="2"
                                class="w-full border-gray-300 rounded shadow-sm">{{ $settings['vision'] ?? '' }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Misi</label>
                            <textarea name="mission" rows="3"
                                class="w-full border-gray-300 rounded shadow-sm">{{ $settings['mission'] ?? '' }}</textarea>
                        </div>
                    </div>

                    <div class="mb-8 pb-4">
                        <h3 class="text-lg font-bold text-gray-700 mb-4">📞 Kontak & Sosmed</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Link Instagram</label>
                                <input type="url" name="instagram_link" value="{{ $settings['instagram_link'] ?? '' }}"
                                    class="w-full border-gray-300 rounded shadow-sm">
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Email Resmi</label>
                                <input type="email" name="email_contact" value="{{ $settings['email_contact'] ?? '' }}"
                                    class="w-full border-gray-300 rounded shadow-sm">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded shadow-lg transform transition hover:scale-105">
                            💾 Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>