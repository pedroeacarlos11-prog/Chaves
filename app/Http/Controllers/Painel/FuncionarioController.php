<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Funcionario;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FuncionarioController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('funcionario', 'email')],
            'cargo' => ['sometimes', 'nullable', 'string', 'max:255'],
            'senha' => ['required', 'string', 'min:8'],
            'cpf' => ['required', 'string', 'max:14'],
            'data_de_nascimento' => ['required', 'date'],
            'usuario' => ['required', 'integer', 'exists:usuario,id'],
        ]);

        Funcionario::create($validated);

        return back()->with('status', 'Funcionário cadastrado.');
    }

    public function update(Request $request, Funcionario $funcionario): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('funcionario', 'email')->ignore($funcionario->getKey()),
            ],
            'cargo' => ['sometimes', 'nullable', 'string', 'max:255'],
            'senha' => ['sometimes', 'nullable', 'string', 'min:8'],
            'cpf' => ['sometimes', 'nullable', 'string', 'max:14'],
            'data_de_nascimento' => ['sometimes', 'nullable', 'date'],
            'usuario' => ['sometimes', 'nullable', 'integer', 'exists:usuario,id'],
        ]);

        $funcionario->update($validated);

        return back()->with('status', 'Dados do funcionário atualizados.');
    }

    public function destroy(Funcionario $funcionario): RedirectResponse
    {
        if ($funcionario->emprestimos()->exists()) {
            return back()->with('error', 'Não é possível excluir um funcionário vinculado a empréstimos.');
        }

        try {
            $funcionario->delete();
        } catch (QueryException) {
            return back()->with('error', 'Não é possível excluir um funcionário vinculado a empréstimos.');
        }

        return back()->with('status', 'Funcionário removido.');
    }

    public function tabela_teste_html(): View
    {
        $dados = Funcionario::query()
            ->leftJoin('usuario', 'usuario.id', '=', 'funcionario.usuario')
            ->select([
                'funcionario.id as funcionario_id',
                'funcionario.nome as funcionario_nome',
                'funcionario.email as funcionario_email',
                'funcionario.imagem as funcionario_imagem',
                'funcionario.cargo',
                'funcionario.cpf as funcionario_cpf',
                'funcionario.data_de_nascimento',
                'usuario.id as usuario_id',
                'usuario.nome as usuario_nome',
                'usuario.email as usuario_email',
                'usuario.imagem as usuario_imagem',
                'usuario.cpf as usuario_cpf',
                'usuario.data_nascimento as usuario_data_nascimento',
            ])
            ->orderBy('funcionario.nome')
            ->get();

        return view('tabela_teste', ['dados' => $dados]);
    }
}
