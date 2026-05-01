<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Andamento;
use App\Models\Processo;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class AndamentoController extends Controller
{
    /**
     * Lista todos os andamentos de um processo.
     */
    public function index(int $processoId): JsonResponse
    {
        $processo = Processo::find($processoId);

        if (!$processo) {
            return response()->json(['message' => 'Processo não encontrado.'], 404);
        }

        $andamentos = $processo->andamentos()->orderBy('data', 'desc')->get();

        return response()->json($andamentos);
    }

    /**
     * Cria um andamento vinculado ao processo.
     */
    public function store(Request $request, int $processoId): JsonResponse
    {
        $processo = Processo::find($processoId);

        if (!$processo) {
            return response()->json(['message' => 'Processo não encontrado.'], 404);
        }

        try {
            $validated = $request->validate([
                'data'     => 'required|date',
                'descricao' => 'required|string',
            ], [
                'data.required'      => 'A data do andamento é obrigatória.',
                'data.date'          => 'A data deve ser uma data válida.',
                'descricao.required' => 'A descrição do andamento é obrigatória.',
            ]);

            $andamento = $processo->andamentos()->create($validated);

            return response()->json([
                'message'   => 'Andamento criado com sucesso.',
                'andamento' => $andamento,
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erro de validação.',
                'errors'  => $e->errors(),
            ], 422);
        }
    }

    /**
     * Atualiza um andamento específico.
     */
    public function update(Request $request, int $processoId, int $andamentoId): JsonResponse
    {
        $processo = Processo::find($processoId);

        if (!$processo) {
            return response()->json(['message' => 'Processo não encontrado.'], 404);
        }

        $andamento = Andamento::where('processo_id', $processoId)->find($andamentoId);

        if (!$andamento) {
            return response()->json(['message' => 'Andamento não encontrado.'], 404);
        }

        try {
            $validated = $request->validate([
                'data'      => 'required|date',
                'descricao' => 'required|string',
            ], [
                'data.required'      => 'A data do andamento é obrigatória.',
                'data.date'          => 'A data deve ser uma data válida.',
                'descricao.required' => 'A descrição do andamento é obrigatória.',
            ]);

            $andamento->update($validated);

            return response()->json([
                'message'   => 'Andamento atualizado com sucesso.',
                'andamento' => $andamento->fresh(),
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erro de validação.',
                'errors'  => $e->errors(),
            ], 422);
        }
    }

    /**
     * Remove um andamento específico.
     */
    public function destroy(int $processoId, int $andamentoId): JsonResponse
    {
        $processo = Processo::find($processoId);

        if (!$processo) {
            return response()->json(['message' => 'Processo não encontrado.'], 404);
        }

        $andamento = Andamento::where('processo_id', $processoId)->find($andamentoId);

        if (!$andamento) {
            return response()->json(['message' => 'Andamento não encontrado.'], 404);
        }

        $andamento->delete();

        return response()->json(['message' => 'Andamento excluído com sucesso.']);
    }
}
