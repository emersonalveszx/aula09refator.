<?php
function loadJson($file) {
    if (!file_exists($file)){
        file_put_contents($file, "[]");
    }
    return json_decode(file_get_contents($file), true);
}

function saveJson($file, $data) {
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
    header("Location: newListar.php");
}

function cadastrarUsuario($nome, $senha) {
    if ($_SERVER['REQUEST_METHOD'] == "POST") { 
        $nome = htmlspecialchars(trim($_POST['nome']));
        $senha = htmlspecialchars(trim($_POST['senha']));
        $data = "../app/newuser.json";
        
        $itens = loadJson($data);
        $data = json_decode(file_get_contents('newuser.json'), true);
        $novo = ['username' => $nome,
                'password' => $senha];
        $itens[] = $novo;
        saveJson($data, $itens);
    }
}


function findUser($username, $password) {
    
    $users = loadJson(__DIR__.'/newuser.json');


    // echo password_hash("123", PASSWORD_DEFAULT);
    // exit;

    foreach($users as $u){
        if ($u['username'] === $username && password_verify($password, $u['password'])){
            return true;
        }
    }
    return false;
}