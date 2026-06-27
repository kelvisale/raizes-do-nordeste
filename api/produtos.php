<?php

header("Content-Type: application/json");

include("conexao.php");

/* SQL */

$sql = "SELECT * FROM produtos";

/* EXECUTA */

$resultado = $conn->query($sql);

/* VERIFICA ERRO */

if(!$resultado){

    echo json_encode([

        "mensagem" => "Erro ao buscar produtos"

    ]);

    exit;
}

/* ARRAY */

$produtos = [];

/* PERCORRE RESULTADOS */

while($linha = $resultado->fetch_assoc()){

    $produtos[] = $linha;
}

/* RETORNA JSON */

echo json_encode($produtos);

?>