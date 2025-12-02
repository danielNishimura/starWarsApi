<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Detalhes do Personagem</title>
</head>
<body>
    <h1>Detalhes do Personagem Star Wars</h1>
    
    <?php if (isset($character)): ?>
        <p>Nome: <strong><?= htmlspecialchars($character['nome']) ?></strong></p>
        <p>Altura: <strong><?= htmlspecialchars($character['altura']) ?> cm</strong></p>
        <p>Cor do Cabelo: <strong><?= htmlspecialchars($character['cor_cabelo']) ?></strong></p>
        <p>Dados obtidos via Facade -> Serviço -> Controller -> View (Estrutura MVC)</p>
    <?php else: ?>
        <p>Não foi possível carregar os dados.</p>
    <?php endif; ?>
</body>
</html>