<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimoni;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TestimoniController extends Controller
{
    public function index(Request $request): View
    {
        $editTestimoni = $request->filled('edit')
            ? Testimoni::query()->find($request->integer('edit'))
            : null;

        return view('admin.testimonis.index', [
            'testimonis' => Testimoni::query()->latest()->get(),
            'editTestimoni' => $editTestimoni,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Testimoni::query()->create($this->validateTestimoni($request));

        return redirect()
            ->route('admin.testimonis.index')
            ->with('berjaya', 'Testimoni baharu berjaya ditambah.');
    }

    public function update(Request $request, Testimoni $testimoni): RedirectResponse
    {
        $testimoni->update($this->validateTestimoni($request));

        return redirect()
            ->route('admin.testimonis.index')
            ->with('berjaya', 'Testimoni berjaya dikemas kini.');
    }

    public function destroy(Testimoni $testimoni): RedirectResponse
    {
        $testimoni->delete();

        return redirect()
            ->route('admin.testimonis.index')
            ->with('berjaya', 'Testimoni telah dipadam.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateTestimoni(Request $request): array
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'peranan' => ['required', 'string', 'max:120'],
            'program' => ['required', 'string', 'max:120'],
            'ulasan' => ['required', 'string', 'max:1000'],
            'bintang' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        return [
            'nama' => $validated['nama'],
            'peranan' => $validated['peranan'],
            'program' => $validated['program'],
            'ulasan' => $validated['ulasan'],
            'bintang' => (int) $validated['bintang'],
            'aktif' => $request->boolean('aktif'),
        ];
    }
}
