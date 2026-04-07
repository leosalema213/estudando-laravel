<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alimentos;
use Illuminate\Database\QueryException;
use Exception;

class AlimentosController extends Controller
{
    //Criando um crud

    public function listarAlimentos()
    {
        try {
            $alimentos = Alimentos::all();

            return response()->json(
                $alimentos,
                200
            );
        } catch (QueryException $e) {
            return response()->json([
                'message' => "Erro inesperado ao listar os alimentos",
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function criarAlimento(Request  $request)
    {
        try {
            $request->validate(
                [
                    'nome_alimento' => 'required|string|max:80',
                    'tipo_alimento' => 'required|string|max:60',
                    'quantidade' => 'required|integer'
                ]
            );

            $alimento = Alimentos::create($request->all());

            return response()->json(
                [
                    "message" =>  "Alimento criado com sucesso",
                    "data" =>  $alimento,
                ],
                201
            );
        } catch (QueryException $e) {
            return response()->json([
                'message' => "Erro inesperado ao criar o alimentos",
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function atualizarAlimento(Request  $request)
    {

        $id = $request->input('alimento_id');

        try {
            $alimento = Alimentos::find($id);

            if (!$alimento) {
                return response()->json([
                    'message' => "Alimento não encontrado",
                ], 404);
            }

            $request->validate(
                [
                    'nome_alimento' => 'required|string|max:80',
                    'tipo_alimento' => 'required|string|max:60',
                    'quantidade' => 'required|integer'
                ]
            );

            $alimento->update($request->all());

            return response()->json(
                [
                    "message" =>  "Alimento atualizado com sucesso",
                    "data" =>  $alimento,
                ],
                200
            );
        } catch (QueryException $e) {
            return response()->json([
                'message' => "Erro inesperado ao atualizar alimento",
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function deletarAlimento($id)
    {
        try {
            $alimento = Alimentos::find($id);

            if (!$alimento) {
                return response()->json([
                    'message' => "Alimento não encontrado",
                ], 404);
            }

            $alimento->delete();
            return response()->json(
                [],
                204
            );
        } catch (QueryException $e) {
            return response()->json([
                'message' => "Erro inesperado ao deletar o alimento",
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
