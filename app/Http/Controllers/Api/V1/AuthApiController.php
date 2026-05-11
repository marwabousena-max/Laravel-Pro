<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

class AuthApiController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'device_name' => ['nullable', 'string', 'max:255'],
        ]);

        if (!Auth::attempt([
            'email' => $data['email'],
            'password' => $data['password'],
        ])) {
            return response()->json([
                'message' => 'Invalid email or password.',
            ], 401);
        }

        /** @var User|null $user */
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'message' => 'User not found.',
            ], 404);
        }

        $abilities = $this->abilitiesForRole($user->role);

        $token = $user->createToken(
            $data['device_name'] ?? 'api-token',
            $abilities
        )->plainTextToken;

        return response()->json([
            'message' => 'Login successful.',
            'token' => $token,
            'token_type' => 'Bearer',
            'abilities' => $abilities,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ]);
    }

    public function me(Request $request)
    {
        /** @var User|null $user */
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $token = $user->currentAccessToken();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'abilities' => $token ? $token->abilities : [],
        ]);
    }

    public function logout(Request $request)
    {
        /** @var User|null $user */
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $token = $user->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }

    private function abilitiesForRole(string $role): array
    {
        if ($role === 'admin') {
            return [
                'admin',
                'user',
                'shelter',
                'pets:read',
                'pets:create',
                'pets:update',
                'pets:delete',
                'favorites:manage',
                'adoptions:create',
                'adoptions:manage',
                'medical-records:manage',
            ];
        }

        if ($role === 'shelter') {
            return [
                'shelter',
                'pets:read',
                'pets:create',
                'pets:update',
                'pets:delete',
                'medical-records:manage',
            ];
        }

        return [
            'user',
            'pets:read',
            'favorites:manage',
            'adoptions:create',
        ];
    }
}