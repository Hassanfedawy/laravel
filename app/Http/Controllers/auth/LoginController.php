<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Helpers\ApiResponse;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!$token = JWTAuth::attempt($credentials)) {
            return ApiResponse::error('Invalid credentials', 401);
        }

        $user = Auth::user();

         return ApiResponse::success([
        'access_token' => $token,
        'user' => [
            'id'          => $user->id,
            'name'        => $user->name,
            'email'       => $user->email,
            'mobile'      => $user->mobile,
            'national_id' => $user->national_id,
            'birth_date'  => $user->birth_date,
            'created_at'  => $user->created_at,
        ],
    ], 'Login successfully');
}

   public function logout(Request $request)
{
    try {
        if (!$token = JWTAuth::getToken()) {
            return ApiResponse::error('Token not provided', 400);
        }

        JWTAuth::invalidate($token);

        return ApiResponse::success(null, 'Logged out successfully');
    } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
        return ApiResponse::error('Invalid token', 401);
    } catch (\Exception $e) {
        return ApiResponse::error('Logout failed', 500, $e->getMessage());
    }
}


}
