<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Maior Número</title>
</head>
<body>
    <h2>Descobrir o maior número</h2>
    <form method="post">
        Número 1: <input type="number" name="num1" required><br><br>
        Número 2: <input type="number" name="num2" required><br><br>
        Número 3: <input type="number" name="num3" required><br><br>
        <input type="submit" value="Verificar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num1 = floatval($_POST['num1']);
        $num2 = floatval($_POST['num2']);
        $num3 = floatval($_POST['num3']);

        // Calcula o maior número
        $maior = max($num1, $num2, $num3);

        echo "<h3>O maior número é: $maior</h3>";
    }
    ?>
</body>
</html>
