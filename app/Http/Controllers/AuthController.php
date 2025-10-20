<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;
use App\Models\User;
use App\Models\Employee;
use App\Models\master_integraModel;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->only('email', 'password');

        // Buscar el usuario por email
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Crea el token personal (Sanctum)
        $token = $user->createToken('auth_token')->plainTextToken;

        // Usamos el mismo formato de tu función original
        return $this->respondWithToken($token, $user);
    }

    protected function respondWithToken($token, $user)
    {
       // $employee = Employee::with('warehouse')->findOrFail($user->employee_id);
       $employee = master_integraModel::all()->findOrFail($user->usuario);

        return response()->json([
            'access_token'   => $token,
            'logged_status'  => true,
            'bodega_id'   => $employee->bodega,
            'linea_id'    => $employee->id,
            'Vendedor'  => $employee->vendedor,
            'warehouse_name' => $employee->nivel_precio,
            'token_type'     => 'bearer',
            // Sanctum no tiene TTL nativo, pero puedes simularlo
            'expires_in'     => 60 * 60 * 24 * 7, // 7 días (en segundos)
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesión cerrada correctamente']);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json($request->user());
    }
}