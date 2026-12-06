<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Tạo user giả cho test:
 *   User::factory()->create()                      → customer
 *   User::factory()->role(Role::ADMIN)->create()   → admin
 *   User::factory()->locked()->create()            → tài khoản bị khóa
 *
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '09'.fake()->unique()->numerify('########'),
            'password' => 'password',
            'role_id' => fn () => Role::where('code', Role::CUSTOMER)->value('id'),
            'status' => User::STATUS_ACTIVE,
        ];
    }

    public function role(string $code): static
    {
        return $this->state(fn () => ['role_id' => Role::where('code', $code)->value('id')]);
    }

    public function locked(): static
    {
        return $this->state(fn () => ['status' => User::STATUS_LOCKED]);
    }
}
