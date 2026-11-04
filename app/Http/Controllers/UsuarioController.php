<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\TokenUsuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function salvar_usuario(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:usuario,email',
            'senha' => 'required|string',
            'cpf' => 'required|string|unique:usuario,cpf',
            'data_nascimento' => 'required|date',
        ]);

        try {
            $usuario = new Usuario;
            $usuario->nome = $request->nome;
            $usuario->email = $request->email;
            $usuario->senha = Hash::make($request->senha);
            $usuario->cpf = $request->cpf;
            $usuario->data_nascimento = $request->data_nascimento;
            $usuario->save();

            return response()->json([
                'message' => 'Usuário cadastrado com sucesso!',
                'erro' => 'n'
            ], 200);

        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Erro ao cadastrar usuário!',
                'erro' => 's',
                'msg_erro' => $th->getMessage()
            ], 200);
        }
    }

    public function ver_usuario(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
        ]);

        $usuario = Usuario::find($request->id);

        if ($usuario) {
            return response()->json([
                'usuario' => $usuario,
                'erro' => 'n'
            ], 200);
        }

        return response()->json([
            'message' => 'Usuário não encontrado!',
            'erro' => 's'
        ], 200);
    }

    public function listar_usuarios(Request $request)
    {
        $usuarios = Usuario::all();

        return response()->json([
            'usuarios' => $usuarios
        ], 200);
    }

    public function listar_usuarios_simples(Request $request)
    {
        $usuarios = Usuario::select('nome', 'email')->get();

        return response()->json([
            'usuarios' => $usuarios
        ], 200);
    }

    public function alterar_usuario(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:usuario,id',
            'nome' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('usuario', 'email')->ignore($request->id)
            ],
            'senha' => 'required|string',
            'cpf' => [
                'required',
                'string',
                Rule::unique('usuario', 'cpf')->ignore($request->id)
            ],
            'data_nascimento' => 'required|date',
        ]);

        try {
            $usuario = Usuario::findOrFail($request->id);

            $usuario->nome = $request->nome;
            $usuario->email = $request->email;
            $usuario->senha = Hash::make($request->senha);
            $usuario->cpf = $request->cpf;
            $usuario->data_nascimento = $request->data_nascimento;

            $usuario->save();

            return response()->json([
                'message' => 'Usuário alterado com sucesso!',
                'erro' => 'n'
            ], 200);

        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Erro ao alterar usuário!',
                'erro' => 's',
                'msg_erro' => $th->getMessage()
            ], 200);
        }
    }
    public function login(Request $request){
            $request->validate([
                'email' => 'required|',
                'senha' => 'required|',
            ]);


            $usuario = Usuario::where('email','=', $request->email)->first();
            if($usuario){
                if(Hash::check($request->senha, $usuario->senha)){
                    $user_token = new TokenUsuario();
                    $user_token->usuario_id = $usuario->id;
                    $user_token->token = Hash::make($usuario->id . $usuario->email . now());
                    $user_token->valido_ate = now()->addDays(7);
                    $user_token->save();
                    return response()->json(['message' => 'Login realizado com sucesso' , 'erro' => 'n', 'token' => $user_token->token],200 );

                }else{
                return response()->json(['message' => 'Usuario ou senha não encontrado', 'erro' => 's'],200);
            }

            }else{
                return response()->json(['message' => 'Email não encontrado', 'erro' => 's'],200);
            }
        }

        public function logout(Request $request){
            $request->validate([
                'usuario_id' => 'required|integer|exists:usuario,id',
                'token' => 'required|string',
            ]);
    $token = TokenUsuario::where('usuario_id', $request->usuario_id)
        ->where('token', $request->token)
        ->first();

    if ($token) {$token->delete();

        return response()->json(['message' => 'Logout realizado com sucesso','erro' => 'n'], 200);

    }return response()->json(['message' => 'Token não encontrado','erro' => 's'], 200);
}


 
}