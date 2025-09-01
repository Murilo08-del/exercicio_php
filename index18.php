<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Qual é o maior número</title>
</head>

<body>
    <form method="POST" action="">
        <label for="numero1">Digite o primeiro número:</label>
        <input type="number" id="numero1" name="numero1" required>

        <br>

        <label for="numero2">Digite o segundo número:</label>
        <input type="number" id="numero2" name="numero2" required>

        <label for="numero3">Digite o terceiro número:</label>
        <input type="number" id="numero3" name="numero3" required>
        <button type="submit" name="numero_maior">Verificar</button>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['numero_maior'])) {
                $numero1 = $_POST['numero1'];
                $numero2 = $_POST['numero2'];
                $numero3 = $_POST['numero3'];

                if ($numero1 > $numero2 && $numero1 > $numero3) {
                    echo "O maior número é: $numero1";
                } elseif ($numero2 > $numero1 && $numero2 > $numero3) {
                    echo "O maior número é: $numero2";
                } else {
                    echo "O maior número é: $numero3";
                }
            }
        }
        ?>
</body>

</html>