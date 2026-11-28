<?php

require_once("controller/controller_transportadora.php");

if (isset($_GET['editar'])) {

    $transportadora = selectIdTransportadora($_GET['editar']);

    include("view/formEdit_transportadora.php");

} else if (isset($_GET['cadastrar'])) {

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