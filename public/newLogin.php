<?php
session_start();
require "../app/functions.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $user = htmlspecialchars(trim($_POST['usuario'])) ?? '';
    $name = htmlspecialchars(trim($_POST['nome'])) ?? '';
    $pass = htmlspecialchars(trim($_POST['senha'])) ?? '';

    if (findUser($user, $pass)) {
        $_SESSION['logado'] = true;
        header("Location: ../index.php");
        exit;
    } else {
        $_SESSION['logado'] = true;
        header("Location: newformLogin.php");
        exit;
    }
}