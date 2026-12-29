<?php

namespace App\Livewire;

use App\Support\QuranAcademyData;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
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

    public string $programSlug = 'asas-iqra-kanak-kanak';

    public string $modPengajian = 'Bersemuka';

    public string $tahapBacaan = 'Asas / Iqra\'';

    public string $catatan = '';

    public bool $berjayaDihantar = false;

    public string $noRujukan = '';

    public string $namaProgramDisahkan = '';

    /**
     * Peraturan pengesahan borang pendaftaran.
     *
     * @return array<string, array<int, string>>
     */
    protected function rules(): array
    {
        $slugs = array_column(QuranAcademyData::programs(), 'slug');

        return [
            'namaPenuh' => ['required', 'string', 'min:3', 'max:120'],
            'noTelefon' => ['required', 'string', 'min:9', 'max:20'],
            'emel' => ['required', 'email', 'max:120'],
            'kategoriUmur' => ['required', 'string'],
            'programSlug' => ['required', 'in:'.implode(',', $slugs)],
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
        ];
    }

    /**
     * Senarai semua program untuk pilihan dropdown.
     *
     * @return array<int, array<string, mixed>>
     */
    #[Computed]
    public function senaraiProgram(): array
    {
        return QuranAcademyData::programs();
    }

    /**
     * Maklumat program yang sedang dipilih oleh pengguna.
     *
     * @return array<string, mixed>|null
     */
    #[Computed]
    public function programDipilih(): ?array
    {
        return QuranAcademyData::findProgram($this->programSlug);
    }

    #[On('program-selected')]
    public function pilihProgramDariKatalog(string $slug): void
    {
        $program = QuranAcademyData::findProgram($slug);

        if ($program !== null) {
            $this->programSlug = $slug;
            $this->berjayaDihantar = false;

            if (! in_array($this->modPengajian, $program['mod'], true)) {
                $this->modPengajian = $program['mod'][0];
            }
        }
    }

    public function hantarPendaftaran(): void
    {
        $validated = $this->validate();

        $program = QuranAcademyData::findProgram($validated['programSlug']);
        $rujukan = 'AQH-'.now()->format('Y').'-'.Str::upper(Str::random(5));

        $rekod = [
            'no_rujukan' => $rujukan,
            'nama_penuh' => $validated['namaPenuh'],
            'no_telefon' => $validated['noTelefon'],
            'emel' => $validated['emel'],
            'kategori_umur' => $validated['kategoriUmur'],
            'program_slug' => $validated['programSlug'],
            'program_nama' => $program['nama'] ?? $validated['programSlug'],
            'yuran_bulanan' => $program['yuran'] ?? 0,
            'mod_pengajian' => $validated['modPengajian'],
            'tahap_bacaan' => $validated['tahapBacaan'],
            'catatan' => $validated['catatan'],
            'dihantar_pada' => now()->toIso8601String(),
        ];

        $senaraiSediaAda = [];

        if (Storage::disk('local')->exists('pendaftaran.json')) {
            $decoded = json_decode((string) Storage::disk('local')->get('pendaftaran.json'), true);

            if (is_array($decoded)) {
                $senaraiSediaAda = $decoded;
            }
        }

        $senaraiSediaAda[] = $rekod;

        Storage::disk('local')->put(
            'pendaftaran.json',
            json_encode($senaraiSediaAda, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        $this->noRujukan = $rujukan;
        $this->namaProgramDisahkan = $rekod['program_nama'];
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
