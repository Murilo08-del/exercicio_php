<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>De maior ou não</title>
</head>

<body>
    <form method="POST" action="">
        <label for="numero">Digite um número:</label>
        <input type="number" id="numero" name="numero" required>
        <button type="submit" name="maior_ou_menor">Verificar</button>
    </form>
    <?php

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['maior_ou_menor'])) {
            $numero = $_POST['numero'];

            if ($numero >= 18 ) {
                echo "Vc é maior de Idaide";
            } else {
                echo "Vc é menor de idade"; 
            }
        }
    }

    ?>


</body>

</html>