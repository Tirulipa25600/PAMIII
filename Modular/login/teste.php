<?php

require 'Usuario.class.php';

$usuario = new Usuario();
$conecta = $usuario->conn();

if( $conecta ){
    $user = $usuario->insertUser("Daiane Marques", "day@gmail.com", 135);
    if($user){
        echo "<h1>Usuario cadastrado com sucesso! Nois é foda.";
    }else{
        echo "<h1>Erro ao cadastrar o usuário!!!";
    }
}else{
    echo "<h1>Erro ao conectar. Tente mais tarde!";
}