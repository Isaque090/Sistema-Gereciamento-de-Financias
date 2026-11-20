<?php


$id = trim($_GET["id"] ?? "");

if ($id == "") {

    $resposta = [
        "sucesso" => false,
        "mensagem" => "Id do Usuario Invalido"
    ];
} else {

    $sql = "SELECT *
            FROM tb_categorias
            WHERE id_usuario = ?
            ORDER BY  cd_categoria DESC";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $resultado = $stmt->get_result();

    $resposta = [
        "sucesso" => true,
        "mensagem" => "categoria",
        "categorias" => []
    ];

    while ($ca = $resultado->fetch_assoc()) {

        $resposta["categorias"][] = [
            "id" => $ca["cd_categoria"],
            "nome" => $ca["ds_nome"],
            "ds_tipo" => $ca["ds_tipo"],
            "ds_status" => $ca["ds_status"],
            "cor" => $ca["ds_cor"],
            "icone" => $ca["ds_icone"],

        ];
    }

    $stmt->close();
}
