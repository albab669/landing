<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajar;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PengajarController extends Controller
{
    public function index(Request $request): View
    {
        $editPengajar = $request->filled('edit')
            ? Pengajar::query()->find($request->integer('edit'))
            : null;

        return view('admin.pengajars.index', [
            'pengajars' => Pengajar::query()->orderBy('susunan')->orderBy('id')->get(),
            'editPengajar' => $editPengajar,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Pengajar::query()->create($this->validatePengajar($request));

        return redirect()
            ->route('admin.pengajars.index')
            ->with('berjaya', 'Profil tenaga pengajar berjaya ditambah.');
    }

    public function update(Request $request, Pengajar $pengajar): RedirectResponse
    {
        $pengajar->update($this->validatePengajar($request));

        return redirect()
            ->route('admin.pengajars.index')
            ->with('berjaya', "Profil {$pengajar->nama} berjaya dikemas kini.");
    }

    public function destroy(Pengajar $pengajar): RedirectResponse
    {
        $nama = $pengajar->nama;
        $pengajar->delete();

        return redirect()
            ->route('admin.pengajars.index')
            ->with('berjaya', "Profil {$nama} telah dipadam.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePengajar(Request $request): array
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'jawatan' => ['required', 'string', 'max:120'],
            'kelayakan' => ['required', 'string', 'max:200'],
            'pengalaman' => ['required', 'string', 'max:60'],
            'kepakaran' => ['required', 'string', 'max:200'],
            'inisial' => ['required', 'string', 'max:4'],
            'susunan' => ['nullable', 'integer', 'min:0'],
        ]);

        return [
            'nama' => $validated['nama'],
            'jawatan' => $validated['jawatan'],
            'kelayakan' => $validated['kelayakan'],
            'pengalaman' => $validated['pengalaman'],
            'kepakaran' => $validated['kepakaran'],
            'inisial' => strtoupper($validated['inisial']),
            'susunan' => (int) ($validated['susunan'] ?? 0),
            'aktif' => $request->boolean('aktif'),
        ];
    }
}
