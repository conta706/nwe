<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minhas Listas</title>
</head>
<body>
    <h2>Minhas Listas</h2>
    <a href="/listas/create">Criar nova lista</a>
    <ul>
        <?php foreach ($listas as $lista): ?>
            <li><?= htmlspecialchars($lista->titulo) ?></li>
        <?php endforeach; ?>
    </ul>
    <a href="/logout">Sair</a>
</body>
</html>
