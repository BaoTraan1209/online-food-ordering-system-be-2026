<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            Role::CUSTOMER => 'Khách hàng',
            Role::MANAGER => 'Quản lý',
            Role::KITCHEN => 'Bếp',
            Role::INVENTORY => 'Kho',
            Role::SHIPPER => 'Giao hàng',
            Role::ADMIN => 'Quản trị viên',
        ];

        foreach ($roles as $code => $name) {
            Role::updateOrCreate(['code' => $code], ['name' => $name]);
        }
    }
}
