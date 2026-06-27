<?php

header("Content-Type: application/json");

include("conexao.php");

$sql = "SELECT * FROM pedidos ORDER BY id DESC";

$resultado = $conn->query($sql);

$pedidos = [];

while($linha = $resultado->fetch_assoc()){
    $pedidos[] = $linha;
}

echo json_encode($pedidos);

?>