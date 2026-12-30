<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Jadual;
use App\Models\Pendaftaran;
use App\Models\Pengajar;
use App\Models\Program;
use App\Models\Testimoni;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.overview', [
            'stats' => [
                'jumlah_pendaftaran' => Pendaftaran::query()->count(),
                'pendaftaran_baharu' => Pendaftaran::query()->where('status', 'baharu')->count(),
                'program_aktif' => Program::query()->where('aktif', true)->count(),
                'slot_jadual' => Jadual::query()->where('aktif', true)->count(),
                'pengajar_aktif' => Pengajar::query()->where('aktif', true)->count(),
                'testimoni_aktif' => Testimoni::query()->where('aktif', true)->count(),
                'faq_aktif' => Faq::query()->where('aktif', true)->count(),
            ],
            'pendaftaranTerkini' => Pendaftaran::query()
                ->with('program')
                ->latest()
                ->limit(5)
                ->get(),
            'jadualRingkas' => Jadual::query()
                ->where('aktif', true)
                ->orderBy('id')
                ->limit(5)
                ->get(),
        ]);
    }
}
