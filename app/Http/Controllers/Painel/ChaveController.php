<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Chave;
use App\Models\Emprestimo;
use App\Models\LogEmprestimo;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ChaveController extends Controller
{
    private const STATUSES = ['Disponível', 'Emprestada', 'Indisponível'];

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome_chave' => ['required', 'string', 'max:100'],
            'localizacao' => ['sometimes', 'nullable', 'string', 'max:100'],
            'status' => ['required', 'string', Rule::in(self::STATUSES)],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        if ($request->hasFile('imagem')) {
            $validated['imagem'] = $request->file('imagem')->store('imagens/chaves', 'public');
        }

        Chave::create($validated);

        return back()->with('status', 'Chave cadastrada.');
    }

    public function update(Request $request, Chave $chave): RedirectResponse
    {
        $validated = $request->validate([
            'nome_chave' => ['required', 'string', 'max:100'],
            'localizacao' => ['sometimes', 'nullable', 'string', 'max:100'],
            'status' => ['required', 'string', Rule::in(self::STATUSES)],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $imagemAnterior = $chave->imagem;

        if ($request->hasFile('imagem')) {
            $validated['imagem'] = $request->file('imagem')->store('imagens/chaves', 'public');
        } else {
            unset($validated['imagem']);
        }

        if (
            $validated['status'] !== 'Emprestada'
            && $chave->emprestimos()->whereIn('status', ['Em andamento', 'Atrasado'])->exists()
        ) {
            if (isset($validated['imagem']) && $validated['imagem'] !== $imagemAnterior) {
                Storage::disk('public')->delete($validated['imagem']);
            }

            return back()->with('error', 'Finalize o empréstimo antes de alterar a disponibilidade desta chave.');
        }

        $chave->update($validated);

        if ($imagemAnterior && isset($validated['imagem'])) {
            Storage::disk('public')->delete($imagemAnterior);
        }

        return back()->with('status', 'Dados da chave atualizados com sucesso.');
    }

    public function destroy(Chave $chave): RedirectResponse
    {
        if ($chave->emprestimos()->whereIn('status', ['Em andamento', 'Atrasado'])->exists()) {
            return back()->with('error', 'Finalize os empréstimos ativos antes de excluir esta chave.');
        }

        $emprestimos = $chave->emprestimos()->get(['id', 'imagem']);
        $emprestimoIds = $emprestimos->modelKeys();
        $imagens = $emprestimos->pluck('imagem')->push($chave->imagem)->filter()->all();

        try {
            DB::transaction(function () use ($chave, $emprestimoIds): void {
                if ($emprestimoIds !== []) {
                    LogEmprestimo::query()->whereIn('emprestimo_id', $emprestimoIds)->delete();
                    Emprestimo::query()->whereIn('id', $emprestimoIds)->delete();
                }

                $chave->delete();
            });
        } catch (QueryException) {
            return back()->with('error', 'Não foi possível excluir esta chave. Verifique os empréstimos vinculados.');
        }

        Storage::disk('public')->delete($imagens);

        return back()->with('status', 'Chave e histórico encerrado excluídos com sucesso.');
    }
}
