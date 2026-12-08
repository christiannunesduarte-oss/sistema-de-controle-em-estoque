
<?php

require_once(__DIR__ . "/../model/model_transportadora.php");
require_once(__DIR__ . "/../../sistema/verificar_permissao.php");


// CADASTRAR TRANSPORTADORA
if (isset($_POST['acao']) && $_POST['acao'] == "inserir") {

    if (!verificarPermissao("transportadora", "cadastrar")) {
        die("Acesso negado! Você não pode cadastrar transportadoras.");
    }

    inserirTransportadora(
        $_POST['nome'],
        $_POST['cnpj'],
        $_POST['ie'],
        $_POST['endereco'],
        $_POST['cidade'],
        $_POST['estado'],
        $_POST['email'],
        $_POST['telefone']
    );

    header("Location: index_transportadora.php");
    exit;
}


// EDITAR TRANSPORTADORA
if (isset($_POST['acao']) && $_POST['acao'] == "alterar") {

    if (!verificarPermissao("transportadora", "editar")) {
        die("Acesso negado! Você não pode editar transportadoras.");
    }

    alterarTransportadora(
        $_POST['idTransportadora'],
        $_POST['nome'],
        $_POST['cnpj'],
        $_POST['ie'],
        $_POST['endereco'],
        $_POST['cidade'],
        $_POST['estado'],
        $_POST['email'],
        $_POST['telefone']
    );

    header("Location: index_transportadora.php");
    exit;
}


// EXCLUIR TRANSPORTADORA
if (isset($_GET['excluir'])) {

    if (!verificarPermissao("transportadora", "excluir")) {
        die("Acesso negado! Você não pode excluir transportadoras.");
    }

    excluirTransportadora($_GET['excluir']);

    header("Location: index_transportadora.php");
    exit;
}

?>
