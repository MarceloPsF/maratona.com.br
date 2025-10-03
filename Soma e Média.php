<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Soma, Média, Maior e Menor</title>
</head>
<body>
    <h2>Digite 5 números</h2>
    <form method="post">
        <?php
        // Criar 5 campos para digitar os números
        for ($i = 1; $i <= 5; $i++) {
            echo "Número $i: <input type='number' name='num[]' required><br><br>";
        }
        ?>
        <input type="submit" value="Calcular">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numeros = $_POST['num'];

        // Calculando
        $soma = array_sum($numeros);
        $media = $soma / count($numeros);
        $maior = max($numeros);
        $menor = min($numeros);

        echo "<h3>Resultados:</h3>";
        echo "Números digitados: " . implode(", ", $numeros) . "<br>";
        echo "Soma: $soma <br>";
        echo "Média: $media <br>";
        echo "Maior: $maior <br>";
        echo "Menor: $menor <br>";
    }
    ?>
</body>
</html>
