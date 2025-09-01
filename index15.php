<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMC</title>
</head>

<body>
    <form method="POST" action="">

        <label for="numero1">Digite altura:</label>
        <input type="number" id="numero1" name="numero1" required>

        <label for="numero2">Digite peso:</label>
        <input type="number" id="numero2" name="numero2" required>
        <button type="submit" name="IMC">Verificar</button>
    </form>
    <?php

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['IMC'])) {
            $altura = $_POST['numero1'];
            $peso = $_POST['numero2'];
            $altura = $altura / 100;
            $imc = $peso / ($altura * $altura);
            echo "Seu IMC é: " . $imc;
        }
    }

    ?>

</body>

</html>