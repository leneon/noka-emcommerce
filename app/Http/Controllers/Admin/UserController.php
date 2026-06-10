<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return response()->json(['users' => User::with('role')->latest()->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name'     => 'required|string|min:2',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|string|min:8',
            'role_id'       => 'nullable|exists:roles,id',
            'worker_status' => 'in:ACTIVE,PAUSE,INACTIVE,TIME_OFF',
        ]);
        $data['password'] = bcrypt($data['password']);
        return response()->json(['user' => User::create($data)->load('role')], 201);
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validate([
            'full_name'     => 'sometimes|string|min:2',
            'role_id'       => 'nullable|exists:roles,id',
            'worker_status' => 'sometimes|in:ACTIVE,PAUSE,INACTIVE,TIME_OFF',
            'password'      => 'sometimes|string|min:8',
        ]);
        if (isset($data['password'])) $data['password'] = bcrypt($data['password']);
        $user->update($data);
        return response()->json(['user' => $user->fresh()->load('role')]);
    }

    public function roles()
    {
        return response()->json(['roles' => Role::with('permissions')->get()]);
    }
}
