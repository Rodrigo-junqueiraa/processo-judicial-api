<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Processo;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class ProcessoController extends Controller
{
    /**
     * Lista todos os processos com contagem de andamentos.
     */
    public function index(): JsonResponse
    {
        $processos = Processo::withCount('andamentos')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($processos);
    }

    /**
     * Cria um novo processo.
     * Regra de negócio: mensagem diferente se UF for MG ou não.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'numero_processo' => 'required|string|max:255|unique:processos,numero_processo',
                'data_abertura'   => 'required|date',
                'descricao'       => 'required|string',
                'cliente'         => 'required|string|max:255',
                'advogado'        => 'required|string|max:255',
                'uf'              => 'required|string|size:2',
            ], [
                'numero_processo.required' => 'O número do processo é obrigatório.',
                'numero_processo.unique'   => 'Já existe um processo com este número.',
                'data_abertura.required'   => 'A data de abertura é obrigatória.',
                'data_abertura.date'       => 'A data de abertura deve ser uma data válida.',
                'descricao.required'       => 'A descrição é obrigatória.',
                'cliente.required'         => 'O cliente é obrigatório.',
                'advogado.required'        => 'O advogado é obrigatório.',
                'uf.required'              => 'A UF é obrigatória.',
                'uf.size'                  => 'A UF deve ter exatamente 2 caracteres.',
            ]);

            // Normaliza a UF para maiúsculo
            $validated['uf'] = strtoupper($validated['uf']);

            $processo = Processo::create($validated);

            // Regra de negócio: mensagem baseada na UF
            $mensagem = $processo->uf === 'MG'
                ? 'Processo de MG criado com sucesso'
                : 'Processo fora de MG criado com sucesso';

            return response()->json([
                'message'  => $mensagem,
                'processo' => $processo,
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erro de validação.',
                'errors'  => $e->errors(),
            ], 422);
        }
    }

    /**
     * Retorna um processo com seus andamentos.
     */
    public function show(int $id): JsonResponse
    {
        $processo = Processo::with('andamentos')->find($id);

        if (!$processo) {
            return response()->json(['message' => 'Processo não encontrado.'], 404);
        }

        return response()->json($processo);
    }

    /**
     * Atualiza um processo existente.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $processo = Processo::find($id);

        if (!$processo) {
            return response()->json(['message' => 'Processo não encontrado.'], 404);
        }

        try {
            $validated = $request->validate([
                'numero_processo' => 'required|string|max:255|unique:processos,numero_processo,' . $id,
                'data_abertura'   => 'required|date',
                'descricao'       => 'required|string',
                'cliente'         => 'required|string|max:255',
                'advogado'        => 'required|string|max:255',
                'uf'              => 'required|string|size:2',
            ], [
                'numero_processo.required' => 'O número do processo é obrigatório.',
                'numero_processo.unique'   => 'Já existe um processo com este número.',
                'data_abertura.required'   => 'A data de abertura é obrigatória.',
                'data_abertura.date'       => 'A data de abertura deve ser uma data válida.',
                'descricao.required'       => 'A descrição é obrigatória.',
                'cliente.required'         => 'O cliente é obrigatório.',
                'advogado.required'        => 'O advogado é obrigatório.',
                'uf.required'              => 'A UF é obrigatória.',
                'uf.size'                  => 'A UF deve ter exatamente 2 caracteres.',
            ]);

            $validated['uf'] = strtoupper($validated['uf']);

            $processo->update($validated);

            return response()->json([
                'message'  => 'Processo atualizado com sucesso.',
                'processo' => $processo->fresh(),
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erro de validação.',
                'errors'  => $e->errors(),
            ], 422);
        }
    }

    /**
     * Remove um processo (andamentos são excluídos em cascata pelo banco).
     */
    public function destroy(int $id): JsonResponse
    {
        $processo = Processo::find($id);

        if (!$processo) {
            return response()->json(['message' => 'Processo não encontrado.'], 404);
        }

        $processo->delete();

        return response()->json(['message' => 'Processo excluído com sucesso.']);
    }
}
