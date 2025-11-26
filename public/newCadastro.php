<?php
session_start();
if(!isset($_SESSION['logado']) || $_SESSION['logado'] !== true){
    header("Location: newformLogin.php");
    exit;
}
require "../app/functions.php";

$datafile = "../app/newfunction.php";
$itens = loadJson($datafile);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $nome = htmlspecialchars(trim($_POST['nome'])) ??'';
    $descricao = htmlspecialchars(trim($_POST['descricao'])) ??'';

    if (!isset($nome) || !isset($descricao) || empty($nome)  || empty($descricao)) {
        $_SESSION['erro'] = "Preencha todos os campos";
        header("Location: newformCadastro.php");
        exit;
    }

    $novo = [
        "nome" => $nome,
        "descricao" => $descricao
    ];

    $itens[] = $novo;
    saveJson($datafile, $itens);


}