
<?php

require_once("../sistema/verificar_permissao.php");

if (!verificarPermissao("fornecedor", "consultar")) {
    die("Acesso negado! Você não tem permissão para consultar fornecedores.");
}

require_once("controller/controller_fornecedores.php");

require_once("view/index_fornecedores.php");

?>
