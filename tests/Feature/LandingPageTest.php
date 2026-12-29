<?php

namespace Tests\Feature;

use App\Livewire\JadualKelas;
use App\Livewire\PendaftaranForm;
use App\Livewire\ProgramCatalog;
use App\Models\Pendaftaran;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_landing_page_renders_successfully_with_livewire_components(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Pusat Pengajian Al-Quran')
            ->assertSee('Bimbingan Al-Quran')
            ->assertSeeLivewire(ProgramCatalog::class)
            ->assertSeeLivewire(JadualKelas::class)
            ->assertSeeLivewire(PendaftaranForm::class);
    }

    public function test_program_catalog_can_filter_and_select_program(): void
    {
        Livewire::test(ProgramCatalog::class)
            ->assertSee('Kelas Asas Iqra')
            ->call('setKategori', 'Dewasa')
            ->assertSee('Kelas Mengaji Dewasa Dari Asas')
            ->assertDontSee('Program Tahsin & Tajwid Remaja')
            ->call('setKategori', 'Semua')
            ->set('carian', 'Tahfiz')
            ->assertSee('Kelas Tahfiz Hujung Minggu')
            ->call('pilihProgram', 'mengaji-dewasa-asas')
            ->assertDispatched('program-selected', slug: 'mengaji-dewasa-asas');
    }

    public function test_jadual_kelas_can_filter_by_day_and_session(): void
    {
        Livewire::test(JadualKelas::class)
            ->call('setHari', 'Sabtu')
            ->assertSee('Kelas Tahfiz Hujung Minggu')
            ->assertDontSee('Ustaz Ahmad Farhan')
            ->call('setSesi', 'Malam')
            ->assertSee('Tiada kelas dijadualkan');
    }

    public function test_pendaftaran_form_validates_and_stores_registration_in_database(): void
    {
        Livewire::test(PendaftaranForm::class)
            ->dispatch('program-selected', slug: 'talaqqi-musyafahah-bersanad')
            ->assertSet('programSlug', 'talaqqi-musyafahah-bersanad')
            ->call('hantarPendaftaran')
            ->assertHasErrors(['namaPenuh', 'noTelefon', 'emel'])
            ->set('namaPenuh', 'Ahmad Syafiq Bin Abdullah')
            ->set('noTelefon', '012-3456789')
            ->set('emel', 'syafiq@example.com')
            ->set('kategoriUmur', 'Dewasa (18+ Tahun)')
            ->set('modPengajian', 'Online')
            ->set('tahapBacaan', 'Lancar (Talaqqi / Hafazan)')
            ->set('catatan', 'Pilih sesi malam')
            ->call('hantarPendaftaran')
            ->assertHasNoErrors()
            ->assertSet('berjayaDihantar', true)
            ->assertSee('Pendaftaran Berjaya Diterima!');

        $this->assertDatabaseHas(Pendaftaran::class, [
            'nama_penuh' => 'Ahmad Syafiq Bin Abdullah',
            'no_telefon' => '012-3456789',
            'emel' => 'syafiq@example.com',
            'mod_pengajian' => 'Online',
            'status' => 'baharu',
        ]);
    }
}
