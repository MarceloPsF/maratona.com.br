<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Tabuada em PHP</title>
</head>
<body>
    <h2>Gerar Tabuada</h2>
    
    <form method="post">
        Digite um número: <input type="number" name="numero" required>
        <input type="submit" value="Gerar">
    </form>

    <?php
    if (isset($_POST['numero'])) {
        $num = $_POST['numero'];
        echo "<h3>Tabuada do $num</h3>";

        for ($i = 1; $i <= 10; $i++) {
            $resultado = $num * $i;
            echo "$num x $i = $resultado <br>";
        }
    }
    ?>
</body>
</html>
