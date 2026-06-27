<?php

header("Content-Type: application/json");

echo json_encode([
    "status" => "APROVADO",
    "mensagem" => "Pagamento aprovado",
    "codigo_transacao" => "MOCK" . rand(1000,9999)
]);

?>