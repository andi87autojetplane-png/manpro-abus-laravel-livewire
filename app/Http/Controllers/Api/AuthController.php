<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
            'device_name' => 'required|string',
        ]);

        $user = User::where('email', $request->login)
            ->orWhere('username', $request->login)
            ->orWhere('phone_number', $request->login)
            ->first();

        // 1. Use a generic error to prevent User Enumeration attacks
        $genericAuthError = [
            'message' => 'Kredensial login tidak valid.'
        ];

        // 2. Return 401 Unauthorized instead of 404
        if (!$user) {
            return response()->json($genericAuthError, 401);
        }

        if (!$user->is_active) {
            return response()->json([
                'message' => 'Akun Anda nonaktif.'
            ], 403);
        }

        if ($user->isLocked()) {
            $minutesLeft = now()->diffInMinutes($user->locked_until) + 1;
            return response()->json([
                'message' => "Akun Anda terkunci sementara. Coba lagi dalam {$minutesLeft} menit."
            ], 429);
        }

        if (!Hash::check($request->password, $user->password)) {
            $user->increment('failed_login_attempts');

            // Refresh the model so the instance reflects the newly incremented value
            $user->refresh();

            if ($user->failed_login_attempts >= 3) {
                $user->update([
                    'locked_until' => now()->addMinutes(5),
                    'failed_login_attempts' => 0
                ]);

                return response()->json([
                    'message' => 'Password salah 3 kali. Akun terkunci selama 5 menit.'
                ], 429);
            }

            return response()->json(array_merge($genericAuthError, [
                'remaining_attempts' => 3 - $user->failed_login_attempts
            ]), 401);
        }

        // Reset attempts on successful login
        $user->update([
            'failed_login_attempts' => 0,
            'locked_until' => null,
        ]);

        $token = $user->createToken($request->device_name)->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'company' => $user->company?->nama_resmi,
                'roles' => $user->getRoleNames(),
            ]
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil'
        ], 200);
    }
}
