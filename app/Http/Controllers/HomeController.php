<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Post;
use App\Models\Hero;
use App\Models\Setting;
use App\Models\Period;

use App\Models\Album;

use App\Traits\WithHeroSlider;

class HomeController extends Controller
{
    use WithHeroSlider;

    private function getSettings()
    {
        return Setting::pluck('value', 'key')->toArray();
    }

    public function index()
    {
        // 1. Data Member (Pengurus)
        $members = Member::orderBy('order', 'asc')->take(4)->get();

        // 2. Data Berita
        $latest_posts = Post::with(['category', 'user'])
            ->where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        // 3. Data Hero Slider (BARU!)
        $sliders = $this->getHeroSliders();

        // 4. Data Album Galeri (BARU!)
        $latest_albums = Album::withCount('photos')->latest()->take(3)->get();

        $app_settings = $this->getSettings();

        // 5. Statistik Anggota per Divisi (Untuk Welcome Page)
        $active_period = Period::where('is_active', true)->first();
        if (!$active_period) {
            // Fallback: Periode terbaru jika tidak ada yang aktif
            $active_period = Period::orderBy('start_date', 'desc')->first();
        }

        $member_stats = [];
        if ($active_period) {
            $member_stats = Member::where('period_id', $active_period->id)
                ->selectRaw('department, count(*) as total')
                ->groupBy('department')
                ->pluck('total', 'department')
                ->toArray();
        }

        // 6. Kirim data ke view
        return view('welcome', compact('members', 'latest_posts', 'sliders', 'latest_albums', 'app_settings', 'active_period', 'member_stats'));
    }

    public function posts()
    {
        $posts = Post::with(['user', 'category'])
            ->where('status', 'published')
            ->latest()
            ->paginate(9);

        $app_settings = $this->getSettings();
        $sliders = $this->getHeroSliders('Berita', 'Kabar Terbaru dan Informasi Penting Seputar HIMASI');

        return view('posts.index', compact('posts', 'app_settings', 'sliders'));
    }

    public function show($slug)
    {
        // Cari berita berdasarkan slug
        $post = Post::with(['user', 'category'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $app_settings = $this->getSettings();

        return view('posts.show', compact('post', 'app_settings'));
    }

    public function members(Request $request)
    {
        $app_settings = $this->getSettings();

        // 1. Tentukan Periode yang akan ditampilkan
        $default_period_id = $app_settings['default_period_id'] ?? null;
        $current_period_id = $request->get('period_id', $default_period_id);

        // Jika tidak ada di request & setting, ambil periode aktif terbaru
        if (!$current_period_id) {
            $latest = Period::where('is_active', true)->orderBy('start_date', 'desc')->first();
            if (!$latest) {
                // Jika tidak ada yang aktif, ambil yang paling baru saja
                $latest = Period::orderBy('start_date', 'desc')->first();
            }
            $current_period_id = $latest ? $latest->id : null;
        }

        // 2. Ambil data member update query
        $query = Member::with('period')->orderBy('order', 'asc');

        if ($current_period_id) {
            $query->where('period_id', $current_period_id);
        }

        // Ambil hasil dan grupkan
        $grouped_members = $query->get()->groupBy('department');

        // 3. Ambil daftar semua periode untuk dropdown filter
        $all_periods = Period::orderBy('start_date', 'desc')->get();

        // 4. Update Hero Title dengan Nama Periode
        $current_period_name = date('Y');
        if ($current_period_id) {
            $period = Period::find($current_period_id);
            if ($period) {
                $current_period_name = $period->name;
            }
        }

        $sliders = $this->getHeroSliders('Anggota', 'Pengurus Himpunan Mahasiswa Sistem Informasi Periode ' . $current_period_name);

        return view('members.index', compact('grouped_members', 'app_settings', 'sliders', 'all_periods', 'current_period_id'));
    }

    public function about()
    {
        $app_settings = $this->getSettings();

        // Ambil 4 member utama untuk ditampilkan di halaman About (sama seperti sebelumnya di homepage)
        // Atau jika ingin menampilkan semua, bisa disesuaikan. Kita akan pakai sama seperti homepage dulu.
        $members = Member::orderBy('order', 'asc')->take(4)->get();
        $sliders = $this->getHeroSliders('Tentang Kami', 'Profil, Visi, Misi, dan Sejarah HIMASI');

        return view('about', compact('app_settings', 'members', 'sliders'));
    }

}