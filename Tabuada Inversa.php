<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Tabuada Inversa</title>
</head>
<body>
    <h2>Tabuada Inversa</h2>
    <form method="post">
        Digite um número: <input type="number" name="num" required>
        <input type="submit" value="Mostrar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num = intval($_POST['num']);

        echo "<h3>Tabuada inversa do número $num:</h3>";
        
        for ($i = 10; $i >= 1; $i--) {
            $resultado = $num * $i;
            echo "$num x $i = $resultado <br>";
        }
    }
    ?>
</body>
</html>
