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

/* Remove primeiro os itens do pedido */
$conn->query("DELETE FROM itens_pedido WHERE pedido_id = '$id'");

/* Remove o pagamento do pedido */
$conn->query("DELETE FROM pagamentos WHERE pedido_id = '$id'");

/* Remove o pedido */
$sql = "DELETE FROM pedidos WHERE id = '$id'";

if($conn->query($sql) === TRUE){

    echo json_encode([
        "mensagem" => "Pedido deletado com sucesso"
    ]);

}else{

    echo json_encode([
        "mensagem" => "Erro ao deletar pedido"
    ]);
}

?>