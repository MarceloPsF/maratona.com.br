<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Fatorial em PHP</title>
</head>
<body>
    <h2>Calcular Fatorial</h2>
    
    <form method="post">
        Digite um número: <input type="number" name="numero" required>
        <input type="submit" value="Calcular">
    </form>

    <?php
    if (isset($_POST['numero'])) {
        $num = $_POST['numero'];
        $fatorial = 1;

        for ($i = 1; $i <= $num; $i++) {
            $fatorial *= $i;
        }

        echo "<h3>O fatorial de $num é: $fatorial</h3>";
    }
    ?>
</body>
</html>
