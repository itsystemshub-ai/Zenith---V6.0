<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * Display the specified user profile.
     */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'email_verified_at' => $user->email_verified_at,
                'created_at' => $user->created_at,
                'roles' => $user->getRoleNames(),
            ]
        ]);
    }

    /**
     * Update the specified user profile.
     */
    public function update(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
            'current_password' => 'required_with:password',
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        // Verificar contraseña actual si se está cambiando algo sensible
        if ($request->has('password') || $request->has('email')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'errors' => ['current_password' => ['La contraseña actual es incorrecta']]
                ], 422);
            }
        }
        
        $updateData = $validator->validated();
        
        if (isset($updateData['password'])) {
            $updateData['password'] = Hash::make($updateData['password']);
            unset($updateData['current_password']);
            unset($updateData['password_confirmation']);
        }
        
        $user->update($updateData);
        
        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'Perfil actualizado exitosamente'
        ]);
    }
}
