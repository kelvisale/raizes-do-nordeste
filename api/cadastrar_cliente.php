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
$email = $dados["email"];
$senha = $dados["senha"];
$perfil = "CLIENTE";

$sql = "INSERT INTO usuarios
(nome, email, senha, perfil)

VALUES

('$nome', '$email', '$senha', '$perfil')";

if($conn->query($sql) === TRUE){

    echo json_encode([
        "mensagem" => "Cliente cadastrado com sucesso"
    ]);

}else{

    echo json_encode([
        "mensagem" => "Erro ao cadastrar cliente"
    ]);
}

?>