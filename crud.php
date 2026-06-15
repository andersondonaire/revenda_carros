<?php

$servidor = "localhost";
$nomeBanco = "revenda_carros";
$usuarioBanco = "root";
$senhaBanco = "";


$opcoesPDO = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];

$conexao = new PDO(
    "mysql:host=$servidor;dbname=$nomeBanco",
    $usuarioBanco,
    $senhaBanco,
    $opcoesPDO
);


function consultarTodosCarros($codigoMysql)
{
    global $conexao;

    $resultadoConsulta =  $conexao->query($codigoMysql);
    $listaCarros = $resultadoConsulta->fetchAll();
    return $listaCarros;
}


$query = "
    SELECT
        carros.id,
        marcas.nome AS marca,
        carros.modelo,
        carros.ano,
        carros.preco,
        carros.cor
    FROM veiculos
";


function consultarCarroPorId($idCarro)
{

    global $conexao;

    $sqlConsulta = "
    SELECT *
    FROM veiculos
    WHERE id = ?
";

    $comandoSQL = $conexao->prepare($sqlConsulta);

    $comandoSQL->execute([$idCarro]);

    $carroEncontrado = $comandoSQL->fetch();

    return $carroEncontrado;
}

function cadastrarCarro($marcaId, $modelo, $ano, $preco, $cor)
{
    global $conexao;

    $sqlInsert = "
        INSERT INTO veiculos (marca_id, modelo, ano, preco, cor)
        VALUES (?, ?, ?, ?, ?)
    ";

    $comandoSQL = $conexao->prepare($sqlInsert);

    $comandoSQL->execute([
        $marcaId,
        $modelo,
        $ano,
        $preco,
        $cor
        ]);

    return $conexao->lastInsertId();
}

function alterarCarro($idCarro, $marcaId, $modelo, $ano, $preco, $cor)
{
    global $conexao;

    $sqlUpdate = "
        UPDATE veiculos
        SET marca_id = ?, modelo = ?, ano = ?, preco = ?, cor = ?
        WHERE id = ?
    ";

    $comandoSQL = $conexao->prepare($sqlUpdate);

    $comandoSQL->execute([
        $marcaId,
        $modelo,
        $ano,
        $preco,
        $cor,
        $idCarro
    ]);

    return $comandoSQL->rowCount();
}

function excluirCarro($idCarro)
{
    global $conexao;

    $sqlDelete = "
        DELETE FROM veiculos
        WHERE id = ?
    ";

    $comandoSQL = $conexao->prepare($sqlDelete);

    $comandoSQL->execute([$idCarro]);

    return $comandoSQL->rowCount();
}
