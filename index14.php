<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ano Bissexto</title>
</head>

<body>
    <form method="POST" action="">
        <label for="numero">Digite um número:</label>
        <input type="number" id="numero" name="numero" required>
        <button type="submit" name="ano_bissexto">Verificar</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['ano_bissexto'])) {
            $numero = $_POST['numero'];
            
            if (($numero - 2028) % 4 == 0) {
                echo "$numero é um ano bissexto.";
            } else {
                echo " O seu número não é um ano bissexto.";
            }

        }
    }
    ?>
</body>

</html>