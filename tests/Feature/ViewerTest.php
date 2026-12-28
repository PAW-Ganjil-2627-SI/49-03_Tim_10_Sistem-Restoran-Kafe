<?php

namespace Tests\Feature;

use App\Models\Meja;
use App\Models\Menu;
use App\Models\Staff;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewerTest extends TestCase
{
    use RefreshDatabase;

    private function sampleData(): void
    {
        Menu::create(['nama' => 'Soto', 'kategori' => 'Makanan', 'harga' => 15000,
            'alergen' => 'Telur', 'halal' => 'Ya', 'deskripsi' => 'Kuah bening']);
        Meja::create(['nomor_meja' => 'M-12', 'kapasitas' => 4, 'lokasi' => 'Indoor', 'status' => 'Tersedia']);
        Staff::create(['nama' => 'Rani Pribadi', 'pangkat' => 'Chef', 'telp' => '080000377',
            'daerah' => 'Kota Rahasia', 'shift' => 'Shift Malam', 'jam' => '19.00']);
        Supplier::create(['nama_supplier' => 'Toko Segar', 'jenis_pasokan' => 'Bahan Segar',
            'alamat' => 'Alamat Privat', 'no_telepon' => '080000378', 'keterangan' => 'Info Internal']);
    }

    public function test_user_can_log_in_and_read_four_modules(): void
    {
        $this->sampleData();
        $viewer = User::factory()->create(['role' => 'user']);
        $this->post('/login', ['email' => $viewer->email, 'password' => 'password', 'role' => 'admin'])
            ->assertRedirect('/');
        $this->assertAuthenticatedAs($viewer);
        $this->get('/')->assertOk()->assertSee('Sistem Informasi Restoran & Cafe', false)->assertDontSee('Hanya lihat')
            ->assertSee('Buku Menu')->assertSee('Master Meja & Area', false)->assertSee('Staff & Pegawai', false)->assertSee('Supplier Bahan Baku');
        $this->get('/menu')->assertSee('Soto')->assertSee('Rp 15.000')->assertSee('Telur');
        $this->get('/meja')->assertSee('M-12')->assertSee('Indoor')->assertSee('Tersedia');
        foreach (['menu', 'meja', 'staff', 'suppliers'] as $module) {
            $this->get('/'.$module)->assertOk()->assertSee('Kembali ke Dashboard')
                ->assertDontSee('Tambah ')->assertDontSee('Hapus')->assertDontSee('Edit');
            $this->getJson('/api/'.$module)->assertOk()->assertJsonCount(1, 'data');
        }
        $this->post('/logout')->assertRedirect('/login');
        $this->getJson('/api/staff')->assertUnauthorized();
    }

    public function test_user_and_admin_share_the_original_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $viewer = User::factory()->create(['role' => 'user']);
        $html = $this->actingAs($admin)->get('/')->assertOk()->getContent();
        $page = $this->actingAs($viewer)->get('/')->assertOk();
        $this->assertSame($html, $page->getContent());
        foreach (['menu', 'meja', 'staff', 'suppliers'] as $module) {
            $page->assertSee('href="/'.$module.'"', false);
        }
    }

    public function test_contact_and_work_details_are_omitted_from_html_and_json(): void
    {
        $this->sampleData();
        $this->actingAs(User::factory()->create(['role' => 'user']));
        $this->get('/staff')->assertSee('Rani')->assertSee('Chef')->assertDontSee('Pribadi')
            ->assertDontSee('080000377')->assertDontSee('Kota Rahasia')->assertDontSee('Shift Malam')
            ->assertDontSee('19.00')->assertDontSee('Lihat Detail');
        $this->getJson('/api/staff')->assertExactJson(['data' => [['nama' => 'Rani', 'pangkat' => 'Chef']]]);
        $this->get('/suppliers?cari=Segar')->assertSee('Toko Segar')->assertSee('Bahan Segar')
            ->assertDontSee('Alamat Privat')->assertDontSee('Info Internal')->assertDontSee('080000378');
        $this->getJson('/api/suppliers')->assertExactJson(['data' => [[
            'nama_supplier' => 'Toko Segar', 'jenis_pasokan' => 'Bahan Segar',
        ]]]);
        $this->getJson('/api/suppliers?cari=lain')->assertExactJson(['data' => []]);
        $this->get('/staff/detail')->assertForbidden()->assertDontSee('Pribadi');
        $this->get('/suppliers/1')->assertForbidden()->assertDontSee('Alamat Privat');
    }

    public function test_user_cannot_write_even_with_direct_requests(): void
    {
        $this->sampleData();
        $this->actingAs(User::factory()->create(['role' => 'user']));
        foreach (['menu', 'meja', 'staff', 'suppliers'] as $module) {
            $this->post('/'.$module)->assertForbidden();
            $this->get('/'.$module.'/1/edit')->assertForbidden();
            $this->put('/'.$module.'/1')->assertForbidden();
            $this->patch('/'.$module.'/1')->assertForbidden();
            $this->delete('/'.$module.'/1')->assertForbidden();
            if ($module !== 'staff') {
                $this->get('/'.$module.'/create')->assertForbidden();
            }
            $this->assertDatabaseCount($module, 1);
        }
    }

    public function test_existing_roles_keep_operational_access(): void
    {
        $this->sampleData();
        foreach (['admin', 'manager', 'staff'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]));
            $this->get('/')->assertOk()->assertDontSee('Hanya lihat');
            $this->get('/staff/detail')->assertOk()->assertSee('Rani Pribadi')->assertSee('080000377');
            $this->get('/suppliers/1')->assertOk()->assertSee('Alamat Privat');
            $this->get('/suppliers/1/edit')->assertOk();
            $this->getJson('/api/staff')->assertJsonPath('data.0.telp', '080000377');
            $this->getJson('/api/suppliers')->assertJsonPath('data.0.no_telepon', '080000378');
        }
    }

    public function test_console_creates_only_user_and_never_replaces_existing_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->artisan('restoran:buat-user')->expectsQuestion('Nama User', 'Viewer')
            ->expectsQuestion('Email User', $admin->email)->assertExitCode(1);
        $this->assertSame('admin', $admin->fresh()->role);
        $this->assertSame($admin->password, $admin->fresh()->password);
        $password = bin2hex(random_bytes(12));
        $this->artisan('restoran:buat-user')->expectsQuestion('Nama User', 'Viewer')
            ->expectsQuestion('Email User', 'viewer@example.test')
            ->expectsQuestion('Password baru (minimal 12 karakter)', $password)
            ->expectsQuestion('Ulangi password', $password)->assertSuccessful();
        $this->assertDatabaseHas('users', ['email' => 'viewer@example.test', 'role' => 'user']);
        $this->post('/login', ['email' => 'viewer@example.test', 'password' => $password])->assertRedirect('/');
        $this->get('/')->assertOk()->assertSee('Pilih modul operasional');
    }
}
