
<?php

require_once(__DIR__ . "/../model/model_produtos.php");
require_once(__DIR__ . "/../../sistema/verificar_permissao.php");

// EXCLUIR PRODUTO
if (isset($_GET["excluir"])) {

    if (!verificarPermissao("produtos", "excluir")) {
        die("Acesso negado! Você não pode excluir produtos.");
    }

    $idProduto = $_GET["excluir"];

    excluirProduto($idProduto);

    header("Location: index_produtos.php");
    exit;
}


// INSERIR PRODUTO
if (isset($_POST["acao"]) && $_POST["acao"] == "inserir") {

    if (!verificarPermissao("produtos", "cadastrar")) {
        die("Acesso negado! Você não pode cadastrar produtos.");
    }

    inserirProduto();

    header("Location: index_produtos.php");
    exit;
}


// ALTERAR PRODUTO
if (isset($_POST["acao"]) && $_POST["acao"] == "alterar") {

    if (!verificarPermissao("produtos", "editar")) {
        die("Acesso negado! Você não pode editar produtos.");
    }

    alterarProduto();

    header("Location: index_produtos.php");
    exit;
}


// EDITAR PRODUTO
if (isset($_GET["editar"])) {

    if (!verificarPermissao("produtos", "editar")) {
        die("Acesso negado! Você não pode editar produtos.");
    }

    $idProduto = $_GET["editar"];

    $produto = selectIdProduto($idProduto);

    include(__DIR__ . "/../view/formEdit_produtos.php");
}


// PESQUISAR PRODUTOS
if (isset($_GET["busca"]) && $_GET["busca"] != "") {

    $grupo = pesquisarProduto($_GET["busca"]);

} else {

    $grupo = selectAllProduto();

}

?>
