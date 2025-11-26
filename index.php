<?php
session_start();

if (!$_SESSION["logado"]) {
    header("Location: public/formLogin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt_br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início</title>
</head>
<body>
    <h2>Bem-vindo, Admin!</h2>
    <a href="public/formCadastro.php">Cadastrar Itens</a><br>
    <a href="public/listar.php">Listar Itens</a><br>
    <a href="public/logout.php">Sair</a><br>

    <h2>Bem-vindo, novo Admin!<h2>
    <a href="public/newformCadastro.php">Cadastrar novos Itens</a><br>
    <a href="public/newlistar.php">Listar Itens</a><br>
    <a href="public/newLogout.php"> new Sair</a>
</body>
</html>