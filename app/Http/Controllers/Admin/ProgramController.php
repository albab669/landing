<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProgramController extends Controller
{
    public function index(Request $request): View
    {
        $editProgram = $request->filled('edit')
            ? Program::query()->find($request->integer('edit'))
            : null;

        return view('admin.programs.index', [
            'programs' => Program::query()->orderBy('id')->get(),
            'editProgram' => $editProgram,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProgram($request);

        $baseSlug = Str::slug($data['nama']);
        $slug = $baseSlug;
        $counter = 1;

        while (Program::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        $data['slug'] = $slug;

        Program::query()->create($data);

        return redirect()
            ->route('admin.programs.index')
            ->with('berjaya', 'Program pengajian baharu berjaya ditambah.');
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $data = $this->validateProgram($request);

        $program->update($data);

        return redirect()
            ->route('admin.programs.index')
            ->with('berjaya', "Program \"{$program->nama}\" berjaya dikemas kini.");
    }

    public function destroy(Program $program): RedirectResponse
    {
        $nama = $program->nama;
        $program->delete();

        return redirect()
            ->route('admin.programs.index')
            ->with('berjaya', "Program \"{$nama}\" telah dipadam.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProgram(Request $request): array
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'in:Kanak-Kanak,Remaja,Dewasa,Talaqqi & Tahfiz'],
            'tahap' => ['required', 'string', 'max:100'],
            'mod' => ['required', 'array', 'min:1'],
            'mod.*' => ['in:Bersemuka,Online'],
            'yuran' => ['required', 'integer', 'min:0'],
            'kekerapan' => ['required', 'string', 'max:80'],
            'tempoh' => ['required', 'string', 'max:80'],
            'ikon' => ['nullable', 'string', 'max:60'],
            'ringkasan' => ['required', 'string', 'max:600'],
            'sorotan_teks' => ['required', 'string', 'max:1000'],
        ]);

        $sorotan = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $validated['sorotan_teks']) ?: [])
        ));

        return [
            'nama' => $validated['nama'],
            'kategori' => $validated['kategori'],
            'tahap' => $validated['tahap'],
            'mod' => array_values($validated['mod']),
            'yuran' => (int) $validated['yuran'],
            'kekerapan' => $validated['kekerapan'],
            'tempoh' => $validated['tempoh'],
            'ikon' => $validated['ikon'] ?: 'bi-book-half',
            'ringkasan' => $validated['ringkasan'],
            'sorotan' => $sorotan,
            'popular' => $request->boolean('popular'),
            'aktif' => $request->boolean('aktif'),
        ];
    }
}
