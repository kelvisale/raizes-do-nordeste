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

$id = $dados["id"];
$nome = $dados["nome"];
$categoria = $dados["categoria"];
$preco = $dados["preco"];
$estoque = $dados["estoque"];

$sql = "UPDATE produtos SET
nome = '$nome',
categoria = '$categoria',
preco = '$preco',
estoque = '$estoque'
WHERE id = '$id'";

if($conn->query($sql) === TRUE){
    echo json_encode([
        "mensagem" => "Produto atualizado com sucesso"
    ]);
}else{
    echo json_encode([
        "mensagem" => "Erro ao atualizar produto"
    ]);
}

?>