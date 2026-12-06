<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Bảng roles phải tạo TRƯỚC bảng users vì users.role_id là khóa ngoại trỏ tới roles.id
    // (tên file "create_roles..." đứng trước "create_users..." theo thứ tự chữ cái nên chạy trước)
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 20)->unique(); // customer, manager, kitchen, inventory, shipper, admin
            $table->string('name');               // Tên hiển thị: Khách hàng, Quản lý...
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
