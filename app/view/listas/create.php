<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Criar Lista</title>
</head>
<body>
    <h2>Criar Nova Lista</h2>
    <?php if (isset($erro)) echo "<p style='color:red;'>$erro</p>"; ?>
    <form method="POST" action="/listas">
        <label for="titulo">Título da Lista:</label>
        <input type="text" name="titulo" required><br>
        <button type="submit">Criar</button>
    </form>
    <a href="/listas">Voltar</a>
</body>
</html>
