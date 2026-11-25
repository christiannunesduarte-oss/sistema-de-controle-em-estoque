
<?php

// CONTROLLER - USUÁRIO
// Responsável por controlar as solicitações.

// CHAMA O MODEL
require_once(__DIR__ . "/../model/model_usuario.php");

// VERIFICA QUAL AÇÃO FOI SOLICITADA
if (isset($_POST["acao"])) {

    $acao = $_POST["acao"];

    // CADASTRAR USUÁRIO
    if ($acao == "inserir") {

        inserirUsuario();

        header("Location: index_usuario.php");
        exit;
    }

    // ALTERAR USUÁRIO
    if ($acao == "alterar") {

        alterarUsuario();

        header("Location: index_usuario.php");
        exit;
    }

    // EXCLUIR USUÁRIO
    if ($acao == "excluir") {

        $id = $_POST["id"];

        excluirUsuario($id);

        header("Location: index_usuario.php");
        exit;
    }

    // EDITAR USUÁRIO
    if ($acao == "editar") {

        $id = $_POST["id"];

        $usuario = selectIdUsuario($id);

        if ($usuario == null) {
            die("Usuário não encontrado.");
        }

        require_once(__DIR__ . "/../view/editar_usuario.php");
        exit;
    }
}

// VERIFICA SE FOI REALIZADA UMA PESQUISA
if (isset($_POST["pesquisar"])) {

    $pesquisa = $_POST["pesquisa"];

    $grupo = pesquisarUsuario($pesquisa);

} else {

    // SELECIONA TODOS OS USUÁRIOS
    $grupo = selectAllUsuario();

}

?>
