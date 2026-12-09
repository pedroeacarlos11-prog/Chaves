<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Emprestimo;
use App\Models\Funcionario;
use App\Models\LogEmprestimo;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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
            'senha' => ['sometimes', 'nullable', 'string', 'min:8'],
            'cpf' => ['sometimes', 'nullable', 'string', 'max:14'],
            'data_de_nascimento' => ['sometimes', 'nullable', 'date'],
            'usuario' => ['sometimes', 'nullable', 'integer', 'exists:usuario,id'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        if ($request->hasFile('imagem')) {
            $validated['imagem'] = $request->file('imagem')->store('imagens/funcionarios', 'public');
        }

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
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $imagemAnterior = $funcionario->imagem;

        if ($request->hasFile('imagem')) {
            $validated['imagem'] = $request->file('imagem')->store('imagens/funcionarios', 'public');
        } else {
            unset($validated['imagem']);
        }

        $funcionario->update($validated);

        if ($imagemAnterior && isset($validated['imagem'])) {
            Storage::disk('public')->delete($imagemAnterior);
        }

        return back()->with('status', 'Dados do funcionário atualizados com sucesso.');
    }

    public function destroy(Funcionario $funcionario): RedirectResponse
    {
        $emprestimos = $funcionario->emprestimos()->get(['id', 'status', 'imagem']);

        if ($emprestimos->contains(fn (Emprestimo $emprestimo): bool => in_array($emprestimo->status, ['Em andamento', 'Atrasado'], true))) {
            return back()->with('error', 'Finalize os empréstimos ativos antes de excluir este funcionário.');
        }

        $emprestimoIds = $emprestimos->modelKeys();
        $imagens = $emprestimos->pluck('imagem')->push($funcionario->imagem)->filter()->all();

        try {
            DB::transaction(function () use ($funcionario, $emprestimoIds): void {
                if ($emprestimoIds !== []) {
                    LogEmprestimo::query()->whereIn('emprestimo_id', $emprestimoIds)->delete();
                    Emprestimo::query()->whereIn('id', $emprestimoIds)->delete();
                }

                $funcionario->delete();
            });
        } catch (QueryException) {
            return back()->with('error', 'Não foi possível excluir este funcionário. Verifique os empréstimos vinculados.');
        }

        Storage::disk('public')->delete($imagens);

        return back()->with('status', 'Funcionário e histórico encerrado excluídos com sucesso.');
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
