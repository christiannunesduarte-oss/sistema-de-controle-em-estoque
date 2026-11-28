<?php

function abrirBancoTransportadora() {

    $conexao = mysqli_connect("localhost", "root", "", "estoque");

    if (!$conexao) {
        die("Erro na conexão com o banco de dados: " . mysqli_connect_error());
    }

    return $conexao;
}


// Cadastrar transportadora
function inserirTransportadora($nome, $cnpj, $ie, $endereco, $cidade, $estado, $email, $telefone) {

    $conexao = abrirBancoTransportadora();

    $sql = "INSERT INTO transportadora (Nome, CNPJ, IE, Endereco, Cidade, Estado, Email, Telefone)
    VALUES ('$nome', '$cnpj', '$ie', '$endereco', '$cidade', '$estado', '$email', '$telefone')";

    mysqli_query($conexao, $sql);

    mysqli_close($conexao);
}


// Listar transportadoras
function selectAllTransportadora() {

    $conexao = abrirBancoTransportadora();

    $sql = "SELECT * FROM transportadora ORDER BY idTransportadora";

    $resultado = mysqli_query($conexao, $sql);

    mysqli_close($conexao);

    return $resultado;
}


// Buscar transportadora pelo ID
function selectIdTransportadora($idTransportadora) {

    $conexao = abrirBancoTransportadora();

    $sql = "SELECT * FROM transportadora WHERE idTransportadora = '$idTransportadora'";

    $resultado = mysqli_query($conexao, $sql);

    $transportadora = mysqli_fetch_array($resultado);

    mysqli_close($conexao);

    return $transportadora;
}


// Editar transportadora
function alterarTransportadora($idTransportadora, $nome, $cnpj, $ie, $endereco, $cidade, $estado, $email, $telefone) {

    $conexao = abrirBancoTransportadora();

    $sql = "UPDATE transportadora SET
    Nome = '$nome',
    CNPJ = '$cnpj',
    IE = '$ie',
    Endereco = '$endereco',
    Cidade = '$cidade',
    Estado = '$estado',
    Email = '$email',
    Telefone = '$telefone'
    WHERE idTransportadora = '$idTransportadora'";

    mysqli_query($conexao, $sql);

    mysqli_close($conexao);
}


// Excluir transportadora
function excluirTransportadora($idTransportadora) {

    $conexao = abrirBancoTransportadora();

    $sql = "DELETE FROM transportadora WHERE idTransportadora = '$idTransportadora'";

    mysqli_query($conexao, $sql);

    mysqli_close($conexao);
}
// Pesquisar transportadoras por ID ou Nome
function pesquisarTransportadora($busca) {

    $conexao = abrirBancoTransportadora();

    $busca = mysqli_real_escape_string($conexao, $busca);

    $sql = "SELECT * FROM transportadora
            WHERE CAST(idTransportadora AS CHAR) LIKE '%$busca%'
            OR Nome LIKE '%$busca%'
            ORDER BY idTransportadora";

    $resultado = mysqli_query($conexao, $sql);

    mysqli_close($conexao);

    return $resultado;
}
?>