<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Números Primos de 1 até 50</title>
</head>
<body>
    <h2>Números Primos de 1 até 50</h2>

    <?php
    function ehPrimo($num) {
        if ($num <= 1) {
            return false;
        }
        for ($i = 2; $i < $num; $i++) {
            if ($num % $i == 0) {
                return false;
            }
        }
        return true;
    }

    for ($n = 1; $n <= 50; $n++) {
        if (ehPrimo($n)) {
            echo $n . " ";
        }
    }
    ?>
</body>
</html>
