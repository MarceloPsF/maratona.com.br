<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ordenar Vetor</title>
</head>
<body>
    <h2>Ordenar um vetor de 5 números em ordem crescente</h2>
    <?php
        // Vetor com 5 números
        $numeros = array(42, 7, 19, 3, 25);

        echo "<p>Vetor original: " . implode(", ", $numeros) . "</p>";

        // Ordenando em ordem crescente
        sort($numeros);

        echo "<p>Vetor ordenado: " . implode(", ", $numeros) . "</p>";
    ?>
</body>
</html>
