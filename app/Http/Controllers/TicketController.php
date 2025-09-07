<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OpenAI;

class TicketController extends Controller
{
    public function sugerirCategoria(Request $request)
    {
        try {
            $titulo = $request->input('titulo');

            $descripcion = $request->input('descripcion');
            
            $texto = $titulo . ' ' . $descripcion;

            $ticketEmbedding = $this->getEmbedding($texto);
            
            $mejorCategoria = $this->recomendarCategoria($ticketEmbedding);

            return response()->json([
                'categoria_id' => $mejorCategoria?->id,
                'categoria_recomendada' => $mejorCategoria?->name,
                'score' => $mejorCategoria?->score,
            ]);
        } catch (\OpenAI\Exceptions\OpenAIException $e) {
            return response()->json([
                'error' => 'Error al obtener embedding de OpenAI',
                'message' => $e->getMessage(),
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error interno del servidor',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    private function getEmbedding(string $texto): array
    {
        $client = OpenAI::client(env('OPENAI_API_KEY'));
        
        $result = $client->embeddings()->create([
            'model' => 'text-embedding-3-small',
            'input' => $texto,
        ]);

        return $result['data'][0]['embedding'];
    }

    private function recomendarCategoria(array $ticketEmbedding)
    {
        $categorias = \App\Models\Category::all();
        
        $mejorCategoria = null;
        
        $mejorScore = -1;
        
        foreach ($categorias as $categoria) 
        {
            $catEmbedding = json_decode($categoria->embedding, true);
        
            $similitud = $this->cosineSimilarity($ticketEmbedding, $catEmbedding);
        
            if ($similitud > $mejorScore)
            {
                $mejorScore = $similitud;
            
                $mejorCategoria = $categoria;
            
                $mejorCategoria->score = $mejorScore;
            }
        }
        
        return $mejorCategoria;
    }

    private function cosineSimilarity(array $vecA, array $vecB): float
    {
        $dot = 0.0;
 
        $normA = 0.0;
 
        $normB = 0.0;
 
        for ($i = 0; $i < count($vecA); $i++)
        {
            $dot += $vecA[$i] * $vecB[$i];
        
            $normA += $vecA[$i] ** 2;
        
            $normB += $vecB[$i] ** 2;
        }
        
        return $dot / (sqrt($normA) * sqrt($normB));
    }
}