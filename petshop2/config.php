<?php

$host="localhost";
$dbname="petshop"; //A UNICA VARIAVEL A SER TROCADA
$user="root";
$pass="";

try{
    $con = new PDO("mysql:host=$host;dbname=$dbname;
    charset=utf8", $user, $pass);
    $con->setAttribute(PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION);
}catch(PDOExeption $e){
    http_response_code(500);
    echo json_encode(["erro" => "Falha na conexão: " .
    $e->getMessage()]);
    exit;
}
?>