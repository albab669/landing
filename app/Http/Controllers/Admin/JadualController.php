<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadual;
use App\Models\Program;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JadualController extends Controller
{
    public function index(Request $request): View
    {
        $editJadual = $request->filled('edit')
            ? Jadual::query()->find($request->integer('edit'))
            : null;

        return view('admin.jaduals.index', [
            'jaduals' => Jadual::query()->with('program')->orderBy('id')->get(),
            'programs' => Program::query()->orderBy('nama')->get(),
            'editJadual' => $editJadual,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Jadual::query()->create($this->validateJadual($request));

        return redirect()
            ->route('admin.jaduals.index')
            ->with('berjaya', 'Slot jadual kelas baharu berjaya ditambah.');
    }

    public function update(Request $request, Jadual $jadual): RedirectResponse
    {
        $jadual->update($this->validateJadual($request));

        return redirect()
            ->route('admin.jaduals.index')
            ->with('berjaya', 'Slot jadual kelas berjaya dikemas kini.');
    }

    public function destroy(Jadual $jadual): RedirectResponse
    {
        $jadual->delete();

        return redirect()
            ->route('admin.jaduals.index')
            ->with('berjaya', 'Slot jadual kelas telah dipadam.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateJadual(Request $request): array
    {
        $validated = $request->validate([
            'program_id' => ['nullable', 'exists:programs,id'],
            'hari' => ['required', 'in:Isnin,Selasa,Rabu,Khamis,Jumaat,Sabtu,Ahad'],
            'sesi' => ['required', 'in:Pagi,Petang,Malam'],
            'masa' => ['required', 'string', 'max:80'],
            'nama_kelas' => ['required', 'string', 'max:150'],
            'pengajar' => ['required', 'string', 'max:120'],
            'mod' => ['required', 'in:Bersemuka,Online'],
            'kekosongan' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        return [
            'program_id' => $validated['program_id'] ?: null,
            'hari' => $validated['hari'],
            'sesi' => $validated['sesi'],
            'masa' => $validated['masa'],
            'nama_kelas' => $validated['nama_kelas'],
            'pengajar' => $validated['pengajar'],
            'mod' => $validated['mod'],
            'kekosongan' => (int) $validated['kekosongan'],
            'aktif' => $request->boolean('aktif'),
        ];
    }
}
