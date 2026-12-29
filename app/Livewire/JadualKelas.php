<?php

namespace App\Livewire;

use App\Support\QuranAcademyData;
use Illuminate\Contracts\View\View;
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
     * Jadual kelas yang ditapis mengikut hari dan sesi.
     *
     * @return array<int, array<string, mixed>>
     */
    #[Computed]
    public function jadualDitapis(): array
    {
        return array_values(array_filter(
            QuranAcademyData::jadual(),
            function (array $slot): bool {
                if ($this->hariAktif !== 'Semua' && $slot['hari'] !== $this->hariAktif) {
                    return false;
                }

                if ($this->sesiAktif !== 'Semua' && $slot['sesi'] !== $this->sesiAktif) {
                    return false;
                }

                return true;
            }
        ));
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
