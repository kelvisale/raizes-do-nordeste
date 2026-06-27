<?php

header("Content-Type: application/json");

include("conexao.php");

/* RECEBE */

$dados =
json_decode(file_get_contents("php://input"), true);

/* VERIFICA */

if(!$dados){

    echo json_encode([

        "mensagem" => "Nenhum dado recebido"

    ]);

    exit;
}

/* DADOS */

$carrinho =
$dados["carrinho"];

$canal =
$dados["canalPedido"];

/* CARRINHO */

if(empty($carrinho)){

    echo json_encode([

        "mensagem" => "Carrinho vazio"

    ]);

    exit;
}

/* TOTAL */

$total = 0;

foreach($carrinho as $item){

    $total +=
    $item["preco"] *
    $item["quantidade"];
}

/* PEDIDO */

$sql = "INSERT INTO pedidos

(canalPedido,status,valor_total)

VALUES

('$canal','RECEBIDO','$total')";

/* EXECUTA */

if($conn->query($sql) === TRUE){

    $pedidoId =
    $conn->insert_id;

    /* PAGAMENTO MOCK */

$codigo = "MOCK" . rand(1000,9999);

$sqlPagamento = "INSERT INTO pagamentos

(pedido_id, forma_pagamento, status, codigo_transacao)

VALUES

('$pedidoId', 'PIX', 'APROVADO', '$codigo')";

$conn->query($sqlPagamento);

    /* ITENS */

    foreach($carrinho as $item){

        $nome =
        $item["nome"];

        $quantidade =
        $item["quantidade"];

        $preco =
        $item["preco"];

        $sqlItem = "INSERT INTO itens_pedido

        (pedido_id,produto_nome,quantidade,preco)

        VALUES

        ('$pedidoId','$nome','$quantidade','$preco')";

        $conn->query($sqlItem);
    }

echo json_encode([
    "mensagem" => "Pedido realizado com sucesso",
    "pedido_id" => $pedidoId,

    "valor_total" => $total,

    "itens" => $carrinho,

    "pagamento" => [
        "forma_pagamento" => "PIX",
        "status" => "APROVADO",
        "codigo_transacao" => $codigo
    ]
]);

}else{

    echo json_encode([

        "mensagem" =>
        "Erro ao salvar pedido"

    ]);
}

?>
