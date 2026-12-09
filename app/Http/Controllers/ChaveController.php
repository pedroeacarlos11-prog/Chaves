<?php

namespace App\Http\Controllers;

use App\Models\Chave;
use App\Models\Emprestimo;
use App\Models\LogEmprestimo;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ChaveController extends Controller
{
    private const STATUSES = ['Disponível', 'Emprestada', 'Indisponível'];

    public function salvar_chave(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nome_chave' => ['required', 'string', 'max:100'],
            'localizacao' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'string', Rule::in(self::STATUSES)],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        if ($request->hasFile('imagem')) {
            $imagem = $request->file('imagem')->store('imagens/chaves', 'public');

            if (! $imagem) {
                return response()->json([
                    'message' => 'Não foi possível salvar a imagem da chave.',
                    'erro' => 's',
                ], 500);
            }

            $validated['imagem'] = $imagem;
        } else {
            unset($validated['imagem']);
        }

        try {
            $chave = Chave::query()->create($validated);
        } catch (QueryException) {
            if (isset($validated['imagem'])) {
                Storage::disk('public')->delete($validated['imagem']);
            }

            return response()->json([
                'message' => 'Não foi possível cadastrar a chave.',
                'erro' => 's',
            ], 500);
        }

        return response()->json([
            'message' => 'Chave cadastrada com sucesso!',
            'chave' => $chave,
            'erro' => 'n',
        ], 201);
    }

    public function ver_chave(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer'],
        ]);
        $chave = Chave::query()->find($validated['id']);

        if (! $chave) {
            return response()->json([
                'message' => 'Chave não encontrada.',
                'erro' => 's',
            ], 404);
        }

        return response()->json([
            'chave' => $chave,
            'erro' => 'n',
        ]);
    }

    public function listar_chaves(): JsonResponse
    {
        return response()->json([
            'chaves' => Chave::query()->orderBy('nome_chave')->get(),
        ]);
    }

    public function listar_chaves_simples(): JsonResponse
    {
        return response()->json([
            'chaves' => Chave::query()
                ->select('id', 'nome_chave')
                ->orderBy('nome_chave')
                ->get(),
        ]);
    }

    public function alterar_chave(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:chave,id'],
            'nome_chave' => ['required', 'string', 'max:100'],
            'localizacao' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'string', Rule::in(self::STATUSES)],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);
        $chave = Chave::query()->findOrFail($validated['id']);

        if (
            $validated['status'] !== 'Emprestada'
            && $chave->emprestimos()->whereIn('status', ['Em andamento', 'Atrasado'])->exists()
        ) {
            return response()->json([
                'message' => 'Finalize o empréstimo antes de alterar a disponibilidade desta chave.',
                'erro' => 's',
            ], 409);
        }

        $imagemAnterior = $chave->imagem;

        if ($request->hasFile('imagem')) {
            $imagem = $request->file('imagem')->store('imagens/chaves', 'public');

            if (! $imagem) {
                return response()->json([
                    'message' => 'Não foi possível salvar a imagem da chave.',
                    'erro' => 's',
                ], 500);
            }

            $validated['imagem'] = $imagem;
        } else {
            unset($validated['imagem']);
        }

        try {
            $chave->update($validated);
        } catch (QueryException) {
            if (isset($validated['imagem'])) {
                Storage::disk('public')->delete($validated['imagem']);
            }

            return response()->json([
                'message' => 'Não foi possível atualizar a chave.',
                'erro' => 's',
            ], 500);
        }

        if ($imagemAnterior && isset($validated['imagem'])) {
            Storage::disk('public')->delete($imagemAnterior);
        }

        return response()->json([
            'message' => 'Chave atualizada com sucesso!',
            'chave' => $chave->refresh(),
            'erro' => 'n',
        ]);
    }

    public function deletar_chave(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:chave,id'],
        ]);
        $chave = Chave::query()->findOrFail($validated['id']);

        if ($chave->emprestimos()->whereIn('status', ['Em andamento', 'Atrasado'])->exists()) {
            return response()->json([
                'message' => 'Finalize os empréstimos ativos antes de excluir esta chave.',
                'erro' => 's',
            ], 409);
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
            return response()->json([
                'message' => 'Não foi possível excluir esta chave.',
                'erro' => 's',
            ], 409);
        }

        Storage::disk('public')->delete($imagens);

        return response()->json([
            'message' => 'Chave e histórico encerrado excluídos com sucesso!',
            'erro' => 'n',
        ]);
    }
}
