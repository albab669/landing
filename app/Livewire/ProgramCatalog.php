<?php

namespace App\Livewire;

use App\Support\QuranAcademyData;
use Illuminate\Contracts\View\View;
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
     * Program yang ditapis mengikut kategori, mod, dan kata kunci carian.
     *
     * @return array<int, array<string, mixed>>
     */
    #[Computed]
    public function programsDitapis(): array
    {
        $carian = mb_strtolower(trim($this->carian));

        return array_values(array_filter(
            QuranAcademyData::programs(),
            function (array $program) use ($carian): bool {
                if ($this->kategoriAktif !== 'Semua' && $program['kategori'] !== $this->kategoriAktif) {
                    return false;
                }

                if ($this->modAktif !== 'Semua' && ! in_array($this->modAktif, $program['mod'], true)) {
                    return false;
                }

                if ($carian !== '') {
                    $teks = mb_strtolower($program['nama'].' '.$program['ringkasan'].' '.$program['tahap']);

                    return str_contains($teks, $carian);
                }

                return true;
            }
        ));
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
