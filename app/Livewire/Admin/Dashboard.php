<?php

namespace App\Livewire\Admin;

use App\Models\Jadual;
use App\Models\Pendaftaran;
use App\Models\Program;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Dashboard extends Component
{
    public string $carian = '';

    public string $statusAktif = 'semua';

    public string $mesejBerjaya = '';

    /**
     * Ringkasan statistik papan pemuka admin.
     *
     * @return array{jumlah_pendaftaran: int, pendaftaran_baharu: int, program_aktif: int, slot_jadual: int}
     */
    #[Computed]
    public function statistik(): array
    {
        return [
            'jumlah_pendaftaran' => Pendaftaran::query()->count(),
            'pendaftaran_baharu' => Pendaftaran::query()->where('status', 'baharu')->count(),
            'program_aktif' => Program::query()->where('aktif', true)->count(),
            'slot_jadual' => Jadual::query()->where('aktif', true)->count(),
        ];
    }

    /**
     * Senarai pendaftaran pelajar ditapis mengikut carian dan status.
     *
     * @return Collection<int, Pendaftaran>
     */
    #[Computed]
    public function senaraiPendaftaran(): Collection
    {
        $carian = trim($this->carian);

        return Pendaftaran::query()
            ->with('program')
            ->when($this->statusAktif !== 'semua', function (Builder $query): void {
                $query->where('status', $this->statusAktif);
            })
            ->when($carian !== '', function (Builder $query) use ($carian): void {
                $query->where(function (Builder $subQuery) use ($carian): void {
                    $subQuery->where('nama_penuh', 'like', '%'.$carian.'%')
                        ->orWhere('no_rujukan', 'like', '%'.$carian.'%')
                        ->orWhere('no_telefon', 'like', '%'.$carian.'%')
                        ->orWhere('emel', 'like', '%'.$carian.'%');
                });
            })
            ->latest()
            ->get();
    }

    public function setStatusFilter(string $status): void
    {
        $this->statusAktif = $status;
    }

    public function kemaskiniStatus(int $pendaftaranId, string $status): void
    {
        if (! in_array($status, ['baharu', 'dihubungi', 'disahkan', 'batal'], true)) {
            return;
        }

        $pendaftaran = Pendaftaran::query()->find($pendaftaranId);

        if ($pendaftaran !== null) {
            $pendaftaran->update(['status' => $status]);
            $this->mesejBerjaya = "Status rujukan {$pendaftaran->no_rujukan} dikemas kini kepada ".ucfirst($status).'.';
        }
    }

    public function padamPendaftaran(int $pendaftaranId): void
    {
        $pendaftaran = Pendaftaran::query()->find($pendaftaranId);

        if ($pendaftaran !== null) {
            $rujukan = $pendaftaran->no_rujukan;
            $pendaftaran->delete();
            $this->mesejBerjaya = "Rekod pendaftaran {$rujukan} telah dipadam.";
        }
    }

    public function render(): View
    {
        return view('livewire.admin.dashboard');
    }
}
