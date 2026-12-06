<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasUuids; // id tự sinh dạng UUID

    // 6 mã role của hệ thống, dùng hằng số để tránh gõ sai chuỗi
    public const CUSTOMER = 'customer';
    public const MANAGER = 'manager';
    public const KITCHEN = 'kitchen';
    public const INVENTORY = 'inventory';
    public const SHIPPER = 'shipper';
    public const ADMIN = 'admin';

    protected $fillable = ['code', 'name'];

    // 1 role có nhiều user
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
