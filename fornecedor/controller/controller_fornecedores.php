
<?php

require_once(__DIR__ . "/../model/model_fornecedores.php");


// EXCLUIR FORNECEDOR
if (isset($_GET["excluir"])) {

    $idFornecedor = $_GET["excluir"];

    excluirFornecedor($idFornecedor);

    header("Location: index_fornecedores.php");
    exit;
}


// INSERIR FORNECEDOR
if (isset($_POST["acao"]) && $_POST["acao"] == "inserir") {

    inserirFornecedor();

    header("Location: index_fornecedores.php");
    exit;
}


// ALTERAR FORNECEDOR
if (isset($_POST["acao"]) && $_POST["acao"] == "alterar") {

    alterarFornecedor();

    header("Location: index_fornecedores.php");
    exit;
}


// PESQUISAR FORNECEDORES
if (isset($_GET["busca"]) && $_GET["busca"] != "") {

    $grupo = pesquisarFornecedor($_GET["busca"]);

} else {

    $grupo = selectAllFornecedor();

}


// EDITAR FORNECEDOR
if (isset($_GET["editar"])) {

    $idFornecedor = $_GET["editar"];

    $fornecedor = selectIdFornecedor($idFornecedor);

    include(__DIR__ . "/../view/formEdit_fornecedores.php");
}

?>
