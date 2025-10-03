<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Contar Vogais</title>
</head>
<body>
    <h2>Contar vogais em uma palavra</h2>
    <form method="post">
        Digite uma palavra: 
        <input type="text" name="palavra" required>
        <input type="submit" value="Contar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $palavra = strtolower($_POST['palavra']); // transforma em minúsculas
        $vogais = ['a', 'e', 'i', 'o', 'u'];
        $contagem = 0;

        // Percorre cada caractere da palavra
        for ($i = 0; $i < strlen($palavra); $i++) {
            if (in_array($palavra[$i], $vogais)) {
                $contagem++;
            }
        }

        echo "<h3>A palavra '$palavra' possui $contagem vogais.</h3>";
    }
    ?>
</body>
</html>
