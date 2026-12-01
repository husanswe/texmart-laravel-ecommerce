<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Services\CartService;


class AuthController extends Controller
{
    public function register(RegisterRequest $request, CartService $cartService) {
        $validatedData = $request->validated();

        $user = User::create([
            'name' => $validatedData['name'],
            'phone' => $validatedData['phone'],
            'password' => Hash::make($validatedData['password']) 
        ]);

        $cartToken = $request->header('X-Cart-Token');      // ← 2) read the guest cart token

        if ($cartToken) {                                    // ← 3) merge guest cart into the new account
            $cartService->mergeGuestCart($user, $cartToken);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => __("Foydalanuvchi muvaffaqiyatli ro'yxatdan o'tdi!"), 
            'user' => $user,
            'token' => $token
            ], 201);
    }


    public function login(LoginRequest $request, CartService $cartService) {
        $validatedData = $request->validated();

        $user = User::where('phone', $validatedData['phone'])->first();

        if (!$user || !Hash::check($validatedData['password'], $user->password)) {
            return response()->json([
                'message' => __("Telefon raqam yoki parol noto'g'ri.")
            ], 401);
        }

        $cartToken = $request->header('X-Cart-Token');

        if ($cartToken) {
            $cartService->mergeGuestCart($user, $cartToken);
        }


        $token = $user->createToken('auth_token')->plainTextToken;
        
        return response()->json([
            'message' => __("Tizimga muvafaqiyatli kirildi!"),
            'user' => $user,
            'token' => $token
        ]);
    }

    public function me(Request $request) {
        return response()->json([
            'user' => $request->user()
        ]);
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => __('Tizimdan muvafaqiyatli chiqib ketdingiz.')
        ], 200);
    }
}
