<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;

class InternalTest extends ApiTestCase
{
    public function test_verify_returns_user_and_role(): void
    {
        $user = User::factory()->role(Role::KITCHEN)->create();
        $token = $this->login($user);

        $this->api('GET', '/internal/verify', [], $token)
            ->assertOk()
            ->assertExactJson(['id' => $user->id, 'role' => 'kitchen']);
    }

    public function test_verify_rejects_bad_or_locked_token(): void
    {
        $this->api('GET', '/internal/verify', [], 'token-sai')->assertStatus(401);

        $user = User::factory()->create();
        $token = $this->login($user);
        // status không nằm trong $fillable nên phải gán trực tiếp (update([...]) sẽ bị bỏ qua)
        $user->status = User::STATUS_LOCKED;
        $user->save();

        $this->api('GET', '/internal/verify', [], $token)->assertStatus(403);
    }

    public function test_get_user_and_list_shippers(): void
    {
        $user = User::factory()->create();
        User::factory()->role(Role::SHIPPER)->count(2)->create();
        User::factory()->role(Role::SHIPPER)->locked()->create(); // bị khóa → không trả về

        $this->api('GET', "/internal/users/{$user->id}")->assertOk()->assertJsonPath('data.id', $user->id);
        $this->api('GET', '/internal/users?role=shipper')->assertOk()->assertJsonCount(2, 'data');
    }
}
