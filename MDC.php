<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calcular MDC</title>
</head>
<body>
    <h2>Calcular o MDC de dois números</h2>
    <form method="post">
        Número 1: <input type="number" name="num1" required><br><br>
        Número 2: <input type="number" name="num2" required><br><br>
        <input type="submit" value="Calcular">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $a = intval($_POST['num1']);
        $b = intval($_POST['num2']);

      
        function mdc($x, $y) {
            while ($y != 0) {
                $resto = $x % $y;
                $x = $y;
                $y = $resto;
            }
            return $x;
        }

        $resultado = mdc($a, $b);

        echo "<h3>O MDC de $a e $b é: $resultado</h3>";
    }
    ?>
</body>
</html>
