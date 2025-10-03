<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Decimal para Binário</title>
</head>
<body>
    <h2>Conversor de Decimal para Binário</h2>
    <form method="post">
        Digite um número decimal: 
        <input type="number" name="decimal" required>
        <input type="submit" value="Converter">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $decimal = intval($_POST['decimal']);
        
        // Função nativa do PHP para conversão
        $binario = decbin($decimal);

        echo "<h3>$decimal em binário é: $binario</h3>";
    }
    ?>
</body>
</html>
