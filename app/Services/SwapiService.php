<?php 
// app/Services/SwapiService.php
namespace App\Services;

// Usa o subsistema diretamente, sem Facade
use App\Http\Request;

class SwapiService
{
    protected Request $request;
    // A dependencia Request é INJETADA aqui pelo Container
    public function __construct(Request $request)
    {
        $this->request = $request;
    }
    /**
     * Busca os dados de um personagem pelo seu ID
     */
    public function getCharacter(int $id): ?array
    {
        $url = "https://swapi.dev/api/people/{$id}/";
        
        // 1. Usa o objeto INJETADO para fazer a requisição HTTP
        $result = $this->request->get($url);

        $dados = $result['body'];
        $status = $result['status'];

        if ($result['status'] === 200) {
            // 2. Trata e retorna os dados de interesse
            return [
                'nome' => $dados['name'],
                'altura' => $dados['height'],
                'cor_cabelo' => $dados['hair_color']
            ];
        }

        // Se falhar
        return null;
    }
}