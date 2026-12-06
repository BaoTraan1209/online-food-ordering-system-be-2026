<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * Lớp cha cho các test API: tạo sẵn 6 role, có hàm gọi API kèm token.
 */
abstract class ApiTestCase extends TestCase
{
    use RefreshDatabase; // mỗi test chạy trên DB sạch

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    /** Gọi API giống client thật: mỗi lần gọi đọc lại token từ header */
    protected function api(string $method, string $uri, array $data = [], ?string $token = null): TestResponse
    {
        // Quên user/token của request trước (trong 1 test có thể gọi nhiều request với token khác nhau)
        $this->app['auth']->forgetGuards();
        $this->app->forgetScopedInstances();

        $headers = $token ? ['Authorization' => "Bearer {$token}"] : [];

        return $this->json($method, $uri, $data, $headers);
    }

    protected function login(User $user, string $password = 'password'): string
    {
        return $this->api('POST', '/api/auth/login', ['email' => $user->email, 'password' => $password])
            ->assertOk()
            ->json('access_token');
    }
}
