<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=[device-width], initial-scale=1.0">
    <title>Conversão</title>
</head>
<body>
        <form method="POST" action="">

        <label for="numero1">Digite graus celsius:</label>
        <input type="number" id="numero1" name="numero1" required>

        <label for="numero2">Digite Fahrenheit:</label>
        <input type="number" id="numero2" name="numero2" required>
        <button type="submit" name="converter">Verificar</button>
    </form>
    <?php

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['converter'])) {
            $numero1 = $_POST['numero1'];
            $numero2 = $_POST['numero2'];

            $fahrenheit = ($numero1 * 9/5) + 32;
            $celsius = ($numero2 - 32) * 5/9;

            echo "$numero1 graus Celsius é igual a $fahrenheit graus Fahrenheit.<br>";
            echo "$numero2 graus Fahrenheit é igual a $celsius graus Celsius.";
        }
    }

    ?>
</body>
</html>