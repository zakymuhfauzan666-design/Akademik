<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // POST /api/v1/login -> tukar email + password dengan token
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'       => ['required', 'email'],
            'password'    => ['required', 'string'],
            'device_name' => ['required', 'string', 'max:100'],
        ], [
            'email.required'       => 'Email wajib diisi.',
            'email.email'          => 'Format email tidak valid.',
            'password.required'    => 'Password wajib diisi.',
            'device_name.required' => 'device_name wajib diisi, misalnya postman-laptop.',
        ]);

        $user = User::where('email', $data['email'])->first();

        // Message sama untuk email salah dan password salah: penyerang tidak tahu mana yang benar
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        // Yang disimpan di database hanya hash-nya; plainTextToken hanya terlihat sekali, di response ini
        $token = $user->createToken($data['device_name']);

        return response()->json([
            'token' => $token->plainTextToken,
            'type'  => 'Bearer',
            'user'  => $user->only(['id', 'name', 'email']),
        ], 201);
    }

    // GET /api/v1/me -> siapa pemilik token ini?
    public function me(Request $request)
    {
        return response()->json([
            'data' => $request->user()->only(['id', 'name', 'email']),
        ]);
    }

    // POST /api/v1/logout -> cabut token yang sedang dipakai (perangkat lain tetap login)
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil. Token tidak berlaku lagi.']);
    }
}