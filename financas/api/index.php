<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: *");

include_once("inc/config.php");

$tipo = $_GET["tipo"] ?? "";
$resposta = [];

if ($_SERVER["REQUEST_METHOD"] == "GET") {


    if ($tipo == "login") {
        include_once("inc/login.php");

    } else if ($tipo == "cadastrar") {
        include_once("inc/cadastrar.php");

    } else if ($tipo == "transacoes") {
        include_once("inc/transacoes.php");

    } else if ($tipo == "metas") {
        include_once("inc/metas.php");

    } else if ($tipo == "cartoes") {
        include_once("inc/cartoes.php");

    } else if ($tipo == "orcamentos") {
        include_once("inc/orcamentos.php");

    } else if ($tipo == "adicionar_meta") {
        include_once("inc/adicionar_meta.php");

    } else if ($tipo == "adicionar_valor_meta") {
        include_once("inc/adicionar_valor_meta.php");

    }
    else if ($tipo == "adicionar_cartao") {
        include_once("inc/adicionar_cartao.php");

    }
     else if ($tipo == "categoria") {
        include_once("inc/categoria.php");

    }


} else {



}

echo json_encode($resposta, JSON_UNESCAPED_UNICODE);


?>