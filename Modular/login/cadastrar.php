<?php
$nome  = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];

require 'Usuario.class.php';
$usuario = new Usuario();
$conecta = $usuario->conn();
if ($conecta){
    $user = $usuario->checkUser($email);
    if (!$user ){
        $user = $usuario->insertUser($nome, $email, $senha);

        if ($user){
            echo "<br>Usuario registrado com sucecso!";
        }else{
            echo "Erro ao cadastrar isso aqui em...";
        }
    }else{
        echo "Usuario já está cadastrado pô, volte para o login cara";
    }
}else{
    echo "Deu erro em, volte mais tarde para resolver caso persista!!!";
    exit();
}