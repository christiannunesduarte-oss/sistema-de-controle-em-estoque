
<?php

require_once(__DIR__ . "/../model/model_fornecedores.php");
require_once(__DIR__ . "/../../sistema/verificar_permissao.php");


// EXCLUIR FORNECEDOR
if (isset($_GET["excluir"])) {

    if (!verificarPermissao("fornecedor", "excluir")) {
        die("Acesso negado! Você não pode excluir fornecedores.");
    }

    $idFornecedor = $_GET["excluir"];

    excluirFornecedor($idFornecedor);

    header("Location: index_fornecedores.php");
    exit;
}


// INSERIR FORNECEDOR
if (isset($_POST["acao"]) && $_POST["acao"] == "inserir") {

    if (!verificarPermissao("fornecedor", "cadastrar")) {
        die("Acesso negado! Você não pode cadastrar fornecedores.");
    }

    inserirFornecedor();

    header("Location: index_fornecedores.php");
    exit;
}


// ALTERAR FORNECEDOR
if (isset($_POST["acao"]) && $_POST["acao"] == "alterar") {

    if (!verificarPermissao("fornecedor", "editar")) {
        die("Acesso negado! Você não pode editar fornecedores.");
    }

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

    if (!verificarPermissao("fornecedor", "editar")) {
        die("Acesso negado! Você não pode editar fornecedores.");
    }

    $idFornecedor = $_GET["editar"];

    $fornecedor = selectIdFornecedor($idFornecedor);

    if ($fornecedor == null) {
        die("Fornecedor não encontrado.");
    }

    include(__DIR__ . "/../view/formEdit_fornecedores.php");
    exit;}

?>
