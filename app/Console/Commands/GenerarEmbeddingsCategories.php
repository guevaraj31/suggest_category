<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use OpenAI;

class GenerarEmbeddingsCategories extends Command
{
    protected $signature = 'app:generar-embeddings-categories';

    protected $description = 'Genera embeddings para las categorías usando OpenAI';

    public function handle()
    {
        $client = OpenAI::client(env('OPENAI_API_KEY'));

        $categorias = \App\Models\Category::all();

        foreach ($categorias as $categoria) {
            $texto = $categoria->name . ' - ' . $categoria->description;

            $result = $client->embeddings()->create([
                'model' => 'text-embedding-3-small',
                'input' => $texto,
            ]);

            $embedding = $result['data'][0]['embedding'];
            $categoria->embedding = json_encode($embedding);
            $categoria->save();

            $this->info("Embedding generado para {$categoria->nombre}");
        }
    }
}
