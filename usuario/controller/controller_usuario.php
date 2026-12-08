
<?php

// CONTROLLER - USUÁRIO

require_once(__DIR__ . "/../../sistema/verificar_permissao.php");

// VERIFICA A AÇÃO SOLICITADA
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
}

?>
