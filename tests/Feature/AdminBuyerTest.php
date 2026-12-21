<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\BuyerPasswordSetupNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminBuyerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DemoSeeder::class);
    }

    public function test_admin_can_create_buyer_and_buyer_can_set_password_from_email_link(): void
    {
        Notification::fake();

        $admin = User::where('email', 'admin@kadin-jogja.id')->firstOrFail();
        $adminToken = $admin->createToken('test-token')->plainTextToken;

        $response = $this->withToken($adminToken)->postJson('/api/admin/buyers', [
            'nama' => 'Buyer Baru',
            'email' => 'buyer.baru@example.com',
            'no_wa' => '081234567890',
            'password' => 'should-not-be-accepted',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama', 'Buyer Baru')
            ->assertJsonPath('data.email', 'buyer.baru@example.com')
            ->assertJsonPath('data.no_wa', '081234567890')
            ->assertJsonMissingPath('data.password')
            ->assertJsonMissingPath('data.token');

        $buyer = User::where('email', 'buyer.baru@example.com')->firstOrFail();
        $this->assertTrue($buyer->hasRole('buyer'));
        $this->assertSame('nonaktif', $buyer->status);
        $this->assertFalse(Hash::check('should-not-be-accepted', $buyer->password));

        $this->get('/admin/buyers')->assertOk()
            ->assertSee('Kelola Akun Buyer');
        $this->withToken($adminToken)->getJson('/api/admin/buyers')
            ->assertOk()
            ->assertJsonFragment(['email' => $buyer->email]);

        $setupToken = null;
        Notification::assertSentTo(
            $buyer,
            BuyerPasswordSetupNotification::class,
            function (BuyerPasswordSetupNotification $notification) use (&$setupToken, $buyer): bool {
                $setupToken = $notification->token;
                $mail = $notification->toMail($buyer);
                $mailContent = implode("\n", array_merge($mail->introLines, $mail->outroLines));

                return $setupToken !== ''
                    && str_contains($mail->actionUrl, '/buyer/set-password?')
                    && str_contains($mail->actionUrl, $setupToken)
                    && !str_contains($mailContent, 'should-not-be-accepted');
            }
        );

        $this->get(route('buyer.password.setup', [
            'token' => $setupToken,
            'email' => $buyer->email,
        ]))->assertOk()
            ->assertSee('Atur Password Buyer');

        $this->postJson('/api/login', [
            'email' => $buyer->email,
            'password' => 'should-not-be-accepted',
        ])->assertUnprocessable();

        $passwordResponse = $this->postJson('/api/buyer/set-password', [
            'email' => $buyer->email,
            'token' => $setupToken,
            'password' => 'secure-new-password',
            'password_confirmation' => 'secure-new-password',
        ]);

        $passwordResponse->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('users', [
            'id' => $buyer->id,
            'status' => 'aktif',
        ]);

        $loginResponse = $this->postJson('/api/login', [
            'email' => $buyer->email,
            'password' => 'secure-new-password',
        ]);

        $loginResponse->assertOk()
            ->assertJsonPath('user.role.nama_role', 'buyer');

        $this->postJson('/api/buyer/set-password', [
            'email' => $buyer->email,
            'token' => $setupToken,
            'password' => 'another-password',
            'password_confirmation' => 'another-password',
        ])->assertUnprocessable();
    }

    public function test_only_admin_can_create_buyer_and_buyer_self_registration_is_unavailable(): void
    {
        $this->postJson('/api/admin/buyers', [
            'nama' => 'Buyer',
            'email' => 'unauthorized@example.com',
        ])->assertUnauthorized();

        $umkm = User::where('email', 'umkm.batik@example.com')->firstOrFail();
        $umkmToken = $umkm->createToken('test-token')->plainTextToken;

        $this->withToken($umkmToken)->postJson('/api/admin/buyers', [
            'nama' => 'Buyer',
            'email' => 'unauthorized@example.com',
        ])->assertForbidden();

        $this->postJson('/api/register-buyer', [
            'nama' => 'Buyer Mandiri',
            'email' => 'self-service@example.com',
        ])->assertNotFound();

        $this->assertDatabaseMissing('users', [
            'email' => 'unauthorized@example.com',
        ]);
        $this->assertDatabaseMissing('users', [
            'email' => 'self-service@example.com',
        ]);
    }

    public function test_admin_buyer_creation_validates_fields_and_duplicate_email(): void
    {
        $admin = User::where('email', 'admin@kadin-jogja.id')->firstOrFail();
        $adminToken = $admin->createToken('test-token')->plainTextToken;

        $this->withToken($adminToken)->postJson('/api/admin/buyers', [
            'nama' => '',
            'email' => 'not-an-email',
            'no_wa' => str_repeat('1', 256),
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['nama', 'email', 'no_wa']);

        $this->withToken($adminToken)->postJson('/api/admin/buyers', [
            'nama' => 'Buyer Duplikat',
            'email' => 'buyer@partner.com',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }
}
