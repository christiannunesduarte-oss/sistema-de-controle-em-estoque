<?php

require_once(__DIR__ . "/../model/model_transportadora.php");

if (isset($_POST['acao'])) {

    if ($_POST['acao'] == "inserir") {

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
    }

    if ($_POST['acao'] == "alterar") {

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
    }
}


if (isset($_GET['excluir'])) {

    excluirTransportadora($_GET['excluir']);

    header("Location: index_transportadora.php");
}

?>