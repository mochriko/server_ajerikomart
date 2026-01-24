<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffAuthController extends Controller
{
    /**
     * Login staff and return Sanctum token.
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $staff = Staff::where('username', $data['username'])->first();

        if (! $staff || ! Hash::check($data['password'], $staff->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Optional: revoke existing tokens for this staff
        $staff->tokens()->delete();

        $token = $staff->createToken('api-token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'staff' => $staff,
        ], 200);
    }

    /**
     * Logout staff (revoke current token).
     */
    public function logout(Request $request)
    {
        $user = $request->user();
        if ($user && $user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
        }

        return response()->json(['message' => 'Logged out'], 200);
    }
}
