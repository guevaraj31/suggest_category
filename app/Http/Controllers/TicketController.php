<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OpenAI;

class TicketController extends Controller
{
    public function sugerirCategoria(Request $request)
    {
        $titulo = $request->input('titulo');
        $descripcion = $request->input('descripcion');
        $texto = $titulo . ' ' . $descripcion;

        $client = OpenAI::client(env('OPENAI_API_KEY'));

        // Generar embedding del ticket
        $result = $client->embeddings()->create([
            'model' => 'text-embedding-3-small',
            'input' => $texto,
        ]);

        $ticketEmbedding = $result['data'][0]['embedding'];

        // Buscar categoría más similar
        $categorias = \App\Models\Category::all();
        $mejorCategoria = null;
        $mejorScore = -1;

        foreach ($categorias as $categoria) {
            $catEmbedding = json_decode($categoria->embedding, true);
            $similitud = $this->cosineSimilarity($ticketEmbedding, $catEmbedding);

            if ($similitud > $mejorScore) {
                $mejorScore = $similitud;
                $mejorCategoria = $categoria;
            }
        }
        
        return response()->json([
            'categoria_recomendada' => $mejorCategoria->name ?? null,
            'score' => $mejorScore,
        ]);
    }

    private function cosineSimilarity($vecA, $vecB)
    {
        $dot = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        for ($i = 0; $i < count($vecA); $i++) {
            $dot += $vecA[$i] * $vecB[$i];
            $normA += $vecA[$i] ** 2;
            $normB += $vecB[$i] ** 2;
        }

        return $dot / (sqrt($normA) * sqrt($normB));
    }
}