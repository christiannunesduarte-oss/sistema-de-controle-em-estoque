
<?php

require_once("../sistema/verificar_permissao.php");
// Verifica se pode consultar produtos
if (!verificarPermissao("produtos", "consultar")) {
    die("Acesso negado! Você não tem permissão para consultar produtos.");
}

require_once("controller/controller_produtos.php");

require_once("view/index_produtos.php");

?>
