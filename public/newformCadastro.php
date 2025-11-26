<?php
session_start();

if (!$_SESSION['logado']) {
    header("Location: newformLogin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>novo Cadastro de item</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <a href="index.php">Início</a><br>
    <a href="listar.php">Listar Itens</a>

    <h1>Cadastro de novos itens</h1>

    <form action="newCadastro.php" method="post" onsubmit="return validar()">
        <input type="text" name="nome" placeholder="Nome"><br><br>
        <input type="password" name="senha" placeholder="senha"><br><br>
        <input type="submit" value="Cadastrar">
    </form>
    <script src="js/validacao.js"></script>
</body>
</html>