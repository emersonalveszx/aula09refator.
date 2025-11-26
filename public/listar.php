<?php
session_start();

if (!$_SESSION['logado']) {
    header("Location: formLogin.php");
    exit;
}

require "../app/functions.php";

$datafile = "../app/data.json";
$itens = loadJson($datafile);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de Itens</title>
</head>
<body>
    <a href="index.php">Início</a><br>
    <a href="formCadastro.php">Cadastrar Item</a>

    <h1>Listagem de Itens Cadastrados</h1>

    <table border="1">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Descrição</th>
            </tr>
        </thead>

        <tbody>
        <?php
            foreach($itens as $item) :
               ?>
                <tr>
                    <td><?= $item['nome'] ?></td>
                    <td><?= $item['descricao'] ?></td>
                </tr>   
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>