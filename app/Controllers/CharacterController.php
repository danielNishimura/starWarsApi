<?php
// app/Controllers/CharacterController.php
namespace App\Controllers;

use App\Services\SwapiService;

class CharacterController
{
    protected $swapiService;
    // A dependência SwapiService é INJETADA aqui pelo Container
    
    public function __construct(SwapiService $swapiService)
    {
        $this->swapiService = $swapiService;
    }

    /**
     * Lógica para buscar e exibir um personagem.
     */
    public function show(int $id)
    {
        // 1. Chama o Serviço para executar a lógica de negócio
        $character = $this->swapiService->getCharacter($id);

        // 2. Decide qual View mostrar
        if ($character) {
            // Passa os dados para a View
            include __DIR__ . '/../../views/character.php';
        } else {
            echo "<h1>Erro 404: Personagem não encontrado.</h1>";
        }
    }
}