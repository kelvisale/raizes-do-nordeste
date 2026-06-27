<?php

header("Content-Type: application/json");

include("conexao.php");

$sql = "SELECT id, nome, email, perfil FROM usuarios";

$resultado = $conn->query($sql);

$clientes = [];

while($linha = $resultado->fetch_assoc()){
    $clientes[] = $linha;
}

echo json_encode($clientes);

?>