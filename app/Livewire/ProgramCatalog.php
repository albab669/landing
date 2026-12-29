<?php

namespace App\Livewire;

use App\Models\Program;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class ProgramCatalog extends Component
{
    public string $kategoriAktif = 'Semua';

    public string $modAktif = 'Semua';

    public string $carian = '';

    /**
     * Senarai kategori penapisan program.
     *
     * @return array<int, string>
     */
    #[Computed]
    public function senaraiKategori(): array
    {
        return ['Semua', 'Kanak-Kanak', 'Remaja', 'Dewasa', 'Talaqqi & Tahfiz'];
    }

    /**
     * Program aktif dari pangkalan data mengikut penapisan.
     *
     * @return Collection<int, Program>
     */
    #[Computed]
    public function programsDitapis(): Collection
    {
        $carian = trim($this->carian);

        return Program::query()
            ->where('aktif', true)
            ->when($this->kategoriAktif !== 'Semua', function (Builder $query): void {
                $query->where('kategori', $this->kategoriAktif);
            })
            ->when($this->modAktif !== 'Semua', function (Builder $query): void {
                $query->whereJsonContains('mod', $this->modAktif);
            })
            ->when($carian !== '', function (Builder $query) use ($carian): void {
                $query->where(function (Builder $subQuery) use ($carian): void {
                    $subQuery->where('nama', 'like', '%'.$carian.'%')
                        ->orWhere('ringkasan', 'like', '%'.$carian.'%')
                        ->orWhere('tahap', 'like', '%'.$carian.'%');
                });
            })
            ->orderBy('id')
            ->get();
    }

    public function setKategori(string $kategori): void
    {
        $this->kategoriAktif = $kategori;
    }

    public function setMod(string $mod): void
    {
        $this->modAktif = $mod;
    }

    public function resetPenapis(): void
    {
        $this->kategoriAktif = 'Semua';
        $this->modAktif = 'Semua';
        $this->carian = '';
    }

    public function pilihProgram(string $slug): void
    {
        $this->dispatch('program-selected', slug: $slug);
    }

    public function render(): View
    {
        return view('livewire.program-catalog');
    }
}
