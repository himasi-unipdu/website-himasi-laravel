<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        // Ambil semua setting dan ubah jadi format array ['key' => 'value']
        // Agar di view mudah dipanggil, misal: $settings['site_name']
        $settings = Setting::pluck('value', 'key')->toArray();
        $periods = Period::where('is_active', true)->orderBy('start_date', 'desc')->get();

        return view('admin.settings.index', compact('settings', 'periods'));
    }

    public function update(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'site_logo' => 'nullable|image|max:2048', // Max 2MB
            'cabinet_logo' => 'nullable|image|max:2048', // Max 2MB
            'chairman_photo' => 'nullable|image|max:2048', // Max 2MB
        ]);

        // 2. Simpan Data Text (Looping semua input kecuali file & token)
        $data = $request->except(['_token', '_method', 'site_logo', 'cabinet_logo', 'chairman_photo']);

        foreach ($data as $key => $value) {
            // updateOrCreate: Jika key sudah ada, update. Jika belum, buat baru.
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // 3. Handle Upload Logo (Khusus)

        // Site Logo
        if ($request->hasFile('site_logo')) {
            // Hapus logo lama jika ada
            $oldLogo = Setting::where('key', 'site_logo')->value('value');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

            // Upload logo baru
            $path = $request->file('site_logo')->store('settings', 'public');

            // Simpan path ke database
            Setting::updateOrCreate(['key' => 'site_logo'], ['value' => $path]);
        }

        // Cabinet Logo
        if ($request->hasFile('cabinet_logo')) {
            // Hapus logo lama jika ada
            $oldCabinetLogo = Setting::where('key', 'cabinet_logo')->value('value');
            if ($oldCabinetLogo && Storage::disk('public')->exists($oldCabinetLogo)) {
                Storage::disk('public')->delete($oldCabinetLogo);
            }

            // Upload logo baru
            $pathCabinet = $request->file('cabinet_logo')->store('settings', 'public');

            // Simpan path ke database
            Setting::updateOrCreate(['key' => 'cabinet_logo'], ['value' => $pathCabinet]);
        }

        // Chairman Photo
        if ($request->hasFile('chairman_photo')) {
            // Hapus foto lama jika ada
            $oldChairmanPhoto = Setting::where('key', 'chairman_photo')->value('value');
            if ($oldChairmanPhoto && Storage::disk('public')->exists($oldChairmanPhoto)) {
                Storage::disk('public')->delete($oldChairmanPhoto);
            }

            // Upload foto baru
            $pathChairman = $request->file('chairman_photo')->store('settings', 'public');

            // Simpan path ke database
            Setting::updateOrCreate(['key' => 'chairman_photo'], ['value' => $pathChairman]);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan website berhasil diperbarui!');
    }
}