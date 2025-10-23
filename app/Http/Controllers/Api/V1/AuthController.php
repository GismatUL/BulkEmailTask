<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'code'    => 'VALIDATION_ERROR',
                'message' => 'Invalid credentials.',
                'errors'  => ['email' => ['The provided credentials are incorrect.']],
            ], 422);
        }

        // Optional: restrict abilities, default to all
        $abilities = $request->input('abilities', ['*']);
        $tokenName = $request->input('device_name', 'postman');

        $plainTextToken = $user->createToken($tokenName, $abilities)->plainTextToken;

        return response()->json([
            'token' => $plainTextToken,
            'type'  => 'Bearer',
            'user'  => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
        ]);
    }
}
