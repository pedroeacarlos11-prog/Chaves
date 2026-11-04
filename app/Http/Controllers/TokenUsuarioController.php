<?php

namespace App\Http\Controllers;

use App\Models\TokenUsuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TokenUsuarioController extends Controller
{
    // SALVAR TOKEN
    public function salvar_token(Request $request)
    {
        $request->validate([
            'usuario_id' => 'required|integer|exists:mysql_laravel.usuario,id',
            'valido_ate' => 'nullable|date|after:now',
        ]);

        try {
            $token = new TokenUsuario();

            $token->usuario_id = $request->usuario_id;
            $token->token = Hash::make(Str::random(60));
            $token->valido_ate = $request->valido_ate ?? now()->addDays(7);

            $token->save();

            return response()->json([
                'message' => 'Token cadastrado com sucesso!',
                'erro' => 'n',
                'token' => $token->token,
                'dados' => [
                    'id' => $token->id,
                    'usuario_id' => $token->usuario_id,
                    'valido_ate' => $token->valido_ate,
                ]
            ], 201);

        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Erro ao cadastrar token!',
                'erro' => 's',
                'msg_erro' => $th->getMessage()
            ], 500);
        }
    }

    // LISTAR TOKENS
    public function listar_tokens()
    {
        $tokens = TokenUsuario::select(
            'id',
            'usuario_id',
            'valido_ate',
            'created_at',
            'updated_at'
        )->get();

        return response()->json([
            'tokens' => $tokens,
            'erro' => 'n'
        ], 200);
    }

    // VER UM TOKEN
    public function ver_token(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:mysql_laravel.token_usuario,id',
        ]);

        $token = TokenUsuario::select(
            'id',
            'usuario_id',
            'valido_ate',
            'created_at',
            'updated_at'
        )->find($request->id);

        return response()->json([
            'token' => $token,
            'erro' => 'n'
        ], 200);
    }

    // ALTERAR TOKEN
    public function alterar_token(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:mysql_laravel.token_usuario,id',
            'valido_ate' => 'required|date|after:now',
        ]);

        try {
            $token = TokenUsuario::find($request->id);

            $token->valido_ate = $request->valido_ate;
            $token->save();

            return response()->json([
                'message' => 'Token alterado com sucesso!',
                'erro' => 'n'
            ], 200);

        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Erro ao alterar token!',
                'erro' => 's',
                'msg_erro' => $th->getMessage()
            ], 500);
        }
    }

    // DELETAR TOKEN
    public function deletar_token(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:mysql_laravel.token_usuario,id',
        ]);

        try {
            $token = TokenUsuario::find($request->id);
            $token->delete();

            return response()->json([
                'message' => 'Token deletado com sucesso!',
                'erro' => 'n'
            ], 200);

        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Erro ao deletar token!',
                'erro' => 's',
                'msg_erro' => $th->getMessage()
            ], 500);
        }
    }
}
