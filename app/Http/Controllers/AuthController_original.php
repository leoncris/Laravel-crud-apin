<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['error' => 'Credenciales inválidas'], 401);
        }

        // Crear token con Sanctum
        $token = $user->createToken('API Token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

    // public function login32(Request $request): JsonResponse
    // {
    //     $credentials = $request->only('email', 'password');
    //     try {
    //         $credentials = request(['email', 'password']);

    //         if (!$token = auth()->attempt($credentials)) {
    //             return response()->json(['error' => 'Unauthorized'], 401);
    //         }
    //         return $this->respondWithToken($token);
    //     } catch (JWTException $e) {
    //         return response()->json(['error' => 'Could not create token'], 500);
    //     }
    // }

    // //instalar // tymon/jwt-auth
    //  protected function respondWithToken($token)
    // {
    //     $user = auth()->user();
    //     $employee = Employee::with('warehouse')->findOrFail($user->employee_id);

    //     return response()->json([
    //         'access_token' => $token,
    //         'logged_status' => true,
    //         'warehouse_id' => $employee->warehouse_id,
    //         'employee_id' => $employee->id,
    //         'employee_name' => $employee->name . ' ' . $employee->last_name,
    //         'warehouse_name' => $employee->warehouse->name,
    //         'token_type' => 'bearer',
    //         'expires_in' => auth()->factory()->getTTL() * 720
    //     ]);
    // }


    // Logout
    public function logout(Request $request)
    {
        // Revocar token actual
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesión cerrada correctamente']);
    }
}