<?php
$user = "root";
$senha = "";
$banco = "financias";
$servidor = "localhost";

$conexao = new mysqli($user, $senha, $banco, $servidor);

if($conexao -> connect_error){
    die("Erro ao conectar: ". $conexao->connect_error);
}


?>