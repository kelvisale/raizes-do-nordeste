<?php

header("Content-Type: application/json");

include("conexao.php");

$dados = json_decode(file_get_contents("php://input"), true);

$id = $dados["id"];
$nome = $dados["nome"];
$email = $dados["email"];
$perfil = $dados["perfil"];

$sql = "UPDATE usuarios SET
nome = '$nome',
email = '$email',
perfil = '$perfil'
WHERE id = '$id'";

if($conn->query($sql) === TRUE){
    echo json_encode([
        "mensagem" => "Cliente atualizado com sucesso"
    ]);
}else{
    echo json_encode([
        "mensagem" => "Erro ao atualizar cliente"
    ]);
}

?>