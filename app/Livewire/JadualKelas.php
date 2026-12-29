<?php

namespace App\Livewire;

use App\Models\Jadual;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class JadualKelas extends Component
{
    public string $hariAktif = 'Semua';

    public string $sesiAktif = 'Semua';

    /**
     * Senarai hari untuk penapisan jadual.
     *
     * @return array<int, string>
     */
    #[Computed]
    public function senaraiHari(): array
    {
        return ['Semua', 'Isnin', 'Selasa', 'Rabu', 'Khamis', 'Sabtu', 'Ahad'];
    }

    /**
     * Senarai sesi untuk penapisan jadual.
     *
     * @return array<int, string>
     */
    #[Computed]
    public function senaraiSesi(): array
    {
        return ['Semua', 'Pagi', 'Petang', 'Malam'];
    }

    /**
     * Jadual kelas aktif dari pangkalan data mengikut hari dan sesi.
     *
     * @return Collection<int, Jadual>
     */
    #[Computed]
    public function jadualDitapis(): Collection
    {
        return Jadual::query()
            ->where('aktif', true)
            ->when($this->hariAktif !== 'Semua', function (Builder $query): void {
                $query->where('hari', $this->hariAktif);
            })
            ->when($this->sesiAktif !== 'Semua', function (Builder $query): void {
                $query->where('sesi', $this->sesiAktif);
            })
            ->orderBy('id')
            ->get();
    }

    public function setHari(string $hari): void
    {
        $this->hariAktif = $hari;
    }

    public function setSesi(string $sesi): void
    {
        $this->sesiAktif = $sesi;
    }

    public function render(): View
    {
        return view('livewire.jadual-kelas');
    }
}
