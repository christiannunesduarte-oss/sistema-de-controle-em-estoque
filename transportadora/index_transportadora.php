
<?php

require_once("../sistema/verificar_permissao.php");

if (!verificarPermissao("transportadora", "consultar")) {
    die("Acesso negado! Você não tem permissão para consultar transportadoras.");
}

require_once("controller/controller_transportadora.php");

if (isset($_GET['editar'])) {

    if (!verificarPermissao("transportadora", "editar")) {
        die("Acesso negado! Você não pode editar transportadoras.");
    }

    $transportadora = selectIdTransportadora($_GET['editar']);

    if ($transportadora == null) {
        die("Transportadora não encontrada.");
    }

    include("view/formEdit_transportadora.php");

} else if (isset($_GET['cadastrar'])) {

    if (!verificarPermissao("transportadora", "cadastrar")) {
        die("Acesso negado! Você não pode cadastrar transportadoras.");
    }

    include("view/formCad_transportadora.php");

} else {

    if (isset($_GET['busca'])) {

        $transportadoras = pesquisarTransportadora($_GET['busca']);

    } else {

        $transportadoras = selectAllTransportadora();

    }

    include("view/index_transportadora.php");

}

?>
