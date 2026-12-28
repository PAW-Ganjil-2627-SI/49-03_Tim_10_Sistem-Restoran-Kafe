<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RestaurantTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_menu_and_must_login_for_internal_modules(): void
    {
        foreach (['/', '/login', '/register', '/menu'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/api/menu')->assertExactJson(['data' => []]);
        foreach (['meja', 'staff', 'suppliers'] as $module) {
            $this->get("/$module")->assertRedirect('/login');
            $this->get("/api/$module")->assertUnauthorized()->assertJsonStructure(['message']);
        }
        foreach (['menu', 'meja', 'staff', 'suppliers'] as $module) {
            $this->post("/$module")->assertRedirect('/login');
        }
        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_registration_is_customer_only(): void
    {
        $this->post('/register', [
            'name' => 'Pelanggan', 'email' => 'customer@example.test', 'role' => 'admin',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/menu');
        $this->assertAuthenticated();
        $this->getJson('/api/user')->assertJsonPath('role', 'customer')->assertJsonMissingPath('password');
        foreach (['meja', 'staff', 'suppliers'] as $module) {
            $this->get("/$module")->assertForbidden();
            $this->getJson("/api/$module")->assertForbidden();
        }
        $this->post('/menu')->assertForbidden();
    }

    public function test_login_and_logout(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
        $this->getJson('/api/staff')->assertOk();
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->getJson('/api/staff')->assertUnauthorized();
    }

    public function test_internal_permissions_match_controls(): void
    {
        foreach (['staff', 'manager', 'user'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]));
            $this->get('/staff/detail')->assertStatus($role === 'user' ? 403 : 200);
            $this->get('/suppliers/create')->assertStatus($role === 'user' ? 403 : 200);
            $this->getJson('/api/meja')->assertOk();
            $this->post('/staff')->assertForbidden();
            $this->post('/menu')->assertForbidden();
            $this->delete('/meja/1')->assertForbidden();
            $this->get('/meja/create')->assertStatus($role === 'manager' ? 200 : 403);
        }
    }

    public function test_crud_and_api_share_the_same_records(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $fixtures = [
            'menu' => ['nama' => 'Soto', 'kategori' => 'Makanan', 'harga' => 15000,
                'alergen' => 'Telur', 'halal' => 'Ya', 'deskripsi' => 'Kuah bening'],
            'meja' => ['nomor_meja' => 'A01', 'kapasitas' => 4, 'lokasi' => 'Indoor', 'status' => 'Tersedia'],
            'staff' => ['nama' => 'Budi', 'pangkat' => 'Kasir', 'telp' => '080000000',
                'daerah' => 'Bandung', 'shift' => 'Pagi', 'jam' => '08.00'],
            'suppliers' => ['nama_supplier' => 'Toko Segar', 'jenis_pasokan' => 'Sayur',
                'alamat' => 'Bandung', 'no_telepon' => '080000000', 'keterangan' => 'Aktif'],
        ];
        foreach ($fixtures as $module => $row) {
            $path = "/$module";
            $this->get($module === 'staff' ? $path : "$path/create")->assertOk();
            $this->post($path, $row)->assertSessionHasNoErrors()->assertRedirect();
            $this->assertDatabaseHas($module, $row);
            $key = array_key_first($row);
            $api = $this->getJson("/api$path")->assertOk()->assertJsonCount(1, 'data')
                ->assertJsonPath("data.0.$key", $row[$key]);
            $id = $api->json('data.0.id');
            $this->get($module === 'staff' ? '/staff/detail' : $path)->assertOk()->assertSee($row[$key]);
            $this->get("$path/$id/edit")->assertOk();
            if ($module === 'suppliers') {
                $this->get("$path/$id")->assertOk();
                $this->getJson('/api/suppliers?cari=lain')->assertJsonCount(0, 'data');
            }
            $row[$key] .= '2';
            $this->put("$path/$id", $row)->assertSessionHasNoErrors()->assertRedirect();
            $this->getJson("/api$path")->assertJsonPath("data.0.$key", $row[$key]);
            $this->delete("$path/$id")->assertRedirect();
            $this->assertDatabaseMissing($module, ['id' => $id]);
            $this->getJson("/api$path")->assertExactJson(['data' => []]);
        }
    }
}
