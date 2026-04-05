<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Role;
use App\Models\UserBalance;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends BaseController
{
    /**
     * Register a new user
     */
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|string|in:siswa,admin_kantin', // Can't register as super_admin
            'canteen_id' => 'nullable|integer|exists:canteens,id|required_if:role,admin_kantin|prohibited_unless:role,admin_kantin',
            'nisn' => 'nullable|string|regex:/^[0-9]{10}$/|unique:users,nisn|required_if:role,siswa|prohibited_unless:role,siswa',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        try {
            $role = Role::where('name', $request->role)->first();
            if (!$role) {
                return $this->sendError('Invalid role', [], 400);
            }

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => $role->id,
                'canteen_id' => $request->role === 'admin_kantin' ? (int) $request->canteen_id : null,
                'nisn' => $request->role === 'siswa' ? $request->nisn : null,
                'phone' => $request->phone,
                'address' => $request->address,
                'status' => 'active',
            ]);

            // Create user balance if siswa
            if ($request->role === 'siswa') {
                UserBalance::create([
                    'user_id' => $user->id,
                    'balance' => 0,
                ]);
            }

            /** @var mixed $auth */
            $auth = auth('api');
            $token = $auth->login($user);

            return $this->sendResponse([
                'user' => $user->load('role'),
                'token' => $token,
                'token_type' => 'bearer',
                'expires_in' => (int) config('jwt.ttl', 60) * 60,
            ], 'User registered successfully', 201);
        } catch (\Exception $e) {
            return $this->sendError('Registration failed', [$e->getMessage()], 500);
        }
    }

    /**
     * Login user
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        $credentials = $request->only(['email', 'password']);

        /** @var mixed $auth */
        $auth = auth('api');

        if (!$token = $auth->attempt($credentials)) {
            return $this->sendError('Invalid credentials', [], 401);
        }

        $user = Auth::guard('api')->user();
        /** @var User|null $user */
        if ($user) {
            $user->update(['last_login' => now()]);
        }

        return $this->sendResponse([
            'user' => $user?->load('role'),
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => (int) config('jwt.ttl', 60) * 60,
        ], 'User login successful');
    }

    /**
     * Get authenticated user
     */
    public function me(): JsonResponse
    {
        if (!Auth::guard('api')->check()) {
            return $this->sendError('Unauthorized', [], 401);
        }

        $user = Auth::guard('api')->user();
        /** @var User|null $user */
        if (!$user) {
            return $this->sendError('Unauthorized', [], 401);
        }

        return $this->sendResponse($user->load(['role', 'balance', 'canteen']), 'Current user');
    }

    /**
     * Logout user
     */
    public function logout(): JsonResponse
    {
        /** @var mixed $auth */
        $auth = auth('api');
        $auth->logout();

        return $this->sendResponse(null, 'User logout successful');
    }

    /**
     * Refresh token
     */
    public function refresh(): JsonResponse
    {
        /** @var mixed $auth */
        $auth = auth('api');
        $token = $auth->refresh();

        return $this->sendResponse([
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => (int) config('jwt.ttl', 60) * 60,
        ], 'Token refreshed successfully');
    }
}
