<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Verificar Número no Vetor</title>
</head>
<body>
    <h2>Verificar se um número está presente no vetor</h2>

    <form method="post">
        Digite um número: <input type="number" name="num" required>
        <input type="submit" value="Verificar">
    </form>

    <?php
    // Vetor com 10 números
    $vetor = array(5, 12, 7, 20, 33, 42, 18, 9, 27, 15);

    echo "<p>Vetor: " . implode(", ", $vetor) . "</p>";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num = intval($_POST['num']);

        if (in_array($num, $vetor)) {
            echo "<h3>O número $num está presente no vetor ✅</h3>";
        } else {
            echo "<h3>O número $num NÃO está presente no vetor ❌</h3>";
        }
    }
    ?>
</body>
</html>
