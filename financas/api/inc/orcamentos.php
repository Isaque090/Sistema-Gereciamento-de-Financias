<?php


$id = trim($_GET["id"] ?? "");

if ($id == "") {

    $resposta = [
        "sucesso" => false,
        "mensagem" => "Id do Usuario Invalido"
    ];

} else {

    $sql = "SELECT *
FROM tb_orcamentos
WHERE id_usuario = ?
ORDER BY nr_mes ASC";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $resultado = $stmt->get_result();


    $resposta = [
        "sucesso" => true,
        "mensagem" => "orçamento",
        "orcamento" => []
    ];
    while ($c = $resultado->fetch_assoc()) {

        $resposta["orcamento"][] = [
            "id" => $c["cd_orcamento"],
            "id_categoria" => $c["id_categoria"],
            "valor_limite" => $c["vl_limite"],
            "mes" => $c["nr_mes"],
            "ano" => $c["nr_ano"],
            
        ];

    }



    $stmt->close();
}




?>