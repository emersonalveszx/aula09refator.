<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> novo Login</title>
</head>
<body>
    <h1>nova Página de Login</h1>

    <?php
        if (isset($_SESSION['error'])){
            ?>
                <p style="color:red">
                    <?= $_SESSION['error'] ?>
                </p>
            <?php
        }
    ?>

    <form action="newLogin.php" method="post">
        <input type="text" name="usuario" placeholder="Usuário"><br><br>
        <input type="password" name="senha" placeholder="Senha"><br><br>
        <input type="submit" value="Entrar">
    </form>
</body>
</html>