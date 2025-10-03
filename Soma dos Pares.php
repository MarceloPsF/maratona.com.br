<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Soma dos Pares</title>
</head>
<body>
    <h2>Soma dos números pares de 1 até 100</h2>
    <?php
        $soma = 0;

        for ($i = 2; $i <= 100; $i += 2) {
            $soma += $i;
        }

        echo "<h3>A soma dos números pares de 1 até 100 é: $soma</h3>";
    ?>
</body>
</html>
