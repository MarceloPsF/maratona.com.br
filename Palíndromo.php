<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Verificar Palíndromo</title>
</head>
<body>
    <h2>Verificar se uma palavra é palíndromo</h2>
    <form method="post">
        Digite uma palavra: 
        <input type="text" name="palavra" required>
        <input type="submit" value="Verificar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $palavra = $_POST['palavra'];
        $palavra = strtolower(preg_replace("/[^a-zA-Z0-9]/", "", $palavra)); // remove espaços e acentos

        // Invertendo a palavra
        $invertida = strrev($palavra);

        if ($palavra === $invertida) {
            echo "<h3>A palavra digitada é um palíndromo ✅</h3>";
        } else {
            echo "<h3>A palavra digitada NÃO é um palíndromo ❌</h3>";
        }
    }
    ?>
</body>
</html>
