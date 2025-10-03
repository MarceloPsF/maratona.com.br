<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = $_POST["a"];
    $b = $_POST["b"];
    $c = $_POST["c"];

    if ($a == 0) {
        echo "O valor de 'a' não pode ser zero, pois não é uma equação do 2º grau.";
    } else {
        $delta = ($b * $b) - (4 * $a * $c);

        echo "Equação: {$a}x² + {$b}x + {$c} = 0 <br>";
        echo "Delta = $delta <br>";

        if ($delta < 0) {
            echo "A equação não possui raízes reais.";
        } elseif ($delta == 0) {
            $raiz = -$b / (2 * $a);
            echo "A equação possui apenas uma raiz real: x = $raiz";
        } else {
            $x1 = (-$b + sqrt($delta)) / (2 * $a);
            $x2 = (-$b - sqrt($delta)) / (2 * $a);
            echo "A equação possui duas raízes reais:<br>";
            echo "x₁ = $x1 <br>";
            echo "x₂ = $x2";
        }
    }
}
?>


<form method="post">
    Valor de a: <input type="number" name="a" step="any" required><br>
    Valor de b: <input type="number" name="b" step="any" required><br>
    Valor de c: <input type="number" name="c" step="any" required><br>
    <input type="submit" value="Calcular">
</form>
