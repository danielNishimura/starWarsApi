<?php
// public/index.php

// 1. O Autoloader simples: Ele mapeia o namespace 'App\' para a pasta raiz '/app'
spl_autoload_register(function ($class) {
    // A classe completa, ex: 'App\Controllers\PersonagemController'
    // Remove o namespace raiz 'App\' e substitui por um caminho relativo.
    $relative_class = str_replace('App\\', '', $class); 

    // Mapeia para o caminho do arquivo (ex: 'Controllers/PersonagemController.php')
    $file = __DIR__ . '/../app/' . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Container;
use App\Controllers\CharacterController;

// 2. Inicializa o Container (O Motor do DI)
$app = new Container();

// 3. Registra as classes
// Isso permite que o Container saiba como construir as classes
$app->bind(App\Http\Request::class);
$app->bind(App\Services\SwapiService::class);
$app->bind(CharacterController::class); // O Controller também é registrado

// 4. Inicia a Aplicação
$personagemId = $_GET['id'] ?? 8;

// O Container cria o PersonagemController, injetando o SwapiService, 
// que por sua vez injeta o Request. TUDO de forma automática!
$controller = $app->make(CharacterController::class);

$controller->show((int)$personagemId);