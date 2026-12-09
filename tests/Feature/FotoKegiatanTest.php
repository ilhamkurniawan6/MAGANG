<?php

namespace Tests\Feature;

use App\Models\FotoKegiatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FotoKegiatanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DemoSeeder::class);

        config(['filesystems.disks.minio.endpoint' => null]);
        Storage::fake('public');
    }

    public function test_admin_can_upload_update_toggle_and_delete_foto_kegiatan(): void
    {
        $admin = User::where('email', 'admin@kadin-jogja.id')->first();
        $token = $admin->createToken('test-token')->plainTextToken;

        $file = UploadedFile::fake()->image('kegiatan.jpg', 1200, 800);

        $createRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->post('/api/admin/foto-kegiatan', [
                'judul' => 'Rapat Koordinasi UMKM',
                'keterangan' => 'Pertemuan rutin di kantor KADIN.',
                'urutan' => 1,
                'is_aktif' => '1',
                'foto' => $file,
            ]);

        $createRes->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'judul' => 'Rapat Koordinasi UMKM',
                    'urutan' => 1,
                    'is_aktif' => true,
                ],
            ]);

        $id = $createRes->json('data.id');
        $storedPath = $createRes->json('data.foto_path');
        Storage::disk('public')->assertExists($storedPath);

        // Toggle nonaktif
        $toggleRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->patchJson("/api/admin/foto-kegiatan/{$id}/toggle");

        $toggleRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'is_aktif' => false,
                ],
            ]);

        // Update dengan foto baru
        $newFile = UploadedFile::fake()->image('kegiatan-baru.png', 1200, 800);
        $updateRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->post("/api/admin/foto-kegiatan/{$id}", [
                '_method' => 'PUT',
                'judul' => 'Rapat Koordinasi Revisi',
                'keterangan' => 'Diperbarui.',
                'urutan' => 2,
                'is_aktif' => '1',
                'foto' => $newFile,
            ]);

        $updateRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'judul' => 'Rapat Koordinasi Revisi',
                    'urutan' => 2,
                    'is_aktif' => true,
                ],
            ]);

        $newStoredPath = $updateRes->json('data.foto_path');
        Storage::disk('public')->assertMissing($storedPath);
        Storage::disk('public')->assertExists($newStoredPath);

        // Hapus
        $deleteRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson("/api/admin/foto-kegiatan/{$id}");

        $deleteRes->assertStatus(200)->assertJson(['success' => true]);
        Storage::disk('public')->assertMissing($newStoredPath);
        $this->assertDatabaseMissing('foto_kegiatan', ['id' => $id]);
    }

    public function test_public_endpoint_returns_only_active_photos_in_order(): void
    {
        FotoKegiatan::create([
            'judul' => 'Foto Urutan 2',
            'foto_path' => 'kegiatan/dua.jpg',
            'urutan' => 2,
            'is_aktif' => true,
        ]);
        FotoKegiatan::create([
            'judul' => 'Foto Nonaktif',
            'foto_path' => 'kegiatan/off.jpg',
            'urutan' => 0,
            'is_aktif' => false,
        ]);
        FotoKegiatan::create([
            'judul' => 'Foto Urutan 1',
            'foto_path' => 'kegiatan/satu.jpg',
            'urutan' => 1,
            'is_aktif' => true,
        ]);

        $res = $this->getJson('/api/publik/foto-kegiatan');

        $res->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.judul', 'Foto Urutan 1')
            ->assertJsonPath('data.1.judul', 'Foto Urutan 2');
    }

    public function test_non_admin_cannot_manage_foto_kegiatan(): void
    {
        $umkm = User::where('email', 'umkm.batik@example.com')->first();
        $token = $umkm->createToken('test-token')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/admin/foto-kegiatan')
            ->assertStatus(403);
    }
}
