
<?php

require_once(__DIR__ . "/../model/model_funcionarios.php");


// EXCLUIR FUNCIONÁRIO
if (isset($_GET["excluir"])) {

    $idfuncionario = $_GET["excluir"];

    excluirFuncionario($idfuncionario);

    header("Location: index_funcionarios.php");
    exit;
}


// CADASTRAR FUNCIONÁRIO
if (isset($_POST["acao"]) && $_POST["acao"] == "inserir") {

    inserirFuncionario();

    header("Location: index_funcionarios.php");
    exit;
}


// ALTERAR FUNCIONÁRIO
if (isset($_POST["acao"]) && $_POST["acao"] == "alterar") {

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

    $idfuncionario = $_GET["editar"];

    $funcionario = selectIdFuncionario($idfuncionario);

    include(__DIR__ . "/../view/formEdit_funcionarios.php");
}

?>
