<?php

namespace Tests\Feature;

use App\Models\PeluangBisnis;
use App\Models\PeluangBisnisMinat;
use App\Models\KategoriProduk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPeluangBisnisTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DemoSeeder::class);
    }

    public function test_admin_can_create_update_and_delete_business_opportunity(): void
    {
        $admin = User::where('email', 'admin@kadin-jogja.id')->firstOrFail();
        $token = $admin->createToken('test-token')->plainTextToken;
        $kategori = KategoriProduk::firstOrFail();

        $createResponse = $this->withToken($token)->postJson('/api/admin/peluang-bisnis', [
            'kategori_produk_id' => $kategori->id,
            'judul' => 'Pengadaan Tas Anyaman',
            'deskripsi' => 'Dibutuhkan tas anyaman untuk kebutuhan perusahaan.',
            'kapasitas' => '100 unit per bulan',
            'target_volume' => '500 unit',
        ]);

        $createResponse->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.judul', 'Pengadaan Tas Anyaman')
            ->assertJsonPath('data.status', 'terbuka')
            ->assertJsonPath('data.created_by', $admin->id);

        $peluangId = $createResponse->json('data.id');
        $umkm = User::where('email', 'umkm.batik@example.com')->firstOrFail()->umkm;
        $minat = PeluangBisnisMinat::create([
            'peluang_bisnis_id' => $peluangId,
            'umkm_id' => $umkm->id,
            'catatan' => 'Kami siap memasok.',
        ]);

        $updateResponse = $this->withToken($token)->putJson("/api/admin/peluang-bisnis/{$peluangId}", [
            'kategori_produk_id' => $kategori->id,
            'judul' => 'Pengadaan Tas Anyaman Revisi',
            'deskripsi' => 'Diperbarui untuk kebutuhan baru.',
            'kapasitas' => '150 unit per bulan',
            'target_volume' => '750 unit',
            'status' => 'ditutup',
        ]);

        $updateResponse->assertOk()
            ->assertJsonPath('data.judul', 'Pengadaan Tas Anyaman Revisi')
            ->assertJsonPath('data.kapasitas', '150 unit per bulan')
            ->assertJsonPath('data.status', 'ditutup');

        $this->assertDatabaseHas('peluang_bisnis', [
            'id' => $peluangId,
            'created_by' => $admin->id,
            'judul' => 'Pengadaan Tas Anyaman Revisi',
        ]);

        $this->withToken($token)->deleteJson("/api/admin/peluang-bisnis/{$peluangId}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('peluang_bisnis', ['id' => $peluangId]);
        $this->assertDatabaseMissing('peluang_bisnis_minat', ['id' => $minat->id]);
    }

    public function test_admin_opportunity_endpoints_validate_input(): void
    {
        $admin = User::where('email', 'admin@kadin-jogja.id')->firstOrFail();
        $adminToken = $admin->createToken('test-token')->plainTextToken;

        $this->withToken($adminToken)->postJson('/api/admin/peluang-bisnis', [
            'kategori_produk_id' => 99999,
            'judul' => '',
            'deskripsi' => '',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['kategori_produk_id', 'judul', 'deskripsi']);

        $peluang = PeluangBisnis::firstOrFail();
        $this->withToken($adminToken)->putJson("/api/admin/peluang-bisnis/{$peluang->id}", [
            'kategori_produk_id' => $peluang->kategori_produk_id,
            'judul' => $peluang->judul,
            'deskripsi' => $peluang->deskripsi,
            'status' => 'invalid',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['status']);
    }

    public function test_admin_opportunity_endpoints_require_admin_role(): void
    {
        $this->postJson('/api/admin/peluang-bisnis', $this->validPayload())
            ->assertUnauthorized();

        $peluang = PeluangBisnis::firstOrFail();
        $buyer = User::where('email', 'buyer@partner.com')->firstOrFail();
        $buyerToken = $buyer->createToken('test-token')->plainTextToken;
        $this->withToken($buyerToken)->postJson('/api/admin/peluang-bisnis', $this->validPayload())
            ->assertForbidden();
        $this->withToken($buyerToken)->putJson("/api/admin/peluang-bisnis/{$peluang->id}", [
            'kategori_produk_id' => $peluang->kategori_produk_id,
            'judul' => 'Tidak boleh diubah',
            'deskripsi' => $peluang->deskripsi,
            'status' => 'terbuka',
        ])->assertForbidden();
        $this->withToken($buyerToken)->deleteJson("/api/admin/peluang-bisnis/{$peluang->id}")
            ->assertForbidden();
    }

    public function test_admin_opportunity_page_contains_create_and_edit_form(): void
    {
        $this->get('/admin/peluang-bisnis')
            ->assertOk()
            ->assertSee('Buat Peluang Bisnis')
            ->assertSee('Simpan Peluang');
    }

    private function validPayload(): array
    {
        return [
            'kategori_produk_id' => KategoriProduk::firstOrFail()->id,
            'judul' => 'Pengadaan Baru',
            'deskripsi' => 'Keterangan kebutuhan pengadaan.',
        ];
    }
}
