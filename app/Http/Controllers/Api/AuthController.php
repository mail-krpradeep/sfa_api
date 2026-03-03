<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function login()
    {

        $rules = [
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required'],
        ];

        if ($error = secureRequestValidate(rules: $rules))
            return errorResponse($error);

        $user = User::where('email', secureRequest('email'))->first();
        if (!$user || !Hash::check(secureRequest('password'), $user->password)) {
            return errorResponse('Invalid credentials', [], 401);
        }

        $token = $user->createToken('api')->accessToken;

        return successResponse('Login successful', [
            'token' => $token,
            'user' => [
                'id' => (int) $user->id,
                'name' => (string) $user->name,
                'email' => (string) $user->email,
            ],
        ]);
    }

}
