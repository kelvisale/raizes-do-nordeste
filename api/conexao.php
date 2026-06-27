<?php
/* CRIANDO CONEXÃO COM BANCO DE DADOS MYSQL*/
$host = "localhost";
$user = "root";
$pass = "";
$banco = "raizes_do_nordeste";

$conn = new mysqli($host, $user, $pass, $banco);
/* CASO NÃO HOUVER CONEXÃO DARA ERRO NA CONEXÃO */
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>