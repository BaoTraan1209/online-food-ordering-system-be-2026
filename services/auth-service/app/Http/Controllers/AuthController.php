<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    // POST /api/auth/register
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = new User($request->validated());
        $user->role_id = Role::where('code', Role::CUSTOMER)->value('id'); // tự đăng ký luôn là khách hàng
        $user->save();
        $token = auth()->login($user); // tạo JWT cho user vừa đăng ký
        return $this->tokenResponse($token, $user, 201);
    }

    // POST /api/auth/login
    public function login(LoginRequest $request): JsonResponse
    {
        // attempt(): tìm user theo email, so mật khẩu, đúng thì trả về JWT
        $token = auth()->attempt($request->validated());
        if (! $token) {
            return response()->json(['message' => 'Email hoặc mật khẩu không đúng.'], 401);
        }

        $user = auth()->user();

        // Đúng mật khẩu nhưng tài khoản bị khóa → hủy token vừa tạo, không cho đăng nhập
        if (! $user->isActive()) {
            auth()->invalidate();
            return response()->json(['message' => 'Tài khoản đã bị khóa.'], 403);
        }

        return $this->tokenResponse($token, $user);
    }

    // POST /api/auth/logout
    public function logout(): JsonResponse
    {
        auth()->logout(); // đưa token hiện tại vào blacklist => vô hiệu hóa token hiện tại để người dùng không thể tiếp tục sử dụng token đó.
        return response()->json(['message' => 'Đăng xuất thành công.']);
    }

    // GET /api/auth/me
    public function me(): UserResource
    {
        return new UserResource(auth()->user());
    }

    // PUT /api/auth/profile (chỉ sửa name, phone)
    public function updateProfile(UpdateProfileRequest $request): UserResource
    {
        $user = auth()->user();
        $user->update($request->validated());
        return new UserResource($user);
    }

    // PUT /api/auth/password
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $user = auth()->user();
        $user->update(['password' => $request->password]);

        auth()->invalidate();             // hủy token cũ
        $token = auth()->login($user);    // cấp token mới

        return $this->tokenResponse($token, $user);
    }

    //BE trả dữ liệu về FE dưới dạng JSON 
    // => Frontend gửi yêu cầu → Backend xử lý → Backend gửi kết quả lại cho Frontend
    private function tokenResponse(string $token, User $user, int $status = 200): JsonResponse
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => auth()->factory()->getTTL() * 60, 
            'user' => new UserResource($user),
        ], $status);
    }
}
