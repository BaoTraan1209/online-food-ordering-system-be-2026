<?php

namespace App\Http\Controllers;

use App\Models\Role;

class RoleController extends Controller
{
    // GET /api/roles
    public function index()
    {
        return response()->json([
            'data' => Role::orderBy('name')->get(['id', 'code', 'name']),
        ]);
    }
}
