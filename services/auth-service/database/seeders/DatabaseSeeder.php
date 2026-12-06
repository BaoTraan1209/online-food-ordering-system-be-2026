<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $phone = 900000001;
        foreach ([Role::ADMIN, Role::MANAGER, Role::KITCHEN, Role::INVENTORY, Role::SHIPPER, Role::CUSTOMER] as $code) {
            $user = User::firstOrNew(['email' => "{$code}@gmail.com"]);
            $user->fill([
                'name' => ucfirst($code),
                'phone' => '0'.$phone++,
                'password' => '123456',
            ]);
            $user->role_id = Role::where('code', $code)->value('id');
            $user->save();
        }
    }
}
