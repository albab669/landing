<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(Request $request): View
    {
        $editFaq = $request->filled('edit')
            ? Faq::query()->find($request->integer('edit'))
            : null;

        return view('admin.faqs.index', [
            'faqs' => Faq::query()->orderBy('susunan')->orderBy('id')->get(),
            'editFaq' => $editFaq,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Faq::query()->create($this->validateFaq($request));

        return redirect()
            ->route('admin.faqs.index')
            ->with('berjaya', 'Soalan lazim (FAQ) baharu berjaya ditambah.');
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $faq->update($this->validateFaq($request));

        return redirect()
            ->route('admin.faqs.index')
            ->with('berjaya', 'Soalan lazim (FAQ) berjaya dikemas kini.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()
            ->route('admin.faqs.index')
            ->with('berjaya', 'Soalan lazim (FAQ) telah dipadam.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFaq(Request $request): array
    {
        $validated = $request->validate([
            'soalan' => ['required', 'string', 'max:255'],
            'jawapan' => ['required', 'string', 'max:1500'],
            'susunan' => ['nullable', 'integer', 'min:0'],
        ]);

        return [
            'soalan' => $validated['soalan'],
            'jawapan' => $validated['jawapan'],
            'susunan' => (int) ($validated['susunan'] ?? 0),
            'aktif' => $request->boolean('aktif'),
        ];
    }
}
