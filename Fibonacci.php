<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sequência de Fibonacci</title>
</head>
<body>
    <h2>Os 10 primeiros números da sequência de Fibonacci:</h2>
    <?php
        $n1 = 0;
        $n2 = 1;

        echo "$n1, $n2";

        for ($i = 3; $i <= 10; $i++) {
            $proximo = $n1 + $n2;
            echo ", $proximo";
            $n1 = $n2;
            $n2 = $proximo;
        }
    ?>
</body>
</html>
