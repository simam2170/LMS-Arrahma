<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Pengumuman;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'siswa'      => Siswa::count(),
            'guru'       => Guru::count(),
            'rombel'     => Kelas::count(),
            'pengumuman' => Pengumuman::where('status', 'Terbit')->count(),
        ];

        $pengumumanTerbaru = Pengumuman::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'pengumumanTerbaru'));
    }
}
