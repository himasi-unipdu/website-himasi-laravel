<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member; // Import Model Member
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

use App\Models\Period; // Import Model Period

class MemberController extends Controller
{
    public function index(Request $request)
    {
        // Ambil semua data member, urutkan berdasarkan 'order'
        $query = Member::with('period')->orderBy('order', 'asc');

        if ($request->has('period_id') && $request->period_id != '') {
            $query->where('period_id', $request->period_id);
        }

        $members = $query->get();
        $periods = Period::orderBy('start_date', 'desc')->get();

        // Kirim data ke view (yang akan kita buat nanti)
        return view('admin.members.index', compact('members', 'periods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $periods = Period::orderBy('start_date', 'desc')->get();
        return view('admin.members.create', compact('periods'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // A. Validasi Input (Wajib diisi apa aja?)
        $request->validate([
            'name' => 'required|string|max:255',
            'department' => 'required',
            'position' => 'required|string|max:255',
            'period_id' => 'nullable|exists:periods,id',
            'new_period' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:10240', // Max 10MB
        ]);

        // Cek jika ada input Periode Baru
        $periodId = $request->period_id;
        if ($request->filled('new_period')) {
            // Buat periode baru
            $period = Period::firstOrCreate(['name' => $request->new_period]);
            $periodId = $period->id;
        }

        // Pastikan Period ID ada (Entah dari dropdown atau baru)
        if (!$periodId) {
            return back()->withErrors(['period_id' => 'Periode harus dipilih atau dibuat baru.'])->withInput();
        }

        // B. Handle Upload Foto
        $photoPath = null;
        if ($request->hasFile('photo')) {
            // Simpan ke folder: storage/app/public/members
            $photoPath = $request->file('photo')->store('members', 'public');
        }

        // C. Simpan ke Database
        Member::create([
            'name' => $request->name,
            'department' => $request->department,
            'position' => $request->position,
            'period_id' => $periodId,
            'order' => $request->order ?? 0,
            'instagram_link' => $request->instagram_link,
            'photo' => $photoPath,
        ]);

        // D. Balik ke halaman index dengan pesan sukses
        return redirect()->route('admin.members.index')
            ->with('success', 'Data pengurus berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
        $periods = Period::orderBy('start_date', 'desc')->get();
        return view('admin.members.edit', compact('member', 'periods'));
    }

    // 4. Proses Update Data
    // 4. Proses Update Data
    public function update(Request $request, Member $member)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'period_id' => 'nullable|exists:periods,id',
            'new_period' => 'nullable|string|max:255',
            'photo' => 'nullable|image|max:2048', // Tidak wajib upload ulang
        ]);

        // Cek jika ada input Periode Baru
        $periodId = $request->period_id;
        if ($request->filled('new_period')) {
            // Buat periode baru
            $period = Period::firstOrCreate(['name' => $request->new_period]);
            $periodId = $period->id;
        }

        // Pastikan Period ID ada
        if (!$periodId) {
            return back()->withErrors(['period_id' => 'Periode harus dipilih atau dibuat baru.'])->withInput();
        }

        // Simpan data lama dulu untuk update
        $data = $request->only(['name', 'department', 'position', 'order', 'instagram_link', 'linkedin_link']);
        $data['period_id'] = $periodId;

        // Cek jika ada upload foto baru
        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada (biar server gak penuh)
            if ($member->photo && Storage::disk('public')->exists($member->photo)) {
                Storage::disk('public')->delete($member->photo);
            }
            // Simpan foto baru
            $data['photo'] = $request->file('photo')->store('members', 'public');
        }

        $member->update($data);

        return redirect()->route('admin.members.index')->with('success', 'Data berhasil diperbarui!');
    }

    // 5. Hapus Data
    public function destroy(Member $member)
    {
        // Hapus file foto dari penyimpanan
        if ($member->photo && Storage::disk('public')->exists($member->photo)) {
            Storage::disk('public')->delete($member->photo);
        }

        // Hapus data dari database
        $member->delete();

        return redirect()->route('admin.members.index')->with('success', 'Data pengurus dihapus!');
    }
}

