<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, HasUuids;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_LOCKED = 'locked';

    // role_id và status KHÔNG có ở đây → người dùng không thể tự nâng quyền.
    protected $fillable = ['name', 'email', 'phone', 'password'];

    // Giá trị mặc định khi tạo mới (giống default trong migration)
    protected $attributes = ['status' => self::STATUS_ACTIVE];

    // Không bao giờ trả các cột này ra JSON
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', 
        ];
    }

    // Mỗi user thuộc 1 role
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function hasRole(string ...$codes): bool
    {
        return in_array($this->role->code, $codes, true);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    //2 hàm bắt buộc của JWTSubject (package jwt-auth)

    // Giá trị đưa vào claim "sub" của token → id user
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    // Thông tin thêm muốn nhét vào token
    public function getJWTCustomClaims(): array
    {
        return ['role' => $this->role->code];
    }
}
