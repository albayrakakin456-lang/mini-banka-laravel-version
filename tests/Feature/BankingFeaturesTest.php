<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BankingFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $this->post('/kayit', [
            'name' => 'Yeni Kullanıcı',
            'email' => 'yeni@example.com',
            'password' => 'secret123',
            'role' => 'admin',
            'balance' => 999999,
        ])->assertRedirect('/login');

        $this->assertDatabaseHas('users', [
            'name' => 'Yeni Kullanıcı',
            'email' => 'yeni@example.com',
            'role' => 'user',
            'balance' => 1000,
        ]);
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = $this->createUser('login@example.com', 'TR000000000000000000000011', '0000000011');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/panel');

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_auth_middleware_protects_private_pages(): void
    {
        foreach (['/panel', '/transfer', '/islemler', '/profil'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_authenticated_user_can_open_private_pages(): void
    {
        $user = $this->createUser('pages@example.com', 'TR000000000000000000000019', '0000000019');

        foreach (['/panel', '/transfer', '/islemler', '/profil'] as $url) {
            $this->actingAs($user)->get($url)->assertOk();
        }
    }

    public function test_user_can_transfer_money(): void
    {
        $sender = $this->createUser('sender@example.com', 'TR000000000000000000000012', '0000000012');
        $receiver = $this->createUser('receiver@example.com', 'TR000000000000000000000013', '0000000013');

        $this->actingAs($sender)
            ->post('/transfer', [
                'name' => $receiver->name,
                'iban' => $receiver->iban,
                'amount' => 100,
            ])
            ->assertRedirect('/panel');

        $this->assertDatabaseHas('transactions', [
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'amount' => 100,
        ]);
        $this->assertEquals(900, $sender->fresh()->balance);
        $this->assertEquals(1100, $receiver->fresh()->balance);
    }

    public function test_invalid_transfers_are_rejected(): void
    {
        $sender = $this->createUser('safe-sender@example.com', 'TR000000000000000000000017', '0000000017');
        $receiver = $this->createUser('safe-receiver@example.com', 'TR000000000000000000000018', '0000000018');

        $this->actingAs($sender)->post('/transfer', [
            'name' => $receiver->name,
            'iban' => $receiver->iban,
            'amount' => 0,
        ])->assertSessionHasErrors('amount');

        $this->actingAs($sender)->post('/transfer', [
            'name' => 'Olmayan Kullanıcı',
            'iban' => 'TR000000000000000000999999',
            'amount' => 10,
        ])->assertSessionHasErrors('iban');

        $this->actingAs($sender)->post('/transfer', [
            'name' => $sender->name,
            'iban' => $sender->iban,
            'amount' => 10,
        ])->assertSessionHasErrors('iban');

        $this->actingAs($sender)->post('/transfer', [
            'name' => $receiver->name,
            'iban' => $receiver->iban,
            'amount' => 5000,
        ])->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_transaction_history_can_be_filtered_by_date(): void
    {
        $sender = $this->createUser('history-sender@example.com', 'TR000000000000000000000014', '0000000014');
        $receiver = $this->createUser('history-receiver@example.com', 'TR000000000000000000000015', '0000000015');

        $oldTransaction = $this->createTransaction($sender, $receiver, 25, '2026-01-10 12:00:00');
        $newTransaction = $this->createTransaction($sender, $receiver, 75, '2026-02-10 12:00:00');

        $this->actingAs($sender)
            ->get('/islemler?start_date=2026-02-01&end_date=2026-02-28')
            ->assertOk()
            ->assertSee('75,00 TL')
            ->assertDontSee('25,00 TL');
    }

    public function test_user_can_upload_profile_image(): void
    {
        Storage::fake('public');

        Storage::disk('public')->put('profile_images/old.png', 'old-image');

        $user = User::factory()->create([
            'email' => 'profile@example.com',
            'iban' => 'TR000000000000000000000016',
            'account_no' => '0000000016',
            'profile_image' => 'profile_images/old.png',
        ]);
        $image = UploadedFile::fake()->createWithContent(
            'avatar.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='),
        );

        $this->actingAs($user)
            ->post('/profil', [
                'profile_image' => $image,
            ])
            ->assertRedirect('/profil');

        $imagePath = $user->fresh()->profile_image;

        $this->assertNotNull($imagePath);
        Storage::disk('public')->assertExists($imagePath);
        Storage::disk('public')->assertMissing('profile_images/old.png');
    }

    private function createUser(string $email, string $iban, string $accountNo): User
    {
        return User::factory()->create([
            'email' => $email,
            'iban' => $iban,
            'account_no' => $accountNo,
        ]);
    }

    private function createTransaction(User $sender, User $receiver, int $amount, string $createdAt): Transaction
    {
        $transaction = Transaction::create([
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'amount' => $amount,
        ]);

        $transaction->created_at = $createdAt;
        $transaction->save();

        return $transaction->fresh();
    }
}
