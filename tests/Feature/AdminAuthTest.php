<?php

namespace Tests\Feature;

use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Login;
use App\Models\Pendaftaran;
use App\Models\Program;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_admin_login_when_accessing_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_login_page_renders_successfully(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Log Masuk Admin')
            ->assertSeeLivewire(Login::class);
    }

    public function test_admin_login_auto_creates_default_admin_if_users_table_is_empty(): void
    {
        User::query()->delete();

        $this->assertDatabaseCount(User::class, 0);

        $this->get(route('admin.login'))->assertOk();

        $this->assertDatabaseHas(User::class, [
            'email' => 'admin@alhidayahquran.my',
            'name' => 'Pentadbir Al-Hidayah',
        ]);
    }

    public function test_admin_cannot_login_with_invalid_credentials(): void
    {
        Livewire::test(Login::class)
            ->set('email', 'admin@alhidayahquran.my')
            ->set('password', 'kata-laluan-salah')
            ->call('logMasuk')
            ->assertHasErrors(['email']);

        $this->assertGuest();
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        Livewire::test(Login::class)
            ->set('email', 'admin@alhidayahquran.my')
            ->set('password', 'password123')
            ->call('logMasuk')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pengurusan Pendaftaran Pelajar')
            ->assertSeeLivewire(Dashboard::class);
    }

    public function test_admin_can_update_status_delete_registration_and_logout(): void
    {
        $admin = User::query()->where('email', 'admin@alhidayahquran.my')->firstOrFail();
        $program = Program::query()->firstOrFail();

        $pendaftaran = Pendaftaran::factory()->create([
            'program_id' => $program->id,
            'nama_penuh' => 'Siti Aminah',
            'status' => 'baharu',
        ]);

        $this->actingAs($admin);

        Livewire::test(Dashboard::class)
            ->assertSee('Siti Aminah')
            ->call('kemaskiniStatus', $pendaftaran->id, 'disahkan')
            ->assertSee('dikemas kini kepada Disahkan');

        $this->assertDatabaseHas(Pendaftaran::class, [
            'id' => $pendaftaran->id,
            'status' => 'disahkan',
        ]);

        Livewire::test(Dashboard::class)
            ->call('padamPendaftaran', $pendaftaran->id);

        $this->assertDatabaseMissing(Pendaftaran::class, [
            'id' => $pendaftaran->id,
        ]);

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }
}
