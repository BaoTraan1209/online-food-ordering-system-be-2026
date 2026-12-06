<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRoleRequest;
use App\Http\Requests\UpdateUserStatusRequest;
use App\Http\Resources\UserResource;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

//DÀNH CHO ADMIN
class UserController extends Controller
{
    // GET /api/users?search=&role=&status=
    public function index(Request $request)
    {
        $users = User::with('role')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereLike('name', "%{$search}%")
                        ->orWhereLike('email', "%{$search}%")
                        ->orWhereLike('phone', "%{$search}%");
                });
            })
            ->when($request->role, fn ($query, $role) => $query->whereRelation('role', 'code', $role))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(15);

        return UserResource::collection($users);
    }

    // GET /api/users/{user} - lấy thông tin chi tiết của một người dùng theo ID
    public function show(User $user): UserResource
    {
        return new UserResource($user);
    }

    // POST /api/users – Admin tạo tài khoản nhân viên
    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = new User($request->validated());
        $user->role_id = Role::where('code', $request->role)->value('id');
        $user->save();

        return (new UserResource($user))->response()->setStatusCode(201);
    }

    // PUT /api/users/{user}/role => Admin thay đổi role của một tài khoản
    public function updateRole(UpdateUserRoleRequest $request, User $user)
    {
        if ($user->is(auth()->user())) {
            return response()->json(['message' => 'Không thể tự đổi quyền của chính mình.'], 422);
        }

        $user->role_id = Role::where('code', $request->role)->value('id');
        $user->save();

        return new UserResource($user->load('role'));
    }

    // PATCH /api/users/{user}/status => Admin khóa tài khoản
    public function updateStatus(UpdateUserStatusRequest $request, User $user)
    {
        if ($user->is(auth()->user())) {
            return response()->json(['message' => 'Không thể tự khóa tài khoản của mình.'], 422);
        }

        $user->status = $request->status;
        $user->save();

        return new UserResource($user);
    }
}
