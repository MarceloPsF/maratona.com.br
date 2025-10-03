<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Conversor de Temperatura</title>
</head>
<body>
    <h2>Conversor de Celsius para Fahrenheit</h2>
    <form method="post">
        Temperatura em Celsius: 
        <input type="number" name="celsius" step="0.1" required> °C
        <br><br>
        <input type="submit" value="Converter">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $celsius = floatval($_POST['celsius']);
        $fahrenheit = ($celsius * 9/5) + 32;

        echo "<h3>$celsius °C = $fahrenheit °F</h3>";
    }
    ?>
</body>
</html>
