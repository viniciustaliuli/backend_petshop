<?php
//LÓGICA DE NEGOCIO
require "config.php";//importar código

$rota = $_GET["rota"] ?? "teste";

function listarAnimais($con){ //rota=animais
    $stnt = $con->query("SELECT * FROM Animais");
    echo json_encode($stnt->fetchAll(PDO::FETCH_ASSOC));
}

function listarRacas($con){ //rota=racas
    $stnt = $con->query("SELECT raca FROM Animais");
    echo json_encode($stnt->fetchAll(PDO::FETCH_ASSOC));
}

function listarEspecies($con){ //rota=especies
    $stnt = $con->query("SELECT especie FROM Animais");
    echo json_encode($stnt->fetchAll(PDO::FETCH_ASSOC));
}

function calcularIdadeMedia($con){ //rota=mediaidade
    $stnt = $con->query("SELECT AVG(idade) AS idade_media FROM Animais");
    echo json_encode($stnt->fetch(PDO::FETCH_ASSOC));
}

function listarServicos($con){ //rota=servicos
    $stnt = $con->query("SELECT * FROM servicos");
    echo json_encode($stnt->fetchAll(PDO::FETCH_ASSOC));
}

function listarCategoria($con){ //rota=categoria
    $stnt = $con->query("SELECT categoria FROM servicos");
    echo json_encode($stnt->fetchAll(PDO::FETCH_ASSOC));
}

function calcularPreco($con){ //rota=mediapreco
    $stnt = $con->query("SELECT AVG(preco) AS preco_medio FROM servicos");
    echo json_encode($stnt->fetch(PDO::FETCH_ASSOC));
}

function calcularDuracao($con){ //rota=mediaduracao
    $stnt = $con->query("SELECT AVG(duracao_minutos) AS duracao_media FROM servicos");
    echo json_encode($stnt->fetch(PDO::FETCH_ASSOC));
}

function teste(){
    echo json_encode(["erro" => "Escolha uma rota válida!"]);
}

function unirTabelas($con){ // rota=unir
    $stnt = $con->query("
        SELECT 
            Animais.nome AS animal,
            Animais.especie,
            servicos.nome AS servico,
            servicos.preco
        FROM Animais
        INNER JOIN servicos
        ON Animais.id = servicos.id
    ");
    
    echo json_encode($stnt->fetchAll(PDO::FETCH_ASSOC));
}

switch($rota){

    case("animais"):
        listarAnimais($con);
        break;

    case("racas"):
        listarRacas($con);
        break;

    case("especies"):
        listarEspecies($con);
        break;

    case("mediaidade"):
        calcularIdadeMedia($con);
        break;

    case("servicos"):
        listarServicos($con);
        break;

    case("categoria"):
        listarCategoria($con);
        break;

    case("mediapreco"):
        calcularPreco($con);
        break;

    case("mediaduracao"):
        calcularDuracao($con);
        break;

    case("unir"):
        unirTabelas($con);
        break;

    default:
        teste();
}

?>