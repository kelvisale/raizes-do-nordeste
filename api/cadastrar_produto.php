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
$categoria = $dados["categoria"];
$preco = $dados["preco"];
$estoque = $dados["estoque"];

$sql = "INSERT INTO produtos
(nome, categoria, preco, estoque)
VALUES
('$nome', '$categoria', '$preco', '$estoque')";

if($conn->query($sql) === TRUE){
    echo json_encode([
        "mensagem" => "Produto cadastrado com sucesso"
    ]);
}else{
    echo json_encode([
        "mensagem" => "Erro ao cadastrar produto"
    ]);
}

?>