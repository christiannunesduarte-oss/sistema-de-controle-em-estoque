
<?php

// ABRIR BANCO
function abrirBanco() {

    $conexao = new mysqli("localhost", "root", "", "estoque");

    if ($conexao->connect_error) {
        die("Erro na conexão: " . $conexao->connect_error);
    }

    return $conexao;
}


// INSERIR PRODUTO
function inserirProduto() {

    $banco = abrirBanco();

    $nome = $banco->real_escape_string($_POST["nome"]);
    $descricao = $banco->real_escape_string($_POST["descricao"]);
    $qtde = $_POST["qtde"];
    $qtde_minima = $_POST["qtde_minima"];
    $qtde_maxima = $_POST["qtde_maxima"];
    $data_cadastro = $_POST["data_cadastro"];

    $sql = "INSERT INTO produto
    (nome, descricao, qtde, qtde_minima, qtde_maxima, data_cadastro)
    VALUES
    ('$nome', '$descricao', '$qtde', '$qtde_minima', '$qtde_maxima', '$data_cadastro')";

    $banco->query($sql);

    $banco->close();
}


// ALTERAR PRODUTO
function alterarProduto() {

    $banco = abrirBanco();

    $idProduto = $_POST["idProduto"];
    $nome = $banco->real_escape_string($_POST["nome"]);
    $descricao = $banco->real_escape_string($_POST["descricao"]);
    $qtde = $_POST["qtde"];
    $qtde_minima = $_POST["qtde_minima"];
    $qtde_maxima = $_POST["qtde_maxima"];
    $data_cadastro = $_POST["data_cadastro"];

    $sql = "UPDATE produto SET
    nome='$nome',
    descricao='$descricao',
    qtde='$qtde',
    qtde_minima='$qtde_minima',
    qtde_maxima='$qtde_maxima',
    data_cadastro='$data_cadastro'
    WHERE idProduto='$idProduto'";

    $banco->query($sql);

    $banco->close();
}


// EXCLUIR PRODUTO
function excluirProduto($idProduto) {

    $banco = abrirBanco();

    $sql = "DELETE FROM produto WHERE idProduto='$idProduto'";

    $banco->query($sql);

    $banco->close();
}


// LISTAR PRODUTOS
function selectAllProduto() {

    $banco = abrirBanco();

    $grupo = array();

    $sql = "SELECT * FROM produto";

    $resultado = $banco->query($sql);

    while ($row = $resultado->fetch_assoc()) {
        $grupo[] = $row;
    }

    $banco->close();

    return $grupo;
}


// PESQUISAR PRODUTOS
function pesquisarProduto($pesquisa) {

    $banco = abrirBanco();

    $pesquisa = $banco->real_escape_string($pesquisa);

    $sql = "SELECT * FROM produto
    WHERE idProduto LIKE '%$pesquisa%'
    OR nome LIKE '%$pesquisa%'";

    $resultado = $banco->query($sql);

    $grupo = array();

    while ($row = $resultado->fetch_assoc()) {
        $grupo[] = $row;
    }

    $banco->close();

    return $grupo;
}


// BUSCAR PRODUTO PELO ID
function selectIdProduto($idProduto) {

    $banco = abrirBanco();

    $sql = "SELECT * FROM produto WHERE idProduto='$idProduto'";

    $resultado = $banco->query($sql);

    $produto = $resultado->fetch_assoc();

    $banco->close();

    return $produto;
}

?>
