<?php

namespace App\Http\Controllers;

use App\Models\TokenUsuario;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function cadastro_usuario_html(): View
    {
        return view('cadastro_usuario');
    }

    public function cadastrar_usuario(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:usuario,email'],
            'senha' => ['required', 'string', 'min:8', 'confirmed:confirmar_senha'],
            'confirmar_senha' => ['required', 'string'],
            'cpf' => ['required', 'string', 'max:14', 'unique:usuario,cpf'],
            'data_nascimento' => ['required', 'date'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $usuario = new Usuario;
        $usuario->nome = $validated['nome'];
        $usuario->email = $validated['email'];
        $usuario->senha = Hash::make($validated['senha']);
        $usuario->cpf = $validated['cpf'];
        $usuario->data_nascimento = $validated['data_nascimento'];

        if ($request->hasFile('imagem')) {
            $usuario->imagem = $request->file('imagem')->store('imagens/usuarios', 'public');
        }

        $usuario->save();

        return redirect()->route('login')->with('status', 'Cadastro realizado com sucesso. Faça login.');
    }

    public function salvar_usuario(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:usuario,email',
            'senha' => 'required|string',
            'cpf' => 'required|string|unique:usuario,cpf',
            'data_nascimento' => 'required|date',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        try {
            $usuario = new Usuario;
            $usuario->nome = $request->nome;
            $usuario->email = $request->email;
            $usuario->senha = Hash::make($request->senha);
            $usuario->cpf = $request->cpf;
            $usuario->data_nascimento = $request->data_nascimento;

            if ($request->hasFile('imagem')) {
                $usuario->imagem = $request->file('imagem')->store('imagens/usuarios', 'public');
            }

            $usuario->save();

            return response()->json([
                'message' => 'Usuário cadastrado com sucesso!',
                'erro' => 'n',
            ], 200);

        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Erro ao cadastrar usuário!',
                'erro' => 's',
                'msg_erro' => $th->getMessage(),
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
                'erro' => 'n',
            ], 200);
        }

        return response()->json([
            'message' => 'Usuário não encontrado!',
            'erro' => 's',
        ], 200);
    }

    public function listar_usuarios(Request $request)
    {
        $usuarios = Usuario::all();

        return response()->json([
            'usuarios' => $usuarios,
        ], 200);
    }

    public function listar_usuarios_simples(Request $request)
    {
        $usuarios = Usuario::select('nome', 'email')->get();

        return response()->json([
            'usuarios' => $usuarios,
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
                Rule::unique('usuario', 'email')->ignore($request->id),
            ],
            'senha' => 'required|string',
            'cpf' => [
                'required',
                'string',
                Rule::unique('usuario', 'cpf')->ignore($request->id),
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
                'erro' => 'n',
            ], 200);

        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Erro ao alterar usuário!',
                'erro' => 's',
                'msg_erro' => $th->getMessage(),
            ], 200);
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'senha' => ['required', 'string'],
        ]);

        $usuario = Usuario::where('email', '=', $request->email)->first();
        if ($usuario) {
            if (Hash::check($request->senha, $usuario->senha)) {
                $user_token = new TokenUsuario;
                $user_token->usuario_id = $usuario->id;
                $user_token->token = Hash::make($usuario->id.$usuario->email.now());
                $user_token->valido_ate = now()->addDays(7);
                $user_token->save();

                return response()->json(['message' => 'Login realizado com sucesso', 'erro' => 'n', 'token' => $user_token->token, 'usuario_id' => $usuario->id], 200);

            } else {
                return response()->json(['message' => 'Usuario ou senha não encontrado', 'erro' => 's'], 200);
            }

        } else {
            return response()->json(['message' => 'Email não encontrado', 'erro' => 's'], 200);
        }
    }

    public function logout(Request $request)
    {
        $request->validate([
            'usuario_id' => 'required|integer|exists:usuario,id',
            'token' => 'required|string',
        ]);
        $token = TokenUsuario::where('usuario_id', $request->usuario_id)
            ->where('token', $request->token)
            ->first();

        if ($token) {
            $token->delete();

            return response()->json(['message' => 'Logout realizado com sucesso', 'erro' => 'n'], 200);

        }

        return response()->json(['message' => 'Token não encontrado', 'erro' => 's'], 200);
    }

    public function deletar_usuario(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:usuario,id'],
        ]);

        $usuario = Usuario::query()->findOrFail($validated['id']);
        $imagem = $usuario->imagem;
        $usuario->delete();

        if ($imagem) {
            Storage::disk('public')->delete($imagem);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Usuário excluído com sucesso.',
                'erro' => 'n',
            ]);
        }

        return redirect()->route('admin.dashboard')->with('status', 'Usuário excluído com sucesso.');
    }
}
