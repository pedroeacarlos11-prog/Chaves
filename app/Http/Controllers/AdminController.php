<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function salvar_admin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:admins,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        try {
            $admin = new Admin;
            $admin->name = $validated['name'];
            $admin->email = $validated['email'];
            $admin->password = Hash::make($validated['password']);
            $admin->save();

            return response()->json([
                'message' => 'Administrador cadastrado com sucesso!',
                'erro' => 'n',
            ], 201);
        } catch (\Throwable $exception) {
            return response()->json([
                'message' => 'Erro ao cadastrar administrador!',
                'erro' => 's',
                'msg_erro' => $exception->getMessage(),
            ], 500);
        }
    }
}
