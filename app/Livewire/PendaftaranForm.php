<?php

namespace App\Livewire;

use App\Models\Pendaftaran;
use App\Models\Program;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class PendaftaranForm extends Component
{
    public string $namaPenuh = '';

    public string $noTelefon = '';

    public string $emel = '';

    public string $kategoriUmur = 'Kanak-Kanak (5 - 12 Tahun)';

    public string $programSlug = '';

    public string $modPengajian = 'Bersemuka';

    public string $tahapBacaan = 'Asas / Iqra\'';

    public string $catatan = '';

    public bool $berjayaDihantar = false;

    public string $noRujukan = '';

    public string $namaProgramDisahkan = '';

    public function mount(): void
    {
        $firstProgram = Program::query()
            ->where('aktif', true)
            ->orderBy('id')
            ->first();

        if ($firstProgram !== null) {
            $this->programSlug = $firstProgram->slug;
        }
    }

    /**
     * Peraturan pengesahan borang pendaftaran.
     *
     * @return array<string, array<int, string>>
     */
    protected function rules(): array
    {
        return [
            'namaPenuh' => ['required', 'string', 'min:3', 'max:120'],
            'noTelefon' => ['required', 'string', 'min:9', 'max:20'],
            'emel' => ['required', 'email', 'max:120'],
            'kategoriUmur' => ['required', 'string'],
            'programSlug' => ['required', 'exists:programs,slug'],
            'modPengajian' => ['required', 'in:Bersemuka,Online'],
            'tahapBacaan' => ['required', 'string'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Mesej ralat pengesahan dalam Bahasa Melayu.
     *
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'namaPenuh.required' => 'Sila masukkan nama penuh pelajar atau waris.',
            'namaPenuh.min' => 'Nama penuh mestilah sekurang-kurangnya 3 aksara.',
            'noTelefon.required' => 'Sila masukkan nombor telefon WhatsApp yang aktif.',
            'noTelefon.min' => 'Nombor telefon tidak sah.',
            'emel.required' => 'Sila masukkan alamat emel anda.',
            'emel.email' => 'Sila masukkan format alamat emel yang sah.',
            'programSlug.required' => 'Sila pilih program pengajian.',
            'programSlug.exists' => 'Program yang dipilih tidak ditemui.',
        ];
    }

    /**
     * Senarai semua program aktif untuk pilihan dropdown.
     *
     * @return Collection<int, Program>
     */
    #[Computed]
    public function senaraiProgram(): Collection
    {
        return Program::query()
            ->where('aktif', true)
            ->orderBy('id')
            ->get();
    }

    /**
     * Maklumat program yang sedang dipilih oleh pengguna.
     */
    #[Computed]
    public function programDipilih(): ?Program
    {
        if ($this->programSlug === '') {
            return null;
        }

        return Program::query()
            ->where('slug', $this->programSlug)
            ->first();
    }

    #[On('program-selected')]
    public function pilihProgramDariKatalog(string $slug): void
    {
        $program = Program::query()->where('slug', $slug)->first();

        if ($program !== null) {
            $this->programSlug = $program->slug;
            $this->berjayaDihantar = false;

            if (! in_array($this->modPengajian, $program->mod, true) && count($program->mod) > 0) {
                $this->modPengajian = $program->mod[0];
            }
        }
    }

    public function hantarPendaftaran(): void
    {
        $validated = $this->validate();

        $program = Program::query()
            ->where('slug', $validated['programSlug'])
            ->firstOrFail();

        $rujukan = 'AQH-'.now()->format('Y').'-'.Str::upper(Str::random(5));

        Pendaftaran::query()->create([
            'no_rujukan' => $rujukan,
            'program_id' => $program->id,
            'nama_penuh' => $validated['namaPenuh'],
            'no_telefon' => $validated['noTelefon'],
            'emel' => $validated['emel'],
            'kategori_umur' => $validated['kategoriUmur'],
            'mod_pengajian' => $validated['modPengajian'],
            'tahap_bacaan' => $validated['tahapBacaan'],
            'yuran_bulanan' => $program->yuran,
            'catatan' => $validated['catatan'] !== '' ? $validated['catatan'] : null,
            'status' => 'baharu',
        ]);

        $this->noRujukan = $rujukan;
        $this->namaProgramDisahkan = $program->nama;
        $this->berjayaDihantar = true;
    }

    public function daftarBaru(): void
    {
        $this->reset([
            'namaPenuh',
            'noTelefon',
            'emel',
            'catatan',
            'berjayaDihantar',
            'noRujukan',
            'namaProgramDisahkan',
        ]);
    }

    public function render(): View
    {
        return view('livewire.pendaftaran-form');
    }
}
