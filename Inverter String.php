<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Inverter String</title>
</head>
<body>
    <h2>Inverter uma string</h2>
    <form method="post">
        Digite uma string: 
        <input type="text" name="texto" required>
        <input type="submit" value="Inverter">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $texto = $_POST['texto'];

        // Invertendo a string
        $invertida = strrev($texto);

        echo "<h3>String invertida: $invertida</h3>";
    }
    ?>
</body>
</html>
