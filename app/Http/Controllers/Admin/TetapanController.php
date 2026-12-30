<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TetapanController extends Controller
{
    public function edit(): View
    {
        return view('admin.tetapan.edit', [
            'tetapan' => SiteSetting::allAsMap(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pusat' => ['required', 'string', 'max:150'],
            'nama_ringkas' => ['required', 'string', 'max:60'],
            'pengumuman_hero' => ['required', 'string', 'max:200'],
            'tajuk_hero' => ['required', 'string', 'max:200'],
            'subtajuk_hero' => ['required', 'string', 'max:500'],
            'alamat' => ['required', 'string', 'max:255'],
            'telefon' => ['required', 'string', 'max:40'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'emel' => ['required', 'email', 'max:120'],
            'waktu_operasi' => ['required', 'string', 'max:150'],
            'stat_pelajar' => ['required', 'string', 'max:20'],
            'stat_asatizah' => ['required', 'string', 'max:20'],
            'stat_kepuasan' => ['required', 'string', 'max:20'],
        ]);

        foreach ($validated as $kunci => $nilai) {
            SiteSetting::query()->updateOrCreate(
                ['kunci' => $kunci],
                ['nilai' => $nilai]
            );
        }

        return redirect()
            ->route('admin.tetapan.edit')
            ->with('berjaya', 'Tetapan profil & kandungan laman utama berjaya disimpan.');
    }
}
