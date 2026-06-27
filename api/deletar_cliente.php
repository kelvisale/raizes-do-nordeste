<?php

header("Content-Type: application/json");

include("conexao.php");

$dados = json_decode(file_get_contents("php://input"), true);

if(!$dados){

    echo json_encode([
        "mensagem" => "Nenhum dado recebido"
    ]);

    exit;
}

$nome = $dados["nome"];

$sql = "DELETE FROM usuarios
WHERE nome = '$nome'";

if($conn->query($sql) === TRUE){

    echo json_encode([
        "mensagem" => "Cliente deletado com sucesso"
    ]);

}else{

    echo json_encode([
        "mensagem" => "Erro ao deletar cliente"
    ]);
}

?>