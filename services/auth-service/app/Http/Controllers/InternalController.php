<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;


//API cho các service khác gọi trong mạng Docker (không đi qua gateway)
class InternalController extends Controller
{
    // GET /internal/verify – Gateway gửi kèm token của client để hỏi "token này là ai?"
    public function verify()
    {
        $user = auth()->user();
        return response()->json([
            'id' => $user->id,
            'role' => $user->role->code,
        ]);
    }

    // GET /internal/users/{user} 
    public function showUser(User $user): UserResource
    {
        return new UserResource($user);
    }

    // GET /internal/users?role=shipper 
    public function users(Request $request)
    {
        $users = User::with('role')
            ->where('status', User::STATUS_ACTIVE)
            ->when($request->role, fn ($query, $role) => $query->whereRelation('role', 'code', $role))
            ->orderBy('name')
            ->get();
        return UserResource::collection($users);
    }
}
