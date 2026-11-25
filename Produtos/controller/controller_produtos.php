
<?php

require_once(__DIR__ . "/../model/model_produtos.php");


// EXCLUIR PRODUTO
if (isset($_GET["excluir"])) {

    $idProduto = $_GET["excluir"];

    excluirProduto($idProduto);

    header("Location: index_produtos.php");
    exit;
}


// INSERIR PRODUTO
if (isset($_POST["acao"]) && $_POST["acao"] == "inserir") {

    inserirProduto();

    header("Location: index_produtos.php");
    exit;
}


// ALTERAR PRODUTO
if (isset($_POST["acao"]) && $_POST["acao"] == "alterar") {

    alterarProduto();

    header("Location: index_produtos.php");
    exit;
}


// PESQUISAR PRODUTOS
if (isset($_GET["busca"]) && $_GET["busca"] != "") {

    $grupo = pesquisarProduto($_GET["busca"]);

} else {

    $grupo = selectAllProduto();

}


// EDITAR PRODUTO
if (isset($_GET["editar"])) {

    $idProduto = $_GET["editar"];

    $produto = selectIdProduto($idProduto);

    include(__DIR__ . "/../view/formEdit_produtos.php");
}

?>
