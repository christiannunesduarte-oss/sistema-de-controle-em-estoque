
<?php

require_once(__DIR__ . "/../model/model_funcionarios.php");
require_once(__DIR__ . "/../../sistema/verificar_permissao.php");


// EXCLUIR FUNCIONÁRIO
if (isset($_GET["excluir"])) {

    if (!verificarPermissao("funcionarios", "excluir")) {
        die("Acesso negado! Você não pode excluir funcionários.");
    }

    $idfuncionario = $_GET["excluir"];

    excluirFuncionario($idfuncionario);

    header("Location: index_funcionarios.php");
    exit;
}


// CADASTRAR FUNCIONÁRIO
if (isset($_POST["acao"]) && $_POST["acao"] == "inserir") {

    if (!verificarPermissao("funcionarios", "cadastrar")) {
        die("Acesso negado! Você não pode cadastrar funcionários.");
    }

    inserirFuncionario();

    header("Location: index_funcionarios.php");
    exit;
}


// ALTERAR FUNCIONÁRIO
if (isset($_POST["acao"]) && $_POST["acao"] == "alterar") {

    if (!verificarPermissao("funcionarios", "editar")) {
        die("Acesso negado! Você não pode editar funcionários.");
    }

    alterarFuncionario();

    header("Location: index_funcionarios.php");
    exit;
}


// PESQUISAR FUNCIONÁRIOS
if (isset($_GET["busca"]) && $_GET["busca"] != "") {

    $grupo = pesquisarFuncionario($_GET["busca"]);

} else {

    $grupo = selectAllFuncionario();

}


// EDITAR FUNCIONÁRIO
if (isset($_GET["editar"])) {

    if (!verificarPermissao("funcionarios", "editar")) {
        die("Acesso negado! Você não pode editar funcionários.");
    }

    $idfuncionario = $_GET["editar"];

    $funcionario = selectIdFuncionario($idfuncionario);

    if ($funcionario == null) {
        die("Funcionário não encontrado.");
    }

    include(__DIR__ . "/../view/formEdit_funcionarios.php");
}

?>
