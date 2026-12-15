<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AksesBukuTest extends TestCase
{
    use RefreshDatabase;

    private function akun(string $role): User
    {
        $user = User::create([
            'name' => 'Penguji',
            'email' => $role . '@example.test',
            'password' => Hash::make('LatihanWeb123!'),
        ]);

        $user->role = $role;
        $user->save();

        return $user;
    }

    public function test_tamu_dialihkan_ke_login(): void
    {
        $this->get('/buku')->assertRedirect('/login');
    }

    public function test_pembaca_melihat_daftar(): void
    {
        $this->actingAs($this->akun('pembaca'))
            ->get('/buku')
            ->assertOk();
    }

    public function test_pembaca_dilarang_membuka_form(): void
    {
        $this->actingAs($this->akun('pembaca'))
            ->get('/buku/create')
            ->assertForbidden();
    }

    public function test_admin_dapat_membuka_form(): void
    {
        $this->actingAs($this->akun('admin'))
            ->get('/buku/create')
            ->assertOk();
    }
	
	public function test_pembaca_dilarang_mengirim_post_buku(): void
{
    $this->actingAs($this->akun('pembaca'))
        ->post('/buku', [
            'kode' => 'BKTESTREADER',
            'judul' => 'Percobaan Pembaca',
            'kategori_id' => 1,
        ])
        ->assertForbidden();

    $this->assertDatabaseMissing('bukus', [
        'kode' => 'BKTESTREADER',
    ]);
}

public function test_logout_menghalangi_akses_katalog(): void
{
    $this->actingAs($this->akun('pembaca'))
        ->post('/logout');

    $this->get('/buku')->assertRedirect('/login');
}
}