<?php

header("Content-Type: application/json");

/* CONEXÃO COM BANCO DE DADOS MYSQL*/

$conn = new mysqli(

    "localhost",
    "root",
    "",
    "raizes_do_nordeste"

);

/*MENSAGEM DE ERRO */

if($conn->connect_error){

    echo json_encode([

        "mensagem" => "Erro conexão"

    ]);

    exit;
}

/* RECEBE */

$dados =
json_decode(file_get_contents("php://input"), true);


/* VERIFICA */

if(!$dados){

    echo json_encode([

        "mensagem" => "JSON vazio"

    ]);

    exit;
}

/* DADOS */

$email =
trim($dados["email"]);

$senha =
trim($dados["senha"]);

/* SQL */

$sql = "SELECT * FROM usuarios

WHERE email='$email'

AND senha='$senha'";

/* EXECUTA */

$resultado =
$conn->query($sql);

/* LOGIN */

if($resultado->num_rows > 0){

    echo json_encode([

        "mensagem" => "Login realizado com sucesso"

    ]);

}else{

    echo json_encode([

        "mensagem" => "Erro de login verifique seus dados"

    ]);
}

?>
