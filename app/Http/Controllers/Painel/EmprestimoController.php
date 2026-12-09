<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Emprestimo;
use App\Services\EmprestimoService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EmprestimoController extends Controller
{
    private const STATUSES = ['Em andamento', 'Devolvido', 'Atrasado'];

    public function store(Request $request, EmprestimoService $emprestimoService): RedirectResponse
    {
        $validated = $request->validate([
            'funcionario_id' => ['required', 'integer', 'exists:funcionario,id'],
            'chave_id' => ['required', 'integer', 'exists:chave,id'],
            'data_retirada' => ['required', 'date'],
            'hora_retirada' => ['required', 'date_format:H:i'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $arquivoImagem = $request->file('imagem');
        unset($validated['imagem']);

        $emprestimo = $emprestimoService->create($validated);

        if ($arquivoImagem) {
            $emprestimo->update([
                'imagem' => $arquivoImagem->store('imagens/emprestimos', 'public'),
            ]);
        }

        return back()->with('status', 'Empréstimo registrado.');
    }

    public function update(
        Request $request,
        Emprestimo $emprestimo,
        EmprestimoService $emprestimoService,
    ): RedirectResponse {
        $validated = $request->validate([
            'funcionario_id' => ['required', 'integer', 'exists:funcionario,id'],
            'chave_id' => ['required', 'integer', 'exists:chave,id'],
            'data_retirada' => ['required', 'date'],
            'hora_retirada' => ['required', 'date_format:H:i'],
            'data_devolucao' => ['nullable', 'date', 'required_if:status,Devolvido'],
            'hora_devolucao' => ['nullable', 'date_format:H:i', 'required_if:status,Devolvido'],
            'status' => ['required', 'string', Rule::in(self::STATUSES)],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $arquivoImagem = $request->file('imagem');
        $imagemAnterior = $emprestimo->imagem;
        unset($validated['imagem']);

        if ($validated['status'] === 'Devolvido' && (! $validated['data_devolucao'] || ! $validated['hora_devolucao'])) {
            throw ValidationException::withMessages([
                'data_devolucao' => 'Informe a data e o horário em que a chave foi devolvida.',
            ]);
        }

        $emprestimo = $emprestimoService->update($emprestimo, $validated);

        if ($arquivoImagem) {
            $emprestimo->update([
                'imagem' => $arquivoImagem->store('imagens/emprestimos', 'public'),
            ]);

            if ($imagemAnterior) {
                Storage::disk('public')->delete($imagemAnterior);
            }
        }

        return back()->with('status', 'Empréstimo atualizado com sucesso.');
    }

    public function destroy(Emprestimo $emprestimo, EmprestimoService $emprestimoService): RedirectResponse
    {
        $imagem = $emprestimo->imagem;

        try {
            $emprestimoService->delete($emprestimo);
        } catch (QueryException) {
            return back()->with('error', 'Não foi possível excluir este empréstimo.');
        }

        if ($imagem) {
            Storage::disk('public')->delete($imagem);
        }

        return back()->with('status', 'Empréstimo e histórico excluídos com sucesso.');
    }
}
