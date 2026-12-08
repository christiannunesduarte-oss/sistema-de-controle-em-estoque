
<?php
require_once(__DIR__ . "/../sistema/verificar_permissao.php");
if ($_SESSION["idperfil"] != 1) {
    die("Acesso negado! Somente o administrador pode gerenciar usuários.");
}

require_once("model/model_usuario.php");

if (isset($_POST["acao"])) {

    require_once("controller/controller_usuario.php");

} else if (isset($_GET["cadastrar"])) {

    require_once("view/formulario_usuario.php");
} else if (isset($_GET["editar"])) {

    $usuario = selectIdUsuario($_GET["editar"]);

    if ($usuario == null) {
        die("Usuário não encontrado.");
    }

    require_once("view/editar_usuario.php");
} else {

    if (isset($_GET["busca"])) {

        $grupo = pesquisarUsuario($_GET["busca"]);

    } else {

        $grupo = selectAllUsuario();

    }

    require_once("view/index_usuario.php");

}

?>
