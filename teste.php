<?php

$host = "localhost";
$user = "root";
$pass = "";
$banco = "raizes_do_nordeste";

$conn = new mysqli($host, $user, $pass, $banco);

if($conn->connect_error){

    die("ERRO: " . $conn->connect_error);

}else{

    echo "BANCO CONECTADO";
}

?>