
<?php

require_once("../sistema/verificar_permissao.php");

if (!verificarPermissao("funcionarios", "consultar")) {
    die("Acesso negado! Você não tem permissão para consultar funcionários.");
}

require_once("controller/controller_funcionarios.php");

require_once("view/index_funcionarios.php");

?>
