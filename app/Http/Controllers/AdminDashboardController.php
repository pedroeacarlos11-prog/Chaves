<?php

namespace App\Http\Controllers;

use App\Models\Chave;
use App\Models\Emprestimo;
use App\Models\Funcionario;
use App\Models\LogEmprestimo;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'admin' => Auth::guard('admin')->user(),
            'statistics' => [
                'users' => Usuario::query()->count(),
                'employees' => Funcionario::query()->count(),
                'keys' => Chave::query()->count(),
                'loans' => Emprestimo::query()->count(),
                'loanLogs' => LogEmprestimo::query()->count(),
            ],
            'usuarios' => Usuario::query()
                ->orderBy('nome')
                ->get(['id', 'nome', 'email', 'cpf', 'data_nascimento', 'imagem', 'created_at']),
            'funcionarios' => Funcionario::query()
                ->orderBy('nome')
                ->get(['id', 'nome', 'email', 'cargo', 'cpf', 'data_de_nascimento', 'usuario', 'imagem']),
            'chaves' => Chave::query()->orderBy('nome_chave')->get(),
            'emprestimos' => Emprestimo::query()
                ->with(['funcionario:id,nome', 'chave:id,nome_chave'])
                ->orderByDesc('data_retirada')
                ->orderByDesc('id')
                ->get(),
            'logs' => LogEmprestimo::query()
                ->with('emprestimo:id,funcionario_id,chave_id')
                ->orderByDesc('data_hora')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function updateUsuario(Request $request, Usuario $usuario): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('usuario', 'email')->ignore($usuario->getKey())],
            'cpf' => ['required', 'string', 'max:14', Rule::unique('usuario', 'cpf')->ignore($usuario->getKey())],
            'data_nascimento' => ['required', 'date'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $previousImagePath = $usuario->imagem;

        if ($request->hasFile('imagem')) {
            $validated['imagem'] = $request->file('imagem')->store('imagens/usuarios', 'public');
        } else {
            unset($validated['imagem']);
        }

        $usuario->update($validated);

        if ($previousImagePath && isset($validated['imagem'])) {
            Storage::disk('public')->delete($previousImagePath);
        }

        return redirect()->route('admin.dashboard')->with('status', 'Dados do usuário atualizados com sucesso.');
    }
}
