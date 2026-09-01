<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_admin_user_list(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_normal_user_cannot_open_admin_user_list(): void
    {
        $user = $this->createUser('user', 'Normal Kullanıcı', 'normal@example.com', 'TR000000000000000000000001', '0000000001');

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_list_users(): void
    {
        $admin = $this->createUser('admin', 'Yönetici', 'admin@example.com', 'TR000000000000000000000002', '0000000002');
        $user = $this->createUser('user', 'Listelenen Kullanıcı', 'user@example.com', 'TR000000000000000000000003', '0000000003');

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee($admin->name)
            ->assertSee($user->name);
    }

    public function test_admin_user_edit_and_update_endpoints_do_not_exist(): void
    {
        $admin = $this->createUser('admin', 'Yönetici', 'admin@example.com', 'TR000000000000000000000004', '0000000004');
        $user = $this->createUser('user', 'Normal Kullanıcı', 'user@example.com', 'TR000000000000000000000005', '0000000005');

        $this->actingAs($admin)
            ->get("/admin/users/{$user->id}/edit")
            ->assertNotFound();

        $this->actingAs($admin)
            ->put("/admin/users/{$user->id}", [])
            ->assertNotFound();
    }

    private function createUser(string $role, string $name, string $email, string $iban, string $accountNo): User
    {
        return User::factory()->create([
            'name' => $name,
            'email' => $email,
            'iban' => $iban,
            'account_no' => $accountNo,
            'role' => $role,
        ]);
    }
}
