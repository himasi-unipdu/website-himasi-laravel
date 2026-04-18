<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Aspiration;

class AspirationController extends Controller
{
    public function index()
    {
        $aspirations = Aspiration::latest()->paginate(10);
        return view('admin.aspirations.index', compact('aspirations'));
    }

    public function show($id)
    {
        $aspiration = Aspiration::findOrFail($id);

        if (!$aspiration->is_read) {
            $aspiration->update(['is_read' => true]);
        }

        return view('admin.aspirations.show', compact('aspiration'));
    }

    public function destroy($id)
    {
        $aspiration = Aspiration::findOrFail($id);
        $aspiration->delete();

        return redirect()->route('admin.aspirations.index')->with('success', 'Aspirasi berhasil dihapus.');
    }
}
